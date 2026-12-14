@extends('layouts.app')
@section('title','Ringkasan')
@section('breadcrumb','Ringkasan')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">
            Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong> 
            <span style="font-size: 0.8em; background: #e2e8f0; padding: 2px 6px; border-radius: 4px; margin-left: 4px; color: #333;">
                {{ strtoupper(Auth::user()->role) }}
            </span>
        </p>
        <h1>Ringkasan inventaris</h1>
        <p>Pantau stok produk dan aktivitas terbaru dari satu tempat.</p>
    </div>
    
    <div style="display: flex; gap: 12px; align-items: center;">
        @if(Auth::user()->role === 'admin')
            <a class="btn btn-primary" href="{{ route('transactions.create', ['type' => 'in']) }}">＋ Tambah Stok Masuk</a>
        @else
            <a class="btn btn-primary" href="{{ route('transactions.create', ['type' => 'out']) }}">− Catat Stok Keluar</a>
        @endif
        
        <!-- Form Logout -->
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn" style="background-color: #ef4444; color: white; border: none; cursor: pointer;">
                Logout
            </button>
        </form>
    </div>
</div>

<!-- PEMBAGIAN HAK AKSES -->
@if(Auth::user()->role === 'admin')

    {{-- TAMPILAN KHUSUS ADMIN --}}
    <div class="stats">
        <div class="card stat"><div class="stat-top">Total produk <span class="stat-icon">◫</span></div><div class="stat-value">{{ number_format($productCount) }}</div><div class="stat-foot">SKU terdaftar</div></div>
        <div class="card stat"><div class="stat-top">Unit tersedia <span class="stat-icon">▤</span></div><div class="stat-value">{{ number_format($stockUnits) }}</div><div class="stat-foot">Jumlah stok seluruh produk</div></div>
        <div class="card stat"><div class="stat-top">Supplier <span class="stat-icon">♧</span></div><div class="stat-value">{{ number_format($supplierCount) }}</div><div class="stat-foot">Mitra pemasok terdaftar</div></div>
        <div class="card stat"><div class="stat-top">Stok menipis <span class="stat-icon" style="background:#fff3e3;color:#ad6a15">!</span></div><div class="stat-value">{{ number_format($lowStockCount) }}</div><div class="stat-foot">Produk pada/bawah batas minimum</div></div>
    </div>

    {{-- GRAFIK 1: PERGERAKAN STOK 30 HARI TERAKHIR (semua produk / per produk) --}}
    <section class="card" style="margin-bottom:16px">
        <div class="card-head">
            <div>
                <h2>Pergerakan stok 30 hari terakhir</h2>
                <p id="chartSummary"></p>
            </div>
            <div class="tools">
                <select id="produkSelect" class="filter">
                    <option value="all">Semua produk</option>
                    @foreach($chartProducts as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
                <button type="button" id="downloadMove" class="btn btn-secondary btn-sm">⬇ Unduh PNG</button>
            </div>
        </div>
        <div style="padding:16px 20px;height:340px">
            <canvas id="stokChart"></canvas>
        </div>
    </section>

    {{-- GRAFIK 2: STOK SAAT INI PER PRODUK --}}
    <section class="card" style="margin-bottom:16px">
        <div class="card-head">
            <div>
                <h2>Stok saat ini per produk</h2>
                <p>Bandingkan stok dengan batas minimum tiap produk.</p>
            </div>
            <button type="button" id="downloadStock" class="btn btn-secondary btn-sm">⬇ Unduh PNG</button>
        </div>
        <div style="padding:16px 20px;height:{{ max(280, count($stockNames) * 40) }}px">
            <canvas id="stokNowChart"></canvas>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const labels = @json($chartLabels);
        const series = @json($chartSeries);
        const sum = a => a.reduce((x, y) => x + y, 0);

        // Latar putih supaya gambar PNG hasil unduhan tidak transparan
        const whiteBg = {
            id: 'whiteBg',
            beforeDraw(chart) {
                const ctx = chart.ctx;
                ctx.save();
                ctx.globalCompositeOperation = 'destination-over';
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, chart.width, chart.height);
                ctx.restore();
            }
        };

        function downloadChart(chart, fileName) {
            const a = document.createElement('a');
            a.href = chart.toBase64Image('image/png', 1);
            a.download = fileName + '.png';
            a.click();
        }

        // ----- Grafik 1
        const moveChart = new Chart(document.getElementById('stokChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Stok masuk', data: series.all.in, backgroundColor: '#19734b' },
                    { label: 'Stok keluar', data: series.all.out, backgroundColor: '#ba5146' }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { title: { display: true, text: 'Pergerakan stok 30 hari terakhir: Semua produk' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            },
            plugins: [whiteBg]
        });

        function updateSummary(key) {
            document.getElementById('chartSummary').textContent =
                'Total masuk ' + sum(series[key].in) + ' unit, keluar ' + sum(series[key].out) + ' unit.';
        }
        updateSummary('all');

        const select = document.getElementById('produkSelect');
        select.addEventListener('change', function () {
            const key = select.value;
            const name = select.options[select.selectedIndex].text;
            moveChart.data.datasets[0].data = series[key].in;
            moveChart.data.datasets[1].data = series[key].out;
            moveChart.options.plugins.title.text = 'Pergerakan stok 30 hari terakhir: ' + name;
            moveChart.update();
            updateSummary(key);
        });

        document.getElementById('downloadMove').addEventListener('click', function () {
            const name = select.options[select.selectedIndex].text.toLowerCase().replace(/[^a-z0-9]+/g, '-');
            downloadChart(moveChart, 'pergerakan-stok-' + name);
        });

        // ----- Grafik 2
        const stockChart = new Chart(document.getElementById('stokNowChart'), {
            type: 'bar',
            data: {
                labels: @json($stockNames),
                datasets: [
                    { label: 'Stok saat ini', data: @json($stockNow), backgroundColor: '#19734b' },
                    { label: 'Batas minimum', data: @json($stockMin), backgroundColor: '#e0a33a' }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { title: { display: true, text: 'Stok saat ini per produk' } },
                scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
            },
            plugins: [whiteBg]
        });

        document.getElementById('downloadStock').addEventListener('click', function () {
            downloadChart(stockChart, 'stok-saat-ini-per-produk');
        });
    </script>

    <div class="grid-two">
        <section class="card"><div class="card-head"><div><h2>Perlu restock</h2><p>Produk yang stoknya menyentuh batas minimum.</p></div><a class="btn btn-secondary btn-sm" href="{{ route('products.index') }}">Semua produk →</a></div>
            @if($lowStockProducts->isEmpty())<div class="empty">Semua stok berada di atas batas minimum.</div>@else
            <div class="table-wrap"><table><thead><tr><th>Produk</th><th>Supplier</th><th>Stok</th></tr></thead><tbody>@foreach($lowStockProducts as $product)<tr><td><span class="primary-cell">{{ $product->name }}</span><span class="sub-cell">{{ $product->sku }}</span></td><td>{{ $product->supplier?->name ?? '—' }}</td><td><span class="badge badge-amber">{{ number_format($product->stock) }} / min {{ number_format($product->minimum_stock) }}</span></td></tr>@endforeach</tbody></table></div>@endif
        </section>
        
        <section class="card"><div class="card-head"><div><h2>Transaksi terbaru</h2><p>Aktivitas stok terbaru.</p></div><a class="btn btn-secondary btn-sm" href="{{ route('transactions.index') }}">Riwayat →</a></div>
            @if($recentTransactions->isEmpty())<div class="empty">Belum ada transaksi.</div>@else
            <div class="table-wrap"><table><thead><tr><th>Produk</th><th>Jenis</th><th>Qty</th></tr></thead><tbody>@foreach($recentTransactions as $transaction)<tr><td><span class="primary-cell">{{ $transaction->product->name }}</span><span class="sub-cell">{{ $transaction->transaction_date->format('d M Y') }}</span></td><td><span class="{{ $transaction->type === 'in' ? 'type-in' : 'type-out' }}">{{ $transaction->type === 'in' ? 'Masuk' : 'Keluar' }}</span></td><td>{{ $transaction->type === 'in' ? '+' : '−' }}{{ number_format($transaction->quantity) }}</td></tr>@endforeach</tbody></table></div>@endif
        </section>
    </div>

@else

    {{-- TAMPILAN KHUSUS USER BIASA --}}
    <div class="card" style="margin-top: 20px; padding: 40px 20px; text-align: center; border-top: 4px solid #3b82f6;">
        <h2 style="color: #1e3a8a; margin-bottom: 8px;">Akses Ruang Kerja</h2>
        <p style="color: #64748b; margin-bottom: 24px;">Anda masuk sebagai Pengguna Biasa. Statistik dan data rahasia disembunyikan.</p>
        
        <div style="display: flex; justify-content: center; gap: 16px;">
            <a class="btn btn-secondary" href="{{ route('products.index') }}">Lihat Semua Produk</a>
            <a class="btn btn-primary" href="{{ route('transactions.create', ['type' => 'out']) }}">Catat Stok Keluar</a>
        </div>
    </div>

@endif
@endsection