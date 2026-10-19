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
    <a class="btn btn-primary" href="{{ route('transactions.create') }}">＋ Beli</a>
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
            <th>Jumlah Transaksi</th>
            <th>Sisa Stok Gudang</th>
            
            <!-- Kolom rahasia cuma buat admin -->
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
                <span class="primary-cell">{{ $transaction->product->name }}</span>
                <span class="sub-cell">{{ $transaction->product->sku }}</span>
            </td>
            <td class="{{ $transaction->type==='in' ? 'type-in' : 'type-out' }}">
                {{ $transaction->type==='in' ? '+' : '−' }}{{ number_format($transaction->quantity) }} unit
            </td>
            
            <!-- INI MENAMPILKAN SISA STOK SAAT INI -->
            <td><strong>{{ number_format($transaction->product->stock) }} unit</strong></td>
            
            <!-- Data rahasia cuma buat admin -->
            @if(Auth::user()->role === 'admin')
                <td>Rp {{ number_format($transaction->unit_price, 0, ',', '.') }}</td>
                <td>{{ $transaction->supplier?->name ?? '—' }}</td>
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