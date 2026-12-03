<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_profile_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile.index'))
            ->assertOk()
            ->assertSee('Profil Pengguna')
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee('password-toggle', false)
            ->assertSee('data-target="password"', false)
            ->assertSee('data-target="password_confirmation"', false);
    }

    public function test_user_can_update_name_and_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
        ]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nama Baru',
                'email' => 'baru@example.com',
            ])
            ->assertRedirect(route('profile.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
        ]);
    }

    public function test_user_can_update_password_without_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect(route('profile.index'));

        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
    }

    public function test_password_is_not_updated_when_confirmation_does_not_match(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'password' => 'password-baru',
                'password_confirmation' => 'password-berbeda',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }

    public function test_user_can_upload_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profile.photo'), [
                'photo' => UploadedFile::fake()->image('avatar.jpg', 300, 300),
            ])
            ->assertRedirect(route('profile.index'));

        $user->refresh();

        $this->assertNotNull($user->photo);
        Storage::disk('public')->assertExists($user->photo);
    }

    public function test_user_can_remove_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'photo' => 'profiles/avatar.jpg',
        ]);
        Storage::disk('public')->put('profiles/avatar.jpg', 'dummy');

        $this->actingAs($user)
            ->delete(route('profile.photo.destroy'))
            ->assertRedirect(route('profile.index'));

        $this->assertNull($user->fresh()->photo);
        Storage::disk('public')->assertMissing('profiles/avatar.jpg');
    }

    public function test_login_page_uses_same_favicon_as_dashboard(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('assets/img/favicon/favicon.png', false);
    }

    public function test_user_management_page_lists_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('user.index'))
            ->assertOk()
            ->assertSee('Manajemen User');
    }

    public function test_user_can_be_created_from_management_page(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('user.store'), [
                'name' => 'User Baru',
                'email' => 'userbaru@example.com',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect(route('user.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'User Baru',
            'email' => 'userbaru@example.com',
        ]);
    }

    public function test_username_and_password_can_be_updated_from_management_page(): void
    {
        $admin = User::factory()->create();
        $target = User::factory()->create([
            'name' => 'Target Lama',
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($admin)
            ->put(route('user.update', $target), [
                'name' => 'Target Baru',
                'email' => $target->email,
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect(route('user.index'));

        $target->refresh();

        $this->assertSame('Target Baru', $target->name);
        $this->assertTrue(Hash::check('password-baru', $target->password));
    }

    public function test_user_cannot_delete_their_own_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->delete(route('user.destroy', $user))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }
}
