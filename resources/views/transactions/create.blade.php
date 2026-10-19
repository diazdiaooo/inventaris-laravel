@extends('layouts.app')
@section('title', 'Catat Pembelian Ban')
@section('breadcrumb', 'Transaksi / Pembelian')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Pergerakan Persediaan</p>
        <h1>Catat Pembelian Ban</h1>
        <p>Formulir khusus untuk mencatat stok ban masuk.</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('transactions.index') }}">← Kembali</a>
</div>

<form class="card form-card" method="POST" action="{{ route('transactions.store') }}">
    @csrf
    
    <!-- === HIDDEN INPUTS === -->
    <!-- Sistem butuh data ini, tapi kita sembunyikan biar user nggak pusing -->
    <!-- 'in' berarti otomatis dibaca sistem sebagai stok masuk/pembelian -->
    <input type="hidden" name="type" value="out"> 
    <!-- Otomatis merekam waktu saat ini -->
    <input type="hidden" name="transaction_date" value="{{ now()->format('Y-m-d H:i:s') }}">

    <div class="form-grid">
        
        <!-- 1. JENIS BAN YANG DIBELI -->
        <div class="field full">
            <label for="product_id">Jenis ban yang dibeli *</label>
            <select id="product_id" name="product_id" required>
                <option value="">-- Pilih ban yang dibeli --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                        {{ $product->sku }} — {{ $product->name }} (Stok: {{ number_format($product->stock) }})
                    </option>
                @endforeach
            </select>
            <span class="error">@error('product_id'){{ $message }}@enderror</span>
        </div>
        
        <!-- 2. UNIT YANG DIBELI -->
        <div class="field full">
            <label for="quantity">Unit yang dibeli *</label>
            <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" required min="1" step="1">
            <span class="error">@error('quantity'){{ $message }}@enderror</span>
        </div>
        
        <!-- 3. CATATAN -->
        <div class="field full">
            <label for="notes">Catatan</label>
            <textarea id="notes" name="notes" placeholder="Contoh: Pembelian dari distributor utama" rows="3">{{ old('notes') }}</textarea>
            <span class="error">@error('notes'){{ $message }}@enderror</span>
        </div>
        
        <div class="form-actions">
            <a class="btn btn-secondary" href="{{ route('transactions.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan Pembelian</button>
        </div>
        
    </div>
</form>
@endsection