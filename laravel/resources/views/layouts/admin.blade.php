<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Yönetim Paneli') - E-Ticaret</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6fa; font-family:Arial,sans-serif; }
        .sidebar { width:250px; min-height:100vh; background:#172033; position:fixed; top:0; left:0; padding:25px 15px; }
        .brand { color:white; font-size:21px; font-weight:bold; padding:10px 12px 25px; }
        .sidebar a { display:block; color:#cbd5e1; text-decoration:none; padding:12px 14px; border-radius:8px; margin-bottom:6px; }
        .sidebar a:hover { background:#29364f; color:white; }
        .main { margin-left:250px; padding:30px; }
        .topbar { background:white; padding:16px 22px; border-radius:12px; margin-bottom:25px; display:flex; justify-content:space-between; align-items:center; }
        .panel { background:white; border-radius:12px; padding:22px; box-shadow:0 2px 12px #1720330a; }
        .stat { border:0; border-radius:12px; padding:22px; background:white; box-shadow:0 2px 12px #1720330a; }
        .stat h2 { font-weight:bold; margin:8px 0 0; }
        .table th { color:#64748b; font-size:13px; }
        @media(max-width:800px) { .sidebar { position:relative; width:100%; min-height:auto; } .main { margin-left:0; padding:15px; } }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">E-Ticaret Yönetim</div>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.urunler.index') }}">Ürünler</a>
        <a href="{{ route('admin.kategoriler.index') }}">Kategoriler</a>
        <a href="{{ route('admin.siparisler.index') }}">Siparişler</a>
        <hr class="border-secondary">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light w-100" type="submit">Çıkış Yap</button>
        </form>
    </aside>

    <main class="main">
        <div class="topbar">
            <strong>@yield('heading', 'Yönetim Paneli')</strong>
            <span class="text-secondary">{{ session('kullanici_adi', 'Yönetici') }}</span>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>