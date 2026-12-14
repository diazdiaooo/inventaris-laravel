@extends('layouts.app')
@section('title', $product->exists ? 'Edit produk' : 'Tambah produk')
@section('breadcrumb', 'Produk / '.($product->exists ? 'Edit' : 'Tambah'))

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Katalog barang</p>
        <h1>{{ $product->exists ? 'Edit produk' : 'Tambah produk' }}</h1>
        <p>Isi informasi dasar produk. Perubahan jumlah stok dicatat dari menu transaksi.</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('products.index') }}">← Kembali</a>
</div>

<form class="card form-card" method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
    @csrf 
    @if($product->exists) 
        @method('PUT') 
    @endif
    
    <div class="form-grid">
        <div class="field">
            <label for="name">Nama produk *</label>
            <input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="255" placeholder="Contoh: Kertas A4 80gsm">
            <span class="error">@error('name'){{ $message }}@enderror</span>
        </div>
        
        <div class="field">
            <label for="sku">SKU / kode produk *</label>
            <input id="sku" name="sku" value="{{ old('sku', $product->sku) }}" required maxlength="60" placeholder="Contoh: ATK-001">
            <span class="error">@error('sku'){{ $message }}@enderror</span>
        </div>
        
        <div class="field">
            <label for="supplier_id">Supplier</label>
            <select id="supplier_id" name="supplier_id">
                <option value="">Belum ditentukan</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id) == $supplier->id)>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
            <span class="error">@error('supplier_id'){{ $message }}@enderror</span>
        </div>
        
        <div class="field">
            <label for="unit_cost">Harga modal per unit (Rp) *</label>
            <input id="unit_cost" type="number" name="unit_cost" value="{{ old('unit_cost', $product->unit_cost ?? 0) }}" required min="0" step="0.01">
            <span class="error">@error('unit_cost'){{ $message }}@enderror</span>
        </div>
        
        <div class="field">
            <label for="minimum_stock">Batas minimum stok *</label>
            <input id="minimum_stock" type="number" name="minimum_stock" value="{{ old('minimum_stock', $product->minimum_stock ?? 5) }}" required min="0" step="1">
            <span class="hint">Dashboard memberi peringatan saat stok sama dengan atau di bawah batas ini.</span>
            <span class="error">@error('minimum_stock'){{ $message }}@enderror</span>
        </div>
        
        <div class="field full">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" maxlength="5000" placeholder="Catatan atau spesifikasi produk">{{ old('description', $product->description) }}</textarea>
            <span class="error">@error('description'){{ $message }}@enderror</span>
        </div>
        
        <div class="field full">
            <div class="stock-preview">
                Stok saat ini: <strong>{{ number_format($product->stock ?? 0) }} unit</strong>. Gunakan transaksi <b>stok masuk</b> untuk menambah saldo—riwayat stok tidak diedit langsung.
            </div>
        </div>
        
        <div class="form-actions">
            <a class="btn btn-secondary" href="{{ route('products.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">{{ $product->exists ? 'Simpan perubahan' : 'Simpan produk' }}</button>
        </div>
    </div>
</form>

{{-- Form terpisah (tidak boleh di dalam form di atas): tambah stok, khusus admin --}}
@if($product->exists && Auth::user()->role === 'admin')
<form class="card form-card" method="POST" action="{{ route('transactions.store') }}" style="margin-top:16px">
    @csrf
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    <input type="hidden" name="type" value="in">
    <input type="hidden" name="transaction_date" value="{{ now()->format('Y-m-d H:i:s') }}">
    <input type="hidden" name="notes" value="Penambahan stok dari halaman edit produk">

    <div class="field full">
        <label for="add_quantity">Tambah stok (unit)</label>
        <div class="tools">
            <input id="add_quantity" type="number" name="quantity" min="1" value="1" required style="max-width:140px">
            <button class="btn btn-primary" type="submit">+ Tambah stok</button>
        </div>
        <span class="hint">Dicatat sebagai transaksi stok masuk. Saldo stok bertambah otomatis lewat trigger.</span>
    </div>
</form>
@endif
@endsection