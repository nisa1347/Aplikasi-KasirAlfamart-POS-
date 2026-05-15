<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Belanja</title>
    <style>
        @page {
            size: auto;
            margin: 0;
        }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 58mm;
            margin: 0;
            padding: 5px;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 14px;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
        }
        .items {
            margin: 10px 0;
        }
        .item {
            margin-bottom: 5px;
        }
        .item-name {
            display: block;
        }
        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
        }
        .total {
            border-top: 1px dashed #000;
            margin-top: 10px;
            padding-top: 5px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        .total-row.bold {
            font-weight: bold;
            font-size: 13px;
        }
        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
        }
        @media print {
            body {
                width: 58mm;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>ALFAMART PASIR GEDE</h2>
        <p>JL. RAYA PASIR GEDE RT.003 RW. CIANJUR</p>
        <p>Telp: 021-23026019</p>
        <p>Kasir: {{ $transaction->user->name }}</p>
        <p>No: {{ $transaction->kode_transaksi }}</p>
        <p>{{ $transaction->created_at->format('d-m-Y H:i:s') }}</p>
    </div>

    <div class="items">
        @foreach($transaction->items as $item)
        <div class="item">
            <span class="item-name">{{ $item->product->nama_item }}</span>
            <div class="item-detail">
                <span>{{ $item->qty }} x {{ number_format($item->harga, 0, ',', '.') }}</span>
                <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="total">
        <div class="total-row">
            <span>Total Item</span>
            <span>{{ $transaction->items->count() }}</span>
        </div>
        <div class="total-row">
            <span>Subtotal</span>
            <span>{{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
        </div>
        @if($transaction->diskon > 0)
        <div class="total-row">
            <span>Diskon</span>
            <span>{{ number_format($transaction->diskon, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="total-row">
            <span>TOTAL</span>
            <span>{{ number_format($transaction->total, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Tunai</span>
            <span>{{ number_format($transaction->uang_diterima, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Kembalian</span>
            <span>{{ number_format($transaction->kembalian, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar</p>
        <br>
        <p>================================</p>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">
            🖨️ Cetak Struk
        </button>
        <button onclick="window.location.href='{{ route('kasir') }}'" style="padding: 10px 20px; cursor: pointer; margin-left: 10px;">
            ← Kembali
        </button>
    </div>

    <script>
        // Auto print saat halaman load
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>