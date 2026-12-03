@extends('layouts.app')

@section('judul', 'Profil Pengguna - Sistem Pakar CBR & CF')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Profil Pengguna</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    {{-- Profile Hero --}}
    <div class="card profile-hero border-0 shadow-sm mb-4">
        <div class="profile-cover"></div>
        <div class="card-body pt-0">
            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-3 gap-md-4 profile-hero-body">
                <div class="profile-avatar-wrapper">
                    <img src="{{ $user->photo_url }}" alt="Foto Profil" class="profile-avatar" id="profileAvatar">
                    <button type="button" class="btn btn-primary btn-sm profile-avatar-edit"
                        data-bs-toggle="modal" data-bs-target="#modalFoto" title="Ganti foto profil">
                        <i class="bx bx-camera"></i>
                    </button>
                </div>

                <div class="flex-grow-1 text-center text-md-start profile-info">
                    <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                    <div class="text-muted mb-2">
                        <i class="bx bx-envelope me-1"></i>{{ $user->email }}
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start">
                        <span class="badge bg-label-primary"><i class="bx bx-shield-quarter me-1"></i>Administrator</span>
                        <span class="badge bg-label-success"><i class="bx bx-check-circle me-1"></i>Akun Aktif</span>
                        <span class="badge bg-label-info"><i class="bx bx-calendar me-1"></i>Bergabung {{ $user->created_at?->translatedFormat('M Y') ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex gap-2 profile-actions">
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalFoto">
                        <i class="bx bx-image-add me-1"></i> Ganti Foto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Sidebar Ringkasan --}}
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent py-3">
                    <h6 class="mb-0 fw-bold"><i class="bx bx-id-card me-2 text-primary"></i>Ringkasan Akun</h6>
                </div>
                <div class="card-body pt-1">
                    <ul class="list-unstyled profile-detail-list mb-0">
                        <li>
                            <span class="label"><i class="bx bx-user"></i> Username</span>
                            <span class="value">{{ $user->name }}</span>
                        </li>
                        <li>
                            <span class="label"><i class="bx bx-envelope"></i> Email</span>
                            <span class="value text-break">{{ $user->email }}</span>
                        </li>
                        <li>
                            <span class="label"><i class="bx bx-calendar-plus"></i> Terdaftar</span>
                            <span class="value">{{ $user->created_at?->translatedFormat('d F Y') ?? '-' }}</span>
                        </li>
                        <li>
                            <span class="label"><i class="bx bx-time-five"></i> Diperbarui</span>
                            <span class="value">{{ $user->updated_at?->translatedFormat('d F Y') ?? '-' }}</span>
                        </li>
                        <li>
                            <span class="label"><i class="bx bx-lock-alt"></i> Keamanan</span>
                            <span class="value"><span class="badge bg-label-success">Terlindungi</span></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm profile-tip-card">
                <div class="card-body">
                    <div class="d-flex gap-3">
                        <div class="profile-tip-icon">
                            <i class="bx bx-bulb"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Tips Keamanan</h6>
                            <p class="small text-muted mb-0">Gunakan kata sandi minimal 8 karakter dengan kombinasi huruf, angka, dan simbol. Ganti kata sandi secara berkala.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Area --}}
        <div class="col-xl-8">
            {{-- Informasi Akun --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent py-3 d-flex align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bx bx-user-circle me-2 text-primary"></i>Informasi Akun</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold" for="name">Username / Nama</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bx-user"></i></span>
                                    <input type="text" id="name" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold" for="email">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Ubah Password --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent py-3">
                    <h6 class="mb-0 fw-bold"><i class="bx bx-lock-alt me-2 text-warning"></i>Ubah Kata Sandi</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning d-flex align-items-start mb-4" role="alert">
                        <i class="bx bx-info-circle me-2 fs-5"></i>
                        <div class="small">Masukkan kata sandi baru dan konfirmasinya. Kata sandi minimal 8 karakter.</div>
                    </div>

                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold" for="password">Kata Sandi Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bx-lock"></i></span>
                                    <input type="password" id="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Minimal 8 karakter" required>
                                    <span class="input-group-text password-toggle" data-target="password" title="Tampilkan kata sandi">
                                        <i class="bx bx-show"></i>
                                    </span>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bx-lock-open"></i></span>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-control" placeholder="Ulangi kata sandi baru" required>
                                    <span class="input-group-text password-toggle" data-target="password_confirmation" title="Tampilkan kata sandi">
                                        <i class="bx bx-show"></i>
                                    </span>
                                </div>
                                <small id="passwordMatch" class="d-block mt-1"></small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning">
                                <i class="bx bx-refresh me-1"></i> Ubah Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Ganti Foto --}}
<div class="modal fade" id="modalFoto" tabindex="-1" aria-labelledby="modalFotoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="modalFotoLabel">Ganti Foto Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @error('photo')
                    <div class="alert alert-danger py-2">{{ $message }}</div>
                @enderror

                <div class="text-center mb-3">
                    <img src="{{ $user->photo_url }}" alt="Preview" id="photoPreview" class="rounded-circle shadow-sm"
                        style="width: 140px; height: 140px; object-fit: cover;">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="photo">Pilih Foto Baru</label>
                    <input type="file" id="photo" name="photo" class="form-control @error('photo') is-invalid @enderror"
                        accept="image/jpeg,image/jpg,image/png,image/webp" required onchange="previewPhoto(event)">
                    <div class="form-text">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</div>
                </div>

                @if($user->photo)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="hapusFoto" onchange="document.getElementById('formHapusFoto').requestSubmit();">
                        <label class="form-check-label text-danger" for="hapusFoto">
                            Hapus foto saat ini dan gunakan avatar default
                        </label>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-upload me-1"></i> Unggah Foto
                </button>
            </div>
        </form>
    </div>
</div>

@if($user->photo)
<form id="formHapusFoto" action="{{ route('profile.photo.destroy') }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endif
@endsection

@push('styles')
<style>
    .profile-hero {
        border-radius: 1rem;
        overflow: hidden;
    }
    .profile-cover {
        height: 170px;
        background-image:
            radial-gradient(circle at 15% 20%, rgba(255, 255, 255, .25), transparent 40%),
            radial-gradient(circle at 85% 80%, rgba(255, 255, 255, .18), transparent 45%),
            linear-gradient(120deg, #10b981 0%, #059669 45%, #047857 100%);
        position: relative;
    }
    .profile-cover::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 0h20v20H0zM20 20h20v20H20z' fill='%23ffffff' fill-opacity='0.04'/%3E%3C/svg%3E");
    }
    .profile-hero-body {
        margin-top: -66px;
    }
    @media (min-width: 768px) {
        .profile-info,
        .profile-actions {
            padding-top: 82px;
        }
    }
    .profile-avatar-wrapper {
        position: relative;
        flex-shrink: 0;
    }
    .profile-avatar {
        width: 132px;
        height: 132px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .15);
        background: #fff;
    }
    .profile-avatar-edit {
        position: absolute;
        right: 4px;
        bottom: 4px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 3px solid #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .2);
    }
    .profile-avatar-edit i {
        font-size: 1.1rem;
    }
    .profile-detail-list li {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        padding: .85rem 0;
        border-bottom: 1px dashed #e7e7f0;
    }
    .profile-detail-list li:last-child {
        border-bottom: 0;
    }
    .profile-detail-list .label {
        color: #8592a3;
        font-size: .875rem;
        white-space: nowrap;
    }
    .profile-detail-list .label i {
        margin-right: .35rem;
    }
    .profile-detail-list .value {
        font-weight: 600;
        text-align: right;
    }
    .profile-tip-card {
        border-radius: 1rem;
        background: linear-gradient(135deg, #ecfdf5 0%, #f0fdfa 100%);
    }
    .profile-tip-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: linear-gradient(135deg, #10b981, #047857);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.4rem;
        box-shadow: 0 6px 14px rgba(16, 185, 129, .35);
    }
    .card {
        border-radius: .85rem;
    }
</style>
@endpush

@push('scripts')
<script>
    function previewPhoto(event) {
        const input = event.target;
        const preview = document.getElementById('photoPreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    @if($errors->has('photo'))
        document.addEventListener('DOMContentLoaded', function () {
            const modal = new bootstrap.Modal(document.getElementById('modalFoto'));
            modal.show();
        });
    @endif

    document.addEventListener('DOMContentLoaded', function () {
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');
        const match = document.getElementById('passwordMatch');

        if (!password || !confirmation || !match) return;

        function checkPasswordMatch() {
            if (!confirmation.value) {
                match.textContent = '';
                return;
            }

            if (password.value === confirmation.value) {
                match.className = 'd-block mt-1 small text-success';
                match.innerHTML = '<i class="bx bx-check-circle"></i> Kata sandi cocok';
            } else {
                match.className = 'd-block mt-1 small text-danger';
                match.innerHTML = '<i class="bx bx-x-circle"></i> Kata sandi belum sama';
            }
        }

        password.addEventListener('input', checkPasswordMatch);
        confirmation.addEventListener('input', checkPasswordMatch);
    });
</script>
@endpush
