<style>
    .form-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    .form-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px 15px 0 0;
        color: white;
        padding: 25px;
    }
    .form-body {
        padding: 30px;
    }
    .form-control {
        border-radius: 8px;
        border: 1px solid #e1e5e9;
        padding: 12px 15px;
    }
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .form-select {
        border-radius: 8px;
        border: 1px solid #e1e5e9;
        padding: 12px 15px;
    }
    .btn-simpan {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        color: white;
        font-weight: 600;
    }
    .btn-simpan:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
</style>

<div class="container-fluid pt-3">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card form-card">
                <div class="form-header">
                    <h4><i class="fas fa-plus-circle me-2"></i>@isset($produk) Edit Produk @else Tambah Produk @endisset</h4>
                </div>
                <div class="form-body">
                    @isset($produk)
                        <form action="/admin/produk/{{$produk->id}}" method="POST">
                            @method('put')
                    @else
                    <form action="/admin/produk" method="POST">
                    @endisset

                        @csrf
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold"><b>Kategori</b></label>
                                <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategori as $item)
                                        <option value="{{ $item->id }}" {{ isset($produk) && $produk->kategori_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold"><b>Jenis (Slug)</b></label>
                                <input type="text" class="form-control @error('slug') is-invalid @enderror" name="slug" placeholder="contoh: elektronik" value="{{ isset ($produk) ? $produk->slug : ''}}" required>
                                @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><b>Nama Produk</b></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" placeholder="Nama Produk" value="{{ isset ($produk) ? $produk->nama : ''}}" required>
                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><b>Deskripsi</b></label>
                            <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Deskripsi Produk">{{ isset ($produk) ? $produk->deskripsi : '' }}</textarea>
                            @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold"><b>Harga</b></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">Rp</span>
                                    <input type="number" class="form-control @error('harga') is-invalid @enderror" name="harga" placeholder="Harga" value="{{ isset ($produk) ? $produk->harga : ''}}" required>
                                </div>
                                @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold"><b>Stok</b></label>
                                <input type="number" class="form-control @error('stok') is-invalid @enderror" name="stok" placeholder="Stok" value="{{ isset ($produk) ? $produk->stok : ''}}" required>
                                @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/admin/produk" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-simpan px-4">
                                <i class="fas fa-save me-1"></i>Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>