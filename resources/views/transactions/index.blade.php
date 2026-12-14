@extends('layouts.app')
@section('title','Transaksi stok')
@section('breadcrumb','Transaksi stok')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Pergerakan persediaan</p>
        <h1>Transaksi stok</h1>
        <p>Riwayat stok masuk dan keluar tercatat sebagai ledger.</p>
    </div>
    <div class="tools">
        @if(Auth::user()->role === 'admin')
            <a class="btn btn-primary" href="{{ route('transactions.create', ['type' => 'in']) }}">＋ Catat stok masuk</a>
        @endif
        <a class="btn btn-secondary" href="{{ route('transactions.create', ['type' => 'out']) }}">− Catat stok keluar</a>
    </div>
</div>
<section class="card">
    <div class="card-head">
        <div>
            <h2>Riwayat transaksi</h2>
            <p>{{ $transactions->total() }} transaksi tercatat</p>
        </div>
        <form class="tools" method="GET" action="{{ route('transactions.index') }}">
            <label class="search">
                <span>⌕</span>
                <input name="q" value="{{ request('q') }}" placeholder="Cari produk atau referensi...">
            </label>
            <select class="filter" name="type">
                <option value="">Semua jenis</option>
                <option value="in" @selected(request('type')==='in')>Pembelian</option>
                <option value="out" @selected(request('type')==='out')>Penjualan</option>
            </select>
            <button class="btn btn-secondary btn-sm" type="submit">Filter</button>
            @if(request()->hasAny(['q','type']))
                <a class="btn btn-secondary btn-sm" href="{{ route('transactions.index') }}">Reset</a>
            @endif
        </form>
    </div>
    <div class="tools" style="padding:0 1.25rem 12px; justify-content:space-between">
        <div class="tools">
            <a class="btn btn-sm {{ !request('type') ? 'btn-primary' : 'btn-secondary' }}"
               href="{{ route('transactions.index', request()->except(['type', 'page'])) }}">Semua</a>
            <a class="btn btn-sm {{ request('type') === 'in' ? 'btn-primary' : 'btn-secondary' }}"
               href="{{ route('transactions.index', array_merge(request()->except('page'), ['type' => 'in'])) }}">Stok masuk</a>
            <a class="btn btn-sm {{ request('type') === 'out' ? 'btn-primary' : 'btn-secondary' }}"
               href="{{ route('transactions.index', array_merge(request()->except('page'), ['type' => 'out'])) }}">Stok keluar</a>
        </div>

        {{-- Laporan bulanan --}}
        <form class="tools" method="GET" action="{{ route('transactions.report') }}">
            <input type="month" name="bulan" class="filter" value="{{ now()->format('Y-m') }}" required>
            <button class="btn btn-primary btn-sm" type="submit">⬇ Unduh PDF</button>
            <button class="btn btn-secondary btn-sm" type="submit" name="mode" value="print" formtarget="_blank">Cetak</button>
        </form>
    </div>
    @if($transactions->isEmpty())
        <div class="empty">Belum ada transaksi stok.</div>
    @else
        <div class="table-wrap">
           <table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Produk</th>
            <th style="text-align:right">Stok Awal</th>
            <th style="text-align:right">Pemasukan</th>
            <th style="text-align:right">Pengeluaran</th>
            <th style="text-align:right">Stok Akhir</th>

            <!-- Kolom khusus admin -->
            @if(Auth::user()->role === 'admin')
                <th>Harga/unit</th>
                <th>Supplier</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $transaction)
        <tr>
            <td>{{ $transaction->transaction_date->format('d M Y, H:i') }}</td>
            <td>
                <span class="badge {{ $transaction->type==='in' ? 'badge-green' : 'badge-red' }}">
                    {{ $transaction->type==='in' ? 'Dibeli' : 'Terjual' }}
                </span>
            </td>
            <td>
                <span class="primary-cell">{{ $transaction->product_name }}</span>
                <span class="sub-cell">{{ $transaction->sku }}</span>
            </td>

            {{-- Stok produk pada saat transaksi terjadi (bukan stok gudang sekarang) --}}
            <td style="text-align:right">{{ number_format($transaction->stok_awal) }}</td>
            <td style="text-align:right" class="type-in">
                {{ $transaction->type==='in' ? '+'.number_format($transaction->quantity) : '–' }}
            </td>
            <td style="text-align:right" class="type-out">
                {{ $transaction->type==='out' ? '−'.number_format($transaction->quantity) : '–' }}
            </td>
            <td style="text-align:right"><strong>{{ number_format($transaction->stok_akhir) }}</strong></td>

            @if(Auth::user()->role === 'admin')
                <td>Rp {{ number_format($transaction->unit_price, 0, ',', '.') }}</td>
                <td>{{ $transaction->supplier_name ?? '—' }}</td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>
        </div>
        <div class="pagination">
            <span>Menampilkan {{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }}</span>
            {{ $transactions->links() }}
        </div>
    @endif
</section>
@endsection