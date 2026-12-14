<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris - Ruang Stok</title>
    <style>
        @page {
            margin: 24px 28px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #111827;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 18px;
            border-bottom: 2px solid #059669;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            color: #059669;
            font-size: 16px;
        }
        .header p {
            margin: 4px 0 0;
            color: #6B7280;
            font-size: 10px;
        }
        h3 {
            margin: 16px 0 8px;
            color: #111827;
            font-size: 13px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        th, td {
            border: 1px solid #D1D5DB;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #ECFDF5;
            color: #065F46;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge-in {
            color: #059669;
            font-weight: bold;
        }
        .badge-out {
            color: #DC2626;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN INVENTARIS &amp; TRANSAKSI STOK</h2>
        <p>Dicetak pada: {{ $printed_at ?? date('d-m-Y H:i') }} | Oleh: {{ $user->name ?? 'Administrator' }}</p>
    </div>

    <h3>1. Ringkasan Stok Produk</h3>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 110px;">SKU</th>
                <th>Nama Produk</th>
                <th>Supplier</th>
                <th class="text-right" style="width: 110px;">Harga Satuan</th>
                <th class="text-right" style="width: 70px;">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $index => $p)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $p->sku ?? '-' }}</td>
                <td>{{ $p->name ?? '-' }}</td>
                <td>{{ optional($p->supplier)->name ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format((float) ($p->unit_cost ?? 0), 0, ',', '.') }}</td>
                <td class="text-right">{{ (int) ($p->stock ?? 0) }} unit</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data produk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h3>2. Riwayat Transaksi Terbaru</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 120px;">Tanggal</th>
                <th>Produk</th>
                <th style="width: 95px;">Jenis</th>
                <th class="text-right" style="width: 70px;">Jumlah</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
            <tr>
                <td>{{ $t->transaction_date ? \Carbon\Carbon::parse($t->transaction_date)->format('d-m-Y H:i') : '-' }}</td>
                <td>{{ optional($t->product)->name ?? '-' }}</td>
                <td class="{{ $t->type === 'in' ? 'badge-in' : 'badge-out' }}">
                    {{ $t->type === 'in' ? 'MASUK (IN)' : 'KELUAR (OUT)' }}
                </td>
                <td class="text-right">{{ (int) ($t->quantity ?? 0) }} unit</td>
                <td>{{ $t->notes ?: '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada riwayat transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>