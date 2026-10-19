@extends('layouts.app')
@section('title','Supplier')
@section('breadcrumb','Supplier')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Mitra pemasok</p><h1>Supplier</h1><p>Simpan kontak pemasok dan hubungkan supplier ke produk.</p></div><a class="btn btn-primary" href="{{ route('suppliers.create') }}">＋ Tambah supplier</a></div>
<section class="card"><div class="card-head"><div><h2>Daftar supplier</h2><p>{{ $suppliers->total() }} supplier terdaftar</p></div><form class="tools" method="GET" action="{{ route('suppliers.index') }}"><label class="search"><span>⌕</span><input name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."></label><button class="btn btn-secondary btn-sm" type="submit">Cari</button>@if(request('q'))<a class="btn btn-secondary btn-sm" href="{{ route('suppliers.index') }}">Reset</a>@endif</form></div>
    @if($suppliers->isEmpty())<div class="empty">Belum ada supplier. <a style="color:var(--green);font-weight:700" href="{{ route('suppliers.create') }}">Tambahkan supplier pertama →</a></div>@else
    <div class="table-wrap"><table><thead><tr><th>Supplier</th><th>Kontak</th><th>Telepon</th><th>Produk</th><th>Aksi</th></tr></thead><tbody>
    @foreach($suppliers as $supplier)<tr><td><span class="primary-cell">{{ $supplier->name }}</span><span class="sub-cell">{{ $supplier->email ?? 'Email belum diisi' }}</span></td><td>{{ $supplier->contact_person ?? '—' }}</td><td>{{ $supplier->phone ?? '—' }}</td><td><span class="badge badge-gray">{{ $supplier->products_count }} produk</span></td><td><div class="tools"><a class="btn btn-secondary btn-sm" href="{{ route('suppliers.edit',$supplier) }}">Edit</a><form method="POST" action="{{ route('suppliers.destroy',$supplier) }}" onsubmit="return confirm('Hapus supplier ini? Produk dan riwayat transaksi tetap disimpan.')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" type="submit">Hapus</button></form></div></td></tr>@endforeach
    </tbody></table></div><div class="pagination"><span>Menampilkan {{ $suppliers->firstItem() ?? 0 }}–{{ $suppliers->lastItem() ?? 0 }} dari {{ $suppliers->total() }}</span>{{ $suppliers->links() }}</div>@endif
</section>
@endsection
