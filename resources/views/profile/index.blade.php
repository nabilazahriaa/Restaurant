@extends($layout ?? 'layouts.app')

@section('title', '| Profil Saya')

@section('content')

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 text-center">
            <div class="card-body p-4">
                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width: 100px; height: 100px;">
                    <i class="bi bi-person-circle text-primary" style="font-size: 60px;"></i>
                </div>
                <h5 class="fw-bold">{{ $user->name }}</h5>
                <p class="text-muted small">{{ $user->role == 'admin' ? '👑 Administrator' : '🍽️ Customer' }}</p>
                <hr>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary w-100 rounded-pill">
                    <i class="bi bi-pencil"></i> Edit Profil
                </a>
                <a href="{{ route('profile.change-password') }}" class="btn btn-outline-warning w-100 rounded-pill mt-2">
                    <i class="bi bi-key"></i> Ganti Password
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold border-0 pt-4">
                <i class="bi bi-info-circle text-primary"></i> Informasi Akun
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="text-muted small">Nama Lengkap</div>
                        <div class="fw-semibold">{{ $user->name }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Email</div>
                        <div class="fw-semibold">{{ $user->email }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Role</div>
                        <div class="fw-semibold">
                            @if($user->role == 'admin')
                                <span class="badge bg-primary">Admin</span>
                            @else
                                <span class="badge bg-success">Pembeli</span>
                            @endif
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="text-muted small">Nomor Telepon</div>
                        <div class="fw-semibold">{{ $user->phone ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Bergabung Sejak</div>
                        <div class="fw-semibold">{{ $user->created_at->format('d F Y') }}</div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <div class="text-muted small">Alamat</div>
                        <div class="fw-semibold">{{ $user->address ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection