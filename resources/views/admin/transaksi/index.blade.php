<style>
    :root {
        --primary: #3b82f6;
        --primary-dark: #2563eb;
        --secondary: #6366f1;
        --dark: #1f2937;
        --light: #f3f4f6;
        --success: #3b82f6;
        --danger: #ef4444;
        --warning: #f59e0b;
    }

    body {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .page-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        border-radius: 16px;
        padding: 30px 25px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
    }

    .page-header h2 {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
    }

    .page-header p {
        margin: 8px 0 0;
        opacity: 0.9;
        font-size: 1rem;
    }

    .card-modern {
        border: none;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        background: #fff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.12);
    }

    .card-header-modern {
        background: transparent;
        border: none;
        padding: 20px 24px;
        border-bottom: 2px solid #f8fafc;
        border-radius: 16px 16px 0 0 !important;
    }

    .card-header-modern h5 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--dark);
        display: flex;
        align-items: center;
    }

    .card-header-modern h5 i {
        color: var(--primary);
        margin-right: 10px;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
        display: block;
    }

    .form-select, .form-control {
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .form-select:focus, .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        outline: none;
    }

    .btn-modern {
        border-radius: 10px;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-primary-modern {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
    }

    .btn-primary-modern:hover {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.3);
    }

    .btn-outline-modern {
        border: 2px solid var(--primary);
        color: var(--primary);
        background: transparent;
    }

    .btn-outline-modern:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-1px);
    }

    .table-modern {
        border-radius: 10px;
        overflow: hidden;
    }

    .table-modern thead th {
        background: #f8fafc;
        border: none;
        color: #64748b;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 14px 16px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-modern tbody td {
        border: none;
        border-bottom: 1px solid #f1f5f9;
        padding: 14px 16px;
        font-size: 0.95rem;
        color: var(--dark);
    }

    .table-modern tbody tr:hover {
        background: #eff6ff;
        transition: background 0.2s ease;
    }

    .total-badge {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        display: inline-block;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .stok-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stok-aman { background: #dbeafe; color: #1e40af; }
    .stok-rendah { background: #fef3c7; color: #92400e; }
    .stok-habis { background: #fee2e2; color: #991b1b; }

    .pagination .page-link {
        border: none;
        color: var(--dark);
        margin: 0 4px;
        border-radius: 8px;
    }

    .pagination .page-link:hover {
        background: var(--primary);
        color: white;
    }

    .pagination .page-item.active .page-link {
        background: var(--primary);
        color: white;
    }

    .btn-cetak {
        background: linear-gradient(135deg, var(--secondary) 0%, #4f46e5 100%);
        color: white;
    }

    .btn-cetak:hover {
        background: linear-gradient(135deg, #4f46e5 0%, var(--secondary) 100%);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 16px;
        opacity: 0.3;
    }

    /* Perkecil icon panah dari pagination */
    .pagination-wrapper svg,
    .pagination-wrapper i,
    .pagination-wrapper span[class*="fa-"],
    .pagination-wrapper [class^="fas"],
    .pagination-wrapper [class*=" fa-"],
    .pagination-wrapper .page-link svg,
    .pagination-wrapper .page-link i,
    .pagination-wrapper .page-link span[class*="fa-"],
    .pagination-wrapper .page-link [class^="fas"],
    .pagination-wrapper .page-link [class*=" fa-"],
    .pagination-wrapper [aria-label*="previous"] svg,
    .pagination-wrapper [aria-label*="next"] svg,
    .pagination-wrapper [aria-label="Previous"] svg,
    .pagination-wrapper [aria-label="Next"] svg {
        width: 12px !important;
        height: 12px !important;
        font-size: 12px !important;
        opacity: 0.6 !important;
    }
    .pagination {
        justify-content: center;
        margin-top: 1.5rem;
    }
    .pagination .page-link {
        padding: 0.5rem 0.9rem;
        font-size: 0.9rem;
        min-width: 2.6rem;
        text-align: center;
    }
    .pagination .page-item.disabled .page-link {
        color: #94a3b8;
        pointer-events: none;
        background: #f8fafc;
    }
</style>

<div class="row">
    <div class="col-12 mb-4">
        <div class="page-header">
            <h2><i class="fas fa-cash-register me-2"></i>Kasir - Transaksi</h2>
            <p>Kelola transaksi penjualan dengan mudah dan cepat</p>
        </div>
    </div>
</div>
    <!-- Form Transaksi -->
    <div class="col-md-4">
        <div class="card card-modern">
            <div class="card-header-modern">
                <h5><i class="fas fa-plus-circle me-2"></i>Transaksi Baru</h5>
            </div>
            <div class="card-body">
                <form action="/admin/transaksi" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Produk</label>
                        <select name="produk_id" class="form-select" required onchange="updateHarga()">
                            <option value="">-- Pilih Produk --</option>
                            @forelse ($produk as $item)
                            <option value="{{ $item->id }}" data-harga="{{ $item->harga }}" data-stok="{{ $item->stok }}">
                                {{ $item->nama }} <span class="badge stok-badge {{ $item->stok > 10 ? 'stok-aman' : ($item->stok > 0 ? 'stok-rendah' : 'stok-habis') }}">Stok {{ $item->stok }}</span>
                            </option>
                            @empty
                            <option disabled>Tidak ada produk</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Satuan</label>
                        <input type="text" name="harga_satuan" class="form-control" readonly>
                        <input type="hidden" name="harga" id="hiddenHarga">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" value="1" min="1" required oninput="hitungTotal()">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total</label>
                        <input type="text" class="form-control" readonly id="totalDisplay">
                        <input type="hidden" name="total_harga" id="hiddenTotal">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Transaksi</label>
                        <input type="date" name="tanggal_transaksi" class="form-control" value="{{ old('tanggal_transaksi', now()->format('Y-m-d')) }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary-modern w-100 mb-2">Simpan Transaksi</button>
                    <a href="{{ url('/admin/transaksi') }}" class="btn btn-outline-modern w-100">Reset</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="col-md-8">
        <div class="card card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center flex-nowrap">
                <div>
                    <h5><i class="fas fa-history me-2"></i>Riwayat Transaksi</h5>
                    <p class="mb-0" style="font-size:0.85rem; opacity:0.7;">Total {{ $transaksi->count() }} transaksi</p>
                </div>
                <div class="d-flex gap-2 ms-auto">
                    <a href="/admin/transaksi/cetak/all" class="btn btn-cetak btn-sm">
                        <i class="fas fa-print me-1"></i> Cetak Semua
                    </a>
                    <span class="total-badge">Rp {{ number_format($transaksi->sum('total_harga'), 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}</td>
                                <td>{{ $item->produk->nama ?? '-' }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="/admin/transaksi/{{ $item->id }}/cetak" class="btn btn-outline-primary btn-sm" target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pagination-wrapper">
                    {{ $transaksi->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateHarga() {
        const select = document.querySelector('select[name="produk_id"]');
        const opt = select.options[select.selectedIndex];
        const hargaInput = document.getElementById('hiddenHarga');
        const hargaDisplay = document.querySelector('input[name="harga_satuan"]');
        const jumlahInput = document.querySelector('input[name="jumlah"]');

        if (opt.value) {
            hargaInput.value = opt.getAttribute('data-harga');
            hargaDisplay.value = 'Rp ' + formatRupiah(opt.getAttribute('data-harga'));
            jumlahInput.max = opt.getAttribute('data-stok');
            hitungTotal();
        } else {
            hargaInput.value = '';
            hargaDisplay.value = '';
            jumlahInput.max = 999;
        }
    }

    function hitungTotal() {
        const harga = document.getElementById('hiddenHarga').value;
        const jumlah = document.querySelector('input[name="jumlah"]').value;
        const totalDisplay = document.getElementById('totalDisplay');
        const hiddenTotal = document.getElementById('hiddenTotal');

        if (harga && jumlah) {
            const total = parseInt(harga) * parseInt(jumlah);
            totalDisplay.value = 'Rp ' + formatRupiah(total);
            hiddenTotal.value = total;
        } else {
            totalDisplay.value = 'Rp 0';
            hiddenTotal.value = 0;
        }
    }

    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
</script>
