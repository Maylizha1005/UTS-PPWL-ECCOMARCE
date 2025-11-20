<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bx bx-user me-2"></i>Informasi Profil
        </h5>
    </div>
    <div class="card-body">
        <p class="text-muted mb-4">
            Perbarui informasi profil dan alamat email akun Anda.
        </p>

        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email', $user->email) }}" required autocomplete="username">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-3">
                        <p class="text-warning mb-2">Alamat email Anda belum terverifikasi.</p>
                        <button form="send-verification" class="btn btn-sm btn-outline-warning">
                            Klik di sini untuk mengirim ulang email verifikasi
                        </button>

                        @if (session('status') === 'verification-link-sent')
                            <div class="alert alert-success mt-2">
                                Tautan verifikasi baru telah dikirim ke alamat email Anda.
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-2"></i>Simpan
                </button>

                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success mb-0 py-2">
                        <i class="bx bx-check-circle me-2"></i>Disimpan.
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>