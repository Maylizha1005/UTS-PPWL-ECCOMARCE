<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0 text-danger">
            <i class="bx bx-trash me-2"></i>Hapus Akun
        </h5>
    </div>
    <div class="card-body">
        <div class="alert alert-warning">
            <h6 class="alert-heading">Hapus Akun</h6>
            <p class="mb-3">
                Setelah akun Anda dihapus, semua data dan resource akan dihapus secara permanen. 
                Sebelum menghapus akun, harap unduh data atau informasi yang ingin Anda simpan.
            </p>

            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                <i class="bx bx-trash me-2"></i>Hapus Akun
            </button>
        </div>

        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-danger">Konfirmasi Hapus Akun</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus akun Anda?</p>
                        <p class="text-danger"><strong>Tindakan ini tidak dapat dibatalkan.</strong></p>
                        
                        <form method="post" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                            @csrf
                            @method('delete')
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       required placeholder="Masukkan password untuk konfirmasi">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" form="deleteAccountForm" class="btn btn-danger">
                            <i class="bx bx-trash me-2"></i>Hapus Akun
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>