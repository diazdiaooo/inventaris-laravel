@extends('layouts.app')
@section('title','Produk')
@section('breadcrumb','Produk')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Katalog barang</p><h1>Produk</h1><p>Kelola informasi produk dan pantau ketersediaan stok.</p></div>@if(Auth::user()->role === 'admin')
    <a class="btn btn-primary" href="{{ route('products.create') }}">+ Tambah produk</a>
@endif</div>
<section class="card"><div class="card-head"><div><h2>Daftar produk</h2><p>{{ $products->total() }} produk terdaftar</p></div><form class="tools" method="GET" action="{{ route('products.index') }}"><label class="search"><span>⌕</span><input name="q" value="{{ request('q') }}" placeholder="Cari nama atau SKU..."></label><button class="btn btn-secondary btn-sm" type="submit">Cari</button>@if(request('q'))<a class="btn btn-secondary btn-sm" href="{{ route('products.index') }}">Reset</a>@endif</form></div>
    @if($products->isEmpty())<div class="empty">Belum ada produk. <a style="color:var(--green);font-weight:700" href="{{ route('products.create') }}">Tambahkan produk pertama →</a></div>@else
    <div class="table-wrap"><table><thead>
    <tr>
        <th>PRODUK / SKU</th>
        <th>SUPPLIER</th>
        <th>STOK</th>
        <th>HARGA MODAL</th>
        <th>STATUS</th>
        <!-- Sembunyikan header AKSI dari user biasa -->
        @if(Auth::user()->role === 'admin')
            <th>AKSI</th>
        @endif
    </tr>
<tbody>
    @foreach($products as $product)
    <tr>
        <td>
            <span class="primary-cell">{{ $product->name }}</span>
            <span class="sub-cell">{{ $product->sku }}</span>
        </td>
        <td>{{ $product->supplier?->name ?? '—' }}</td>
        <td>{{ number_format($product->stock) }} unit</td>
        <td>Rp {{ number_format($product->unit_cost, 0, ',', '.') }}</td>
        <td>
            @if($product->stock <= $product->minimum_stock)
                <span class="badge badge-amber">Perlu restock</span>
            @else
                <span class="badge badge-green">Tersedia</span>
            @endif
        </td>
        
        <!-- Sembunyikan tombol Edit & Hapus dari User Biasa -->
        @if(Auth::check() && Auth::user()->role === 'admin')
        <td>
            <div class="tools">
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</button>
                </form>
            </div>
        </td>
        @endif
    </tr>
    @endforeach
</tbody>
    </tbody></table></div><div class="pagination"><span>Menampilkan {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} dari {{ $products->total() }}</span>{{ $products->links() }}</div>@endif
</section>
@endsection
