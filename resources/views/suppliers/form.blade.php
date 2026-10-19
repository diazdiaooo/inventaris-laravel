@extends('layouts.app')
@section('title',$supplier->exists ? 'Edit supplier' : 'Tambah supplier')
@section('breadcrumb','Supplier / '.($supplier->exists ? 'Edit' : 'Tambah'))
@section('content')
<div class="page-heading"><div><p class="eyebrow">Mitra pemasok</p><h1>{{ $supplier->exists ? 'Edit supplier' : 'Tambah supplier' }}</h1><p>Perbarui informasi dasar dan detail kontak supplier.</p></div><a class="btn btn-secondary" href="{{ route('suppliers.index') }}">← Kembali</a></div>
<form class="card form-card" method="POST" action="{{ $supplier->exists ? route('suppliers.update',$supplier) : route('suppliers.store') }}">@csrf @if($supplier->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="field"><label for="name">Nama supplier / perusahaan *</label><input id="name" name="name" value="{{ old('name',$supplier->name) }}" required maxlength="255" placeholder="Contoh: Nusantara Supply"><span class="error">@error('name'){{ $message }}@enderror</span></div>
        <div class="field"><label for="contact_person">Nama kontak</label><input id="contact_person" name="contact_person" value="{{ old('contact_person',$supplier->contact_person) }}" maxlength="255" placeholder="Nama PIC"><span class="error">@error('contact_person'){{ $message }}@enderror</span></div>
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email',$supplier->email) }}" maxlength="255" placeholder="kontak@perusahaan.co.id"><span class="error">@error('email'){{ $message }}@enderror</span></div>
        <div class="field"><label for="phone">Nomor telepon</label><input id="phone" name="phone" value="{{ old('phone',$supplier->phone) }}" maxlength="30" placeholder="08xx atau nomor kantor"><span class="error">@error('phone'){{ $message }}@enderror</span></div>
        <div class="field full"><label for="address">Alamat</label><textarea id="address" name="address" maxlength="2000" placeholder="Alamat supplier">{{ old('address',$supplier->address) }}</textarea><span class="error">@error('address'){{ $message }}@enderror</span></div>
        <div class="form-actions"><a class="btn btn-secondary" href="{{ route('suppliers.index') }}">Batal</a><button class="btn btn-primary" type="submit">{{ $supplier->exists ? 'Simpan perubahan' : 'Simpan supplier' }}</button></div>
    </div>
</form>
@endsection
