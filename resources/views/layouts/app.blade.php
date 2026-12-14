<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ringkasan') · Ruang Stok</title>
    <style>
        :root{--ink:#17241e;--muted:#718078;--line:#e7ece8;--paper:#f5f7f4;--green:#19734b;--pale:#e8f4ec;--orange:#b66b19;--red:#b83e3e;--white:#fff;--shadow:0 8px 24px rgba(23,36,30,.045)}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:14px/1.5 Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}a{color:inherit;text-decoration:none}button,input,select,textarea{font:inherit}button,a.btn{cursor:pointer}
        .shell{min-height:100vh;display:grid;grid-template-columns:244px minmax(0,1fr)}.sidebar{background:#fff;border-right:1px solid var(--line);padding:25px 16px;display:flex;flex-direction:column;gap:34px}.brand{display:flex;align-items:center;gap:11px;padding:0 10px}.brand-mark{height:37px;width:37px;border-radius:12px;background:var(--green);color:#fff;display:grid;place-items:center;font-weight:800;font-size:17px}.brand strong{display:block;font-size:15px;letter-spacing:-.3px}.brand small{display:block;color:var(--muted);font-size:11px;margin-top:1px}.nav-label{font-size:10px;color:#9aa59e;font-weight:700;letter-spacing:1.1px;text-transform:uppercase;padding:0 12px;margin:0 0 8px}.nav{display:grid;gap:5px}.nav a{display:flex;gap:12px;align-items:center;padding:10px 12px;border-radius:9px;color:#647168;font-weight:550}.nav a:hover,.nav a.active{color:var(--green);background:var(--pale)}.nav-icon{width:19px;text-align:center;font-size:16px}.side-note{margin-top:auto;padding:14px;border:1px solid var(--line);border-radius:12px;color:var(--muted);font-size:12px}.side-note b{display:block;color:var(--ink);margin-bottom:4px}.main{min-width:0}.topbar{height:72px;background:rgba(255,255,255,.86);border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 34px;position:sticky;top:0;z-index:5;backdrop-filter:blur(12px)}.topbar small{color:var(--muted)}.user-chip{display:flex;gap:10px;align-items:center;font-weight:600}.avatar{display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:#e8ede9;color:var(--green);font-weight:700}.content{max-width:1320px;margin:0 auto;padding:32px 34px 52px}.page-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;margin-bottom:24px}.eyebrow{color:var(--green);font-size:11px;letter-spacing:1.2px;text-transform:uppercase;font-weight:750;margin:0 0 7px}.page-heading h1{font-size:27px;letter-spacing:-.9px;line-height:1.2;margin:0}.page-heading p{color:var(--muted);margin:7px 0 0}.btn{border:0;border-radius:9px;padding:10px 15px;display:inline-flex;justify-content:center;align-items:center;gap:8px;font-weight:650;transition:.15s}.btn-primary{background:var(--green);color:#fff}.btn-primary:hover{background:#145d3d}.btn-secondary{background:#fff;border:1px solid var(--line);color:var(--ink)}.btn-danger{background:#fff1ef;color:var(--red)}.btn-sm{padding:7px 10px;font-size:12px}.alert{padding:12px 15px;border-radius:10px;margin:0 0 17px;border:1px solid}.alert-success{background:#eef8f0;border-color:#d7ecd9;color:#23633c}.alert-error{background:#fff3f0;border-color:#f3d8d1;color:#9d3930}.alert ul{margin:5px 0 0;padding-left:18px}.card{background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow)}.card-head{padding:18px 20px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:14px}.card-head h2{font-size:15px;margin:0}.card-head p{font-size:12px;color:var(--muted);margin:3px 0 0}.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:20px}.stat{padding:18px 19px}.stat-top{display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:12px;font-weight:600}.stat-icon{height:34px;width:34px;border-radius:10px;display:grid;place-items:center;background:var(--pale);color:var(--green);font-size:16px}.stat-value{font-size:26px;letter-spacing:-.7px;font-weight:750;margin-top:13px}.stat-foot{font-size:11px;color:var(--muted);margin-top:3px}.grid-two{display:grid;grid-template-columns:1.15fr .85fr;gap:16px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;white-space:nowrap}th{font-size:10px;color:#8b9890;text-transform:uppercase;letter-spacing:.8px;font-weight:700;text-align:left;padding:11px 18px;background:#fafbfa}td{padding:13px 18px;border-top:1px solid #f0f2f0;vertical-align:middle}tbody tr:hover{background:#fcfdfc}.primary-cell{font-weight:650}.sub-cell{display:block;color:var(--muted);font-size:11px;margin-top:2px}.badge{display:inline-flex;align-items:center;border-radius:30px;padding:4px 9px;font-size:11px;font-weight:700}.badge-green{background:#eaf6ee;color:#267045}.badge-amber{background:#fff5e7;color:#a66713}.badge-red{background:#fff0ed;color:#b33b32}.badge-gray{background:#f0f2f0;color:#69756d}.type-in{color:#217548;font-weight:700}.type-out{color:#ba5146;font-weight:700}.tools{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.search{display:flex;align-items:center;gap:8px;background:#fff;border:1px solid var(--line);padding:0 11px;border-radius:9px}.search input{border:0;outline:none;padding:9px 0;min-width:170px}.filter{padding:9px 11px;border:1px solid var(--line);background:#fff;border-radius:9px;color:var(--ink)}.empty{padding:34px;text-align:center;color:var(--muted)}.form-card{max-width:800px;padding:22px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.field{display:grid;gap:7px}.field.full{grid-column:1/-1}.field label{font-size:12px;font-weight:650}.field input,.field select,.field textarea{width:100%;border:1px solid #dfe6e0;border-radius:8px;padding:10px 11px;background:#fff;outline:none;color:var(--ink)}.field input:focus,.field select:focus,.field textarea:focus{border-color:#66a886;box-shadow:0 0 0 3px rgba(25,115,75,.1)}.field textarea{min-height:86px;resize:vertical}.field .hint{font-size:11px;color:var(--muted)}.field .error{font-size:11px;color:var(--red)}.form-actions{grid-column:1/-1;display:flex;justify-content:flex-end;gap:9px;padding-top:7px}.pagination{padding:15px 18px;border-top:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:12px}.pagination nav{display:flex;gap:5px}.pagination a,.pagination span{padding:5px 9px;border-radius:6px;background:#fff;border:1px solid var(--line)}.pagination .active span{background:var(--green);color:#fff;border-color:var(--green)}.stock-preview{background:#f6f8f6;border-radius:8px;padding:9px 11px;color:var(--muted);font-size:12px}.mobile-brand{display:none}
        @media(max-width:1000px){.stats{grid-template-columns:repeat(2,1fr)}.grid-two{grid-template-columns:1fr}.content{padding:26px 22px}.topbar{padding:0 22px}}
        @media(max-width:680px){.shell{grid-template-columns:1fr}.sidebar{padding:12px 14px;border-right:0;border-bottom:1px solid var(--line);gap:12px}.brand{padding:0 4px}.nav-label,.side-note{display:none}.nav{display:flex;overflow:auto}.nav a{padding:8px 10px;white-space:nowrap;font-size:12px}.nav-icon{display:none}.topbar{height:54px;padding:0 17px}.content{padding:23px 15px}.page-heading{flex-direction:column}.page-heading h1{font-size:24px}.stats{gap:9px}.stat{padding:13px}.stat-value{font-size:22px}.form-grid{grid-template-columns:1fr}.field.full,.form-actions{grid-column:auto}.form-card{padding:16px}.search input{min-width:110px}}
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand"><span class="brand-mark">R</span><span><strong>Ruang Stok</strong><small>Inventory workspace</small></span></a>
        <div><p class="nav-label">Menu utama</p>
        <nav class="nav">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon">▦</span>Ringkasan</a>
            <a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><span class="nav-icon">◫</span>Produk</a>
            
            <!-- BLOK KODE YANG DIUBAH: Sembunyikan Supplier dari User Biasa -->
            @if(Auth::check() && Auth::user()->role === 'admin')
            <a class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}"><span class="nav-icon">♧</span>Supplier</a>
            @endif

            <a class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}"><span class="nav-icon">⇄</span>Transaksi stok</a>
            <a class="{{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
    <span class="nav-icon"></span>Profil
</a>
        </nav>
        </div>
        <div class="side-note"><b>Catatan stok</b>Gunakan transaksi masuk dan keluar agar perubahan stok tercatat pada riwayat.</div>
    </aside>
    <main class="main">
        <header class="topbar"><small>Manajemen inventaris <span style="padding:0 5px;color:#c2cbc4">/</span> @yield('breadcrumb','Ringkasan')</small><div class="user-chip"><span class="avatar">RS</span>
        <span class="role-text">
            {{ Auth::check() && Auth::user()->role === 'admin' ? 'Administrator' : 'Pengguna' }}
        </span>
        </div></header>
        <div class="content">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert alert-error"><strong>Periksa kembali isian berikut:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>