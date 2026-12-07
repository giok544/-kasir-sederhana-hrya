<style>
    /* Landscape orientation untuk layar dan cetak */
    @page {
        size: landscape;
        margin: 1cm;
    }
    body {
        width: 100vw;
        height: 100vh;
        overflow: auto;
    }
    .landscape-wrap {
        width: 100%;
        max-width: none;
        min-height: 100vh;
    }
    @media screen and (orientation: portrait) {
        body {
            transform: rotate(90deg);
            transform-origin: top left;
            width: 100vh;
            height: 100vw;
            overflow-x: hidden;
            overflow-y: auto;
            position: absolute;
            top: 0;
            left: 0;
        }
    }
    @media print {
        @page {
            size: landscape;
        }
        body {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="container-fluid pt-2 landscape-wrap">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-cash-register"></i> Kasir - Transaksi Baru</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Input Produk</h5>
                                    <form id="formTransaksi" action="/admin/transaksi" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label><b>Kasir</b></label>
                                            <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                        </div>
                                        <div class="mb-3">
                                            <label><b>Pilih Produk</b></label>
                                            <select name="produk_id" id="produkSelect" class="form-select" required onchange="updateHarga()">
                                                <option value="">-- Pilih Produk --</option>
                                                @foreach ($produk as $item)
                                                    <option value="{{ $item->id }}" data-harga="{{ $item->harga }}" data-stok="{{ $item->stok }}">
                                                        {{ $item->nama }} (Stok: {{ $item->stok }}) - Rp {{ number_format($item->harga,0,'.','.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label><b>Harga Satuan</b></label>
                                            <input type="text" class="form-control" id="hargaSatuan" readonly>
                                            <input type="hidden" name="harga_satuan" id="hiddenHargaSatuan">
                                        </div>
                                        <div class="mb-3">
                                            <label><b>Jumlah</b></label>
                                            <input type="number" class="form-control" name="jumlah" id="jumlahInput" value="1" min="1" oninput="hitungTotal()" required>
                                        </div>
                                        <div class="mb-3">
                                            <label><b>Total</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="text" class="form-control" id="totalDisplay" readonly>
                                                <input type="hidden" name="total_harga" id="hiddenTotal">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><b>Tanggal Transaksi</b></label>
                                            <input type="date" class="form-control" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', now()->format('Y-m-d')) }}" required>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-success btn-lg" id="btnSimpan">
                                                <i class="fas fa-save"></i> Simpan Transaksi
                                            </button>
                                            <a href="/admin/transaksi" class="btn btn-secondary">Batal</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5><i class="fas fa-boxes"></i> Daftar Produk Tersedia</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Produk</th>
                                                    <th>Harga</th>
                                                    <th>Stok</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($produk as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->nama }}</td>
                                                    <td>Rp {{ number_format($item->harga,0,'.','.') }}</td>
                                                    <td>
                                                        <span class="badge {{ $item->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $item->stok }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($item->stok > 0)
                                                            <button type="button" class="btn btn-primary btn-sm pilih-produk" 
                                                                data-id="{{ $item->id }}"
                                                                data-nama="{{ $item->nama }}"
                                                                data-harga="{{ $item->harga }}"
                                                                data-stok="{{ $item->stok }}">
                                                                <i class="fas fa-plus"></i> Pilih
                                                            </button>
                                                        @else
                                                            <span class="text-danger small">Habis</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function updateHarga() {
        const select = document.getElementById('produkSelect');
        const selectedOption = select.options[select.selectedIndex];
        const hargaSatuan = document.getElementById('hargaSatuan');
        const hiddenHarga = document.getElementById('hiddenHargaSatuan');
        const jumlahInput = document.getElementById('jumlahInput');
        const totalDisplay = document.getElementById('totalDisplay');
        const hiddenTotal = document.getElementById('hiddenTotal');

        if (selectedOption.value) {
            const harga = parseInt(selectedOption.getAttribute('data-harga'));
            const stok = parseInt(selectedOption.getAttribute('data-stok'));

            hargaSatuan.value = 'Rp ' + formatRupiah(harga);
            hiddenHarga.value = harga;

            jumlahInput.max = stok;
            if (parseInt(jumlahInput.value) > stok) {
                jumlahInput.value = stok;
            }

            hitungTotal();
        } else {
            hargaSatuan.value = '';
            hiddenHarga.value = '';
            totalDisplay.value = '';
            hiddenTotal.value = '';
        }
    }

    function hitungTotal() {
        const hargaSatuan = document.getElementById('hiddenHargaSatuan');
        const jumlahInput = document.getElementById('jumlahInput');
        const totalDisplay = document.getElementById('totalDisplay');
        const hiddenTotal = document.getElementById('hiddenTotal');

        if (hargaSatuan.value && jumlahInput.value) {
            const total = parseInt(hargaSatuan.value) * parseInt(jumlahInput.value);
            totalDisplay.value = 'Rp ' + formatRupiah(total);
            hiddenTotal.value = total;
        } else {
            totalDisplay.value = '';
            hiddenTotal.value = '';
        }
    }

    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    document.querySelectorAll('.pilih-produk').forEach(btn => {
        btn.addEventListener('click', function() {
            const select = document.getElementById('produkSelect');
            const id = this.getAttribute('data-id');
            const harga = this.getAttribute('data-harga');
            const stok = this.getAttribute('data-stok');

            select.value = id;
            document.getElementById('hargaSatuan').value = 'Rp ' + formatRupiah(parseInt(harga));
            document.getElementById('hiddenHargaSatuan').value = harga;
            document.getElementById('jumlahInput').value = 1;
            document.getElementById('jumlahInput').max = stok;
            hitungTotal();

            document.querySelector('.card-body').scrollIntoView({ behavior: 'smooth' });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        updateHarga();
    });
</script>