<style>
    .produk-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.2s;
        height: 100%;
    }
    .produk-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.15);
    }
    .produk-image {
        height: 180px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px 12px 0 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 48px;
    }
    .produk-badge {
        position: absolute;
        top: 10px;
        right: 10px;
    }
    .stok-aman { background: #28a745; color: white; }
    .stok-rendah { background: #ffc107; color: #000; }
    .stok-habis { background: #dc3545; color: white; }
    .harga-besar {
        font-size: 1.5rem;
        font-weight: bold;
        color: #28a745;
    }
    .btn-action {
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.85rem;
    }
</style>

<div class="container-fluid pt-3">
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-box"></i> Data Produk</h3>
                <a href="/admin/produk/create" class="btn btn-success btn-lg">
                    <i class="fas fa-plus"></i> Tambah Produk
                </a>
            </div>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        @forelse ($produk as $item)
        <div class="col">
            <div class="card produk-card h-100">
                <div class="produk-image">
                    <i class="fas fa-box-open"></i>
                </div>
                <div class="card-body d-flex flex-column">
                    <span class="produk-badge badge {{ $item->stok > 10 ? 'stok-aman' : ($item->stok > 0 ? 'stok-rendah' : 'stok-habis') }} p-2">
                        {{ $item->stok > 0 ? 'Stok: ' . $item->stok : 'Habis' }}
                    </span>
                    <h5 class="card-title">{{ $item->nama }}</h5>
                    <p class="text-muted small mb-2">
                        <i class="fas fa-tag me-1"></i> Kategori: {{ optional($item->kategori)->nama }}
                    </p>
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="harga-besar">Rp {{ number_format($item->harga,0,'.','.') }}</span>
                            <span class="badge bg-primary">Stok: {{ $item->stok }}</span>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="/admin/produk/{{$item->id}}/edit" class="btn btn-outline-primary btn-action">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <form action="/admin/produk/{{$item->id}}" method="POST" style="display:inline;">
                                @method('delete')
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-action" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                <h4>Belum ada produk</h4>
                <a href="/admin/produk/create" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Produk Pertama
                </a>
            </div>
        </div>
        @endforelse
    </div>
</div>