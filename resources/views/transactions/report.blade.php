<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Stok {{ $month->copy()->locale('id')->translatedFormat('F Y') }}</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9.5px; color: #1b2a2f; }
        h1 { font-size: 16px; margin: 0 0 3px; color: #0f3d3e; }
        h2 { font-size: 11px; margin: 16px 0 6px; color: #0f3d3e; }
        .muted { color: #6b7f85; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th { background: #0f3d3e; color: #fff; text-align: left; padding: 5px 6px; font-size: 8.5px; }
        td { padding: 5px 6px; border-bottom: 1px solid #dfe6e0; vertical-align: top; }
        .num { text-align: right; }
        .in { color: #217548; font-weight: bold; }
        .out { color: #ba5146; font-weight: bold; }
        .sku { color: #6b7f85; font-size: 8px; }
        .box td { border: 1px solid #dfe6e0; padding: 7px 9px; width: 25%; }
        .box .label { color: #6b7f85; font-size: 8px; }
        .box .value { font-size: 14px; font-weight: bold; }
        .toolbar { margin-bottom: 14px; }
        .toolbar button { padding: 7px 14px; font-size: 12px; cursor: pointer; }
        @media print { .toolbar { display: none; } }
    </style>
</head>
<body>
    @if($print)
        <div class="toolbar"><button onclick="window.print()">Cetak / Simpan sebagai PDF</button></div>
    @endif

    <h1>Laporan Transaksi Stok</h1>
    <div class="muted">
        Periode: {{ $month->copy()->locale('id')->translatedFormat('F Y') }}
        &nbsp;|&nbsp; Dicetak oleh: {{ $printedBy }}
        &nbsp;|&nbsp; Tanggal cetak: {{ now()->format('d/m/Y H:i') }}
    </div>

    <h2>Ringkasan</h2>
    <table class="box">
        <tr>
            <td><div class="label">Jumlah transaksi</div><div class="value">{{ number_format($rows->count()) }}</div></td>
            <td><div class="label">Total pemasukan (unit)</div><div class="value in">{{ number_format($totalIn) }}</div></td>
            <td><div class="label">Total pengeluaran (unit)</div><div class="value out">{{ number_format($totalOut) }}</div></td>
            <td><div class="label">Selisih (unit)</div><div class="value">{{ number_format($totalIn - $totalOut) }}</div></td>
        </tr>
    </table>

    @if($rows->isEmpty())
        <p class="muted" style="margin-top:18px">Tidak ada transaksi pada periode ini.</p>
    @else
        <h2>Ringkasan per produk</h2>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="num">Pemasukan</th>
                    <th class="num">Pengeluaran</th>
                    <th class="num">Selisih</th>
                </tr>
            </thead>
            <tbody>
                @foreach($perProduct as $name => $p)
                <tr>
                    <td>{{ $name }}</td>
                    <td class="num in">{{ number_format($p['in']) }}</td>
                    <td class="num out">{{ number_format($p['out']) }}</td>
                    <td class="num">{{ number_format($p['in'] - $p['out']) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h2>Rincian transaksi</h2>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Produk</th>
                    <th class="num">Stok Awal</th>
                    <th class="num">Pemasukan</th>
                    <th class="num">Pengeluaran</th>
                    <th class="num">Stok Akhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $r)
                <tr>
                    <td>{{ $r->transaction_date->format('d/m/Y H:i') }}</td>
                    <td>{{ $r->type === 'in' ? 'Masuk' : 'Keluar' }}</td>
                    <td>{{ $r->product_name }}<br><span class="sku">{{ $r->sku }}</span></td>
                    <td class="num">{{ number_format($r->stok_awal) }}</td>
                    <td class="num in">{{ $r->type === 'in' ? number_format($r->quantity) : '-' }}</td>
                    <td class="num out">{{ $r->type === 'out' ? number_format($r->quantity) : '-' }}</td>
                    <td class="num"><strong>{{ number_format($r->stok_akhir) }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>