<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $transaksi->id_transaksi }} - Es Teh Nusantara</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background: #f8fafc;
            padding: 30px;
            color: #1e293b;
        }
        .struk {
            width: 380px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .header h2 {
            color: #059669;
            margin: 0 0 5px 0;
        }
        .header p {
            margin: 0;
            font-size: 12px;
            color: #64748b;
        }
        .info {
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th, td {
            padding: 8px 3px;
            text-align: left;
        }
        th {
            border-bottom: 1px dashed #cbd5e1;
        }
        .right {
            text-align: right;
        }
        .summary {
            border-top: 1px dashed #cbd5e1;
            margin-top: 12px;
            padding-top: 12px;
            font-size: 13px;
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
        }
        .row.total {
            font-weight: bold;
            font-size: 15px;
        }
        .footer {
            text-align: center;
            border-top: 1px dashed #cbd5e1;
            margin-top: 20px;
            padding-top: 15px;
            font-size: 12px;
            color: #64748b;
        }
        .actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
        }
        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }
        .btn-print {
            background: #059669;
            color: white;
        }
        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }
        @media print {
            body { background: white; padding: 0; }
            .struk { box-shadow: none; width: 100%; border-radius: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>

@php
    $nominalBayar = $transaksi->pembayaran->nominal_bayar ?? $transaksi->total_bayar;
    $kembalian = max(0, $nominalBayar - $transaksi->total_bayar);
@endphp

<div class="struk">
    <div class="header">
        <h2>ES TEH NUSANTARA</h2>
        <p>Struk Pembayaran Resmi</p>
    </div>

    <div class="info">
        <div>ID Transaksi: #{{ $transaksi->id_transaksi }}</div>
        <div>Tanggal: {{ $transaksi->tanggal_transaksi }}</div>
        <div>Kasir: {{ $transaksi->user->nama ?? 'Self-Order' }}</div>
        <div>Pelanggan: <strong>{{ $transaksi->pesanan->pelanggan->nama_pelanggan ?? 'Pelanggan Umum' }}</strong></div>
        <div>Nomor Pesanan: #{{ $transaksi->pesanan->id_pesanan ?? '-' }}</div>
        <div>Sumber: {{ ($transaksi->pesanan->sumber_pesanan ?? 'kasir') === 'self-order' ? 'Self-Order (QRIS)' : 'Kasir (Cash)' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Menu</th>
                <th class="right">Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->pesanan->detail_pesanan as $detail)
                <tr>
                    <td>{{ $detail->menu->nama_menu ?? '-' }}</td>
                    <td class="right">{{ $detail->jumlah }}</td>
                    <td class="right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <div class="row total">
            <span>Total Bayar</span>
            <span>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="row">
            <span>Bayar ({{ $transaksi->pembayaran->metode_pembayaran ?? '-' }})</span>
            <span>Rp {{ number_format($nominalBayar, 0, ',', '.') }}</span>
        </div>
        <div class="row">
            <span>Kembalian</span>
            <span>Rp {{ number_format($kembalian, 0, ',', '.') }}</span>
        </div>
        <div class="row">
            <span>Status</span>
            <span>{{ $transaksi->status_transaksi }}</span>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda.<br>Selamat menikmati Es Teh!</p>
    </div>

    <div class="actions">
        @if(($transaksi->pesanan->sumber_pesanan ?? 'kasir') !== 'self-order')
    <a href="{{ url('/kasir') }}" class="btn btn-back">Pesanan Baru</a>
@endif
        <button onclick="window.print()" class="btn btn-print">Cetak Struk</button>
    </div>
</div>

</body>
</html>