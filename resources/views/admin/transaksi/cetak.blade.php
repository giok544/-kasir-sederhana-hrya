<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi #{{ $transaksi->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
        }
        .struk {
            max-width: 300px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 20px;
            background: #fff;
        }
        .struk-header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .struk-title {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }
        .struk-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .struk-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .struk-table th,
        .struk-table td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .struk-table th {
            text-align: right;
        }
        .struk-total {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            border-top: 2px solid #333;
            padding-top: 10px;
        }
        .struk-footer {
            text-align: center;
            font-size: 12px;
            margin-top: 30px;
            border-top: 1px solid #333;
            padding-top: 10px;
        }
        .print-btn {
            text-align: center;
            margin-top: 20px;
        }
        @media print {
            .print-btn {
                display: none;
            }
            body {
                padding: 0;
            }
            .struk {
                border: none;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="struk-header">
            <h2 class="struk-title">STRUK PEMBELIAN</h2>
            <p class="mb-0">Toko Kasir</p>
        </div>

        <div class="struk-info">
            <span><strong>No Struk:</strong> #{{ $transaksi->id }}</span>
            <span><strong>Tanggal:</strong> {{ $transaksi->tanggal_transaksi }}</span>
        </div>

        <div class="struk-info">
            <span><strong>Kasir:</strong> {{ $transaksi->user->name }}</span>
            <span><strong>Role:</strong> {{ ucfirst($transaksi->user->role) }}</span>
        </div>

        <table class="struk-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $transaksi->produk->nama }}</td>
                    <td>{{ $transaksi->jumlah }}</td>
                    <td>Rp {{ number_format($transaksi->produk->harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="struk-total">
            Total: Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
        </div>

        <div class="struk-footer">
            <p>Terima kasih telah berbelanja!</p>
            <p><small>Struk ini dicetak pada {{ now()->format('d-m-Y H:i:s') }}</small></p>
        </div>
    </div>

    <div class="print-btn text-center">
        <button onclick="window.print()" class="btn btn-primary btn-lg">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
        <a href="/admin/transaksi" class="btn btn-secondary ms-2">Kembali</a>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>