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
        <a class="btn btn-primary" href="{{ route('transactions.create') }}">＋ Catat transaksi</a>
        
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
            <a class="btn btn-primary" href="{{ route('transactions.create') }}">Beli Produk</a>
        </div>
    </div>

@endif
@endsection