<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bx bx-lock me-2"></i>Update Password
        </h5>
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            <div class="mb-3">
                <label for="current_password" class="form-label">Password Saat Ini</label>
                <input id="current_password" name="current_password" type="password" 
                       class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password Baru</label>
                <input id="password" name="password" type="password" 
                       class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" 
                       class="form-control" required autocomplete="new-password">
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-lock me-2"></i>Update Password
                </button>

                @if (session('status') === 'password-updated')
                    <div class="alert alert-success mb-0 py-2">
                        <i class="bx bx-check-circle me-2"></i>Password diperbarui.
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>