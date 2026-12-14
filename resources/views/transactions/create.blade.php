@extends('layouts.app')
@php
    // ?type=out  -> catat stok keluar. Selain itu -> stok masuk (khusus admin).
    $isOut = request('type') === 'out' || Auth::user()->role !== 'admin';
@endphp
@section('title', $isOut ? 'Catat Stok Keluar' : 'Catat Stok Masuk')
@section('breadcrumb', 'Transaksi / '.($isOut ? 'Stok keluar' : 'Stok masuk'))

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Pergerakan Persediaan</p>
        <h1>{{ $isOut ? 'Catat Stok Keluar' : 'Catat Stok Masuk' }}</h1>
        <p>{{ $isOut ? 'Formulir untuk mencatat ban yang keluar (terjual).' : 'Formulir untuk mencatat ban yang masuk (pembelian).' }}</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('transactions.index') }}">← Kembali</a>
</div>

<form class="card form-card" method="POST" action="{{ route('transactions.store') }}">
    @csrf

    <!-- Jenis transaksi ditentukan otomatis dari halaman yang dibuka -->
    <input type="hidden" name="type" value="{{ $isOut ? 'out' : 'in' }}">
    <!-- Otomatis merekam waktu saat ini -->
    <input type="hidden" name="transaction_date" value="{{ now()->format('Y-m-d H:i:s') }}">

    <div class="form-grid">

        <div class="field full">
            <label for="product_id">{{ $isOut ? 'Jenis ban yang keluar *' : 'Jenis ban yang dibeli *' }}</label>
            <select id="product_id" name="product_id" required>
                <option value="">-- Pilih ban --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id') == $product->id) @disabled($isOut && $product->stock < 1)>
                        {{ $product->sku }} — {{ $product->name }} (Stok: {{ number_format($product->stock) }})
                    </option>
                @endforeach
            </select>
            <span class="error">@error('product_id'){{ $message }}@enderror</span>
        </div>

        <div class="field full">
            <label for="quantity">{{ $isOut ? 'Unit yang keluar *' : 'Unit yang dibeli *' }}</label>
            <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" required min="1" step="1">
            <span class="error">@error('quantity'){{ $message }}@enderror</span>
        </div>

        <div class="field full">
            <label for="notes">Catatan</label>
            <textarea id="notes" name="notes" rows="3"
                placeholder="{{ $isOut ? 'Contoh: Dijual ke pelanggan' : 'Contoh: Pembelian dari distributor utama' }}">{{ old('notes') }}</textarea>
            <span class="error">@error('notes'){{ $message }}@enderror</span>
        </div>

        <div class="form-actions">
            <a class="btn btn-secondary" href="{{ route('transactions.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">{{ $isOut ? 'Simpan Stok Keluar' : 'Simpan Stok Masuk' }}</button>
        </div>

    </div>
</form>
@endsection