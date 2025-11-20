@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        'Produk' => route('products.index'),
        'Edit Produk' => ''
    ]" />

    <!-- Basic Layout & Basic with Icons -->
    <div class="row">
        <div class="mb-4">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back"></i> Kembali
            </a>
        </div>

        <!-- Basic with Icons -->
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Edit Produk: {{ $product->nama }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="foto">Foto Produk</label>
                            <div class="col-sm-10">
                                <!-- Preview Foto Saat Ini -->
                                @if($product->foto)
                                <div class="mb-3">
                                    <p class="text-muted">Foto saat ini:</p>
                                    <img src="{{ asset('storage/' . $product->foto) }}" 
                                         alt="{{ $product->nama }}" 
                                         class="img-thumbnail" 
                                         width="150"
                                         style="object-fit: cover; height: 150px;">
                                </div>
                                @endif
                                
                                <div class="input-group input-group-merge">
                                    <input
                                        type="file"
                                        name="foto"
                                        class="form-control @error('foto') is-invalid @enderror"
                                        id="foto"
                                        aria-describedby="fotoHelp"
                                        aria-label="Upload"
                                        accept="image/*"
                                    />
                                    @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div id="fotoHelp" class="form-text">Kosongkan jika tidak ingin mengubah foto. Format: JPEG, PNG, JPG, GIF, SVG, WEBP (Max: 2MB)</div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="nama">Nama Produk</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="namaIcon" class="input-group-text">
                                        <i class="bx bx-package"></i>
                                    </span>
                                    <input
                                        type="text"
                                        name="nama"
                                        class="form-control @error('nama') is-invalid @enderror"
                                        id="nama"
                                        placeholder="Masukkan nama produk"
                                        aria-label="Nama produk"
                                        aria-describedby="namaIcon"
                                        value="{{ old('nama', $product->nama) }}"
                                        required
                                    />
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="kategori_id">Kategori</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="kategoriIcon" class="input-group-text">
                                        <i class="bx bx-category"></i>
                                    </span>
                                    <select name="kategori_id" id="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('kategori_id', $product->kategori_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kategori_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="deskripsi">Deskripsi</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="deskripsiIcon" class="input-group-text">
                                        <i class="bx bx-comment-detail"></i>
                                    </span>
                                    <textarea
                                        name="deskripsi"
                                        id="deskripsi"
                                        class="form-control @error('deskripsi') is-invalid @enderror"
                                        placeholder="Masukkan deskripsi produk"
                                        aria-label="Deskripsi produk"
                                        aria-describedby="deskripsiIcon"
                                        rows="4"
                                        required
                                    >{{ old('deskripsi', $product->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="harga">Harga</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="hargaIcon" class="input-group-text">
                                        <i class="bx bx-dollar-circle"></i>
                                    </span>
                                    <input
                                        type="number"
                                        name="harga"
                                        id="harga"
                                        class="form-control @error('harga') is-invalid @enderror"
                                        placeholder="0"
                                        aria-label="Harga produk"
                                        aria-describedby="hargaIcon"
                                        value="{{ old('harga', $product->harga) }}"
                                        min="0"
                                        step="100"
                                        required
                                    />
                                    @error('harga')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 form-label" for="stok">Stok</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <span id="stokIcon" class="input-group-text">
                                        <i class="bx bx-package"></i>
                                    </span>
                                    <input
                                        type="number"
                                        name="stok"
                                        id="stok"
                                        class="form-control @error('stok') is-invalid @enderror"
                                        placeholder="0"
                                        aria-label="Stok produk"
                                        aria-describedby="stokIcon"
                                        value="{{ old('stok', $product->stok) }}"
                                        min="0"
                                        required
                                    />
                                    @error('stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-end">
                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-save"></i> Update Produk
                                </button>
                                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                    <i class="bx bx-x"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Format input harga secara real-time
    document.getElementById('harga').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\./g, '');
        if (!isNaN(value)) {
            e.target.value = new Intl.NumberFormat('id-ID').format(value);
        }
    });

    // Validasi form sebelum submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const harga = document.getElementById('harga');
        // Hapus format titik sebelum submit
        if (harga.value.includes('.')) {
            harga.value = harga.value.replace(/\./g, '');
        }
    });
</script>
@endpush