@extends('layouts.app')

@section('judul', 'Manajemen User - Sistem Pakar CBR & CF')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Manajemen User</h4>
            <small class="text-muted">Kelola akun pengguna, username, email, dan kata sandi</small>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
            <i class="bx bx-plus me-1"></i> Tambah User
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Daftar Pengguna</h5>
        </div>
        <div class="table-responsive text-nowrap p-4">
            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th class="ps-4" width="60">#</th>
                        <th>Username / Nama</th>
                        <th>Email</th>
                        <th>Terdaftar</th>
                        <th class="text-center" width="170">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td class="ps-4">{{ $users->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm me-2">
                                    <img src="{{ $u->photo_url }}" alt="avatar" class="rounded-circle object-fit-cover">
                                </div>
                                <div>
                                    <span class="fw-semibold">{{ $u->name }}</span>
                                    @if($u->id === auth()->id())
                                        <span class="badge bg-label-info ms-1">Anda</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->created_at?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td class="text-center">
                            <div class="btn-group gap-2">
                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#edit{{ $u->id }}">
                                    <i class="bx bx-edit-alt"></i>
                                </button>
                                @if($u->id !== auth()->id())
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapus{{ $u->id }}">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Tidak dapat menghapus akun sendiri">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data pengguna tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="card-footer bg-white border-top py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Menampilkan {{ $users->firstItem() ?? 0 }} sampai {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} data
                    </small>
                    <div>
                        {{ $users->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
@foreach($users as $u)
<div class="modal fade" id="edit{{ $u->id }}" tabindex="-1" aria-labelledby="labelEdit{{ $u->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('user.update', $u->id) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title" id="labelEdit{{ $u->id }}">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="name{{ $u->id }}">Username / Nama</label>
                    <input type="text" id="name{{ $u->id }}" name="name" class="form-control" value="{{ $u->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="email{{ $u->id }}">Email</label>
                    <input type="email" id="email{{ $u->id }}" name="email" class="form-control" value="{{ $u->email }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="password{{ $u->id }}">Kata Sandi Baru <small class="text-muted fw-normal">(opsional)</small></label>
                    <div class="input-group">
                        <input type="password" id="password{{ $u->id }}" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                        <span class="input-group-text password-toggle" data-target="password{{ $u->id }}" title="Tampilkan kata sandi">
                            <i class="bx bx-show"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="password_confirmation{{ $u->id }}">Konfirmasi Kata Sandi Baru</label>
                    <div class="input-group">
                        <input type="password" id="password_confirmation{{ $u->id }}" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru">
                        <span class="input-group-text password-toggle" data-target="password_confirmation{{ $u->id }}" title="Tampilkan kata sandi">
                            <i class="bx bx-show"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus --}}
@if($u->id !== auth()->id())
<div class="modal fade" id="hapus{{ $u->id }}" tabindex="-1" aria-labelledby="labelHapus{{ $u->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="modal-content">
            @csrf @method('DELETE')
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pb-0">
                <div class="text-danger mb-3">
                    <i class="bx bx-error-circle display-1"></i>
                </div>
                <h5 class="modal-title mb-2" id="labelHapus{{ $u->id }}">Hapus User?</h5>
                <p class="text-muted">User <strong>{{ $u->name }}</strong> akan dihapus permanen dari sistem.</p>
            </div>
            <div class="modal-footer border-0 justify-content-center pt-2 pb-4">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">
                    <i class="bx bx-trash me-1"></i> Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="labelTambahUser" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('user.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="labelTambahUser">Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="new_name">Username / Nama</label>
                    <input type="text" id="new_name" name="name" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="new_email">Email</label>
                    <input type="email" id="new_email" name="email" class="form-control" placeholder="nama@email.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="new_password">Kata Sandi</label>
                    <div class="input-group">
                        <input type="password" id="new_password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                        <span class="input-group-text password-toggle" data-target="new_password" title="Tampilkan kata sandi">
                            <i class="bx bx-show"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="new_password_confirmation">Konfirmasi Kata Sandi</label>
                    <div class="input-group">
                        <input type="password" id="new_password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                        <span class="input-group-text password-toggle" data-target="new_password_confirmation" title="Tampilkan kata sandi">
                            <i class="bx bx-show"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
