<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Müşteri Mağazası | E-Ticaret</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f6fa;
            color: #17243a;
            font-family: Arial, sans-serif;
        }

        header {
            background: #17243a;
            color: white;
            padding: 18px 7%;
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #93c5fd;
        }

        .welcome {
            background: linear-gradient(120deg, #2563eb, #7c3aed);
            color: white;
            padding: 35px;
            border-radius: 18px;
            margin-bottom: 35px;
        }

        .welcome h1 {
            font-weight: bold;
        }

        .product-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            transition: .25s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
        }

        .product-icon {
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 55px;
            background: #f1f5f9;
            border-radius: 12px;
            margin-bottom: 18px;
        }

        .product-price {
            color: #2563eb;
            font-size: 22px;
            font-weight: bold;
        }

        .category-label {
            color: #64748b;
            font-size: 13px;
        }

        .filter-box {
            background: white;
            padding: 22px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid #e5e7eb;
        }

        .btn {
            border-radius: 9px;
        }

        .logout-btn {
            background: #ef4444;
            border: none;
            color: white;
            padding: 9px 15px;
            border-radius: 8px;
        }

        .empty-box {
            background: white;
            border-radius: 15px;
            padding: 50px;
            text-align: center;
        }
    </style>
</head>

<body>

<header>
    <div class="navbar-content">

        <div class="brand">
            E-TİCARET
        </div>

        <div class="nav-links">
            <a href="{{ route('home') }}">Mağaza</a>
            <a href="{{ route('cart.index') }}">Sepetim</a>
            <a href="{{ route('addresses.index') }}">Adreslerim</a>
            <a href="{{ route('orders.index') }}">Siparişlerim</a>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="logout-btn">
                    Çıkış Yap
                </button>
            </form>
        </div>

    </div>
</header>

<main class="container py-4">

    <section class="welcome">
        <h1>Hoş geldin, {{ session('kullanici_adi') }}!</h1>

        <p class="mb-0">
            Alışveriş dünyasına hoş geldin.
            İhtiyacın olan ürünleri keşfetmeye başlayabilirsin.
        </p>
    </section>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="filter-box">

        <h4 class="fw-bold mb-3">Ürün Ara</h4>

        <form method="GET" action="{{ route('home') }}">
            <div class="row g-3">

                <div class="col-md-6">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Ürün adı ara..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="">Tüm Kategoriler</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->kategori_id }}"
                                {{ request('kategori') == $category->kategori_id ? 'selected' : '' }}
                            >
                                {{ $category->kategori_adi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Ara
                    </button>
                </div>

            </div>
        </form>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Ürünlerimiz</h3>

        <span class="text-muted">
            {{ $products->count() }} ürün listeleniyor
        </span>
    </div>

    @if($products->isEmpty())

        <div class="empty-box">
            <h4>Ürün Bulunamadı</h4>
            <p class="text-muted mb-0">
                Arama kriterlerinize uygun ürün bulunamadı.
            </p>
        </div>

    @else

        <div class="row g-4">

            @foreach($products as $product)

                <div class="col-sm-6 col-lg-4 col-xl-3">

                    <div class="product-card">

                        <div class="product-icon">
                            🛍️
                        </div>

                        <div class="category-label mb-2">
                            {{ $product->kategori_adi ?? 'Genel Kategori' }}
                        </div>

                        <h5 class="fw-bold">
                            {{ $product->urun_adi }}
                        </h5>

                        <p class="text-muted small">
                            {{ $product->aciklama ?: 'Ürün açıklaması bulunmuyor.' }}
                        </p>

                        <div class="product-price mb-2">
                            {{ number_format($product->fiyat, 2, ',', '.') }} TL
                        </div>

                        <div class="mb-3">
                            @if($product->stok_miktari > 0)
                                <span class="badge bg-success">
                                    Stokta: {{ $product->stok_miktari }}
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Stokta Yok
                                </span>
                            @endif
                        </div>

                        <div class="d-grid gap-2">

                            <a
                                href="{{ route('customer.product', $product->urun_id) }}"
                                class="btn btn-outline-primary"
                            >
                                Ürün Detayı
                            </a>

                            @if($product->stok_miktari > 0)
                                <form
                                    method="POST"
                                    action="{{ route('cart.add', $product->urun_id) }}"
                                >
                                    @csrf

                                    <input type="hidden" name="adet" value="1">

                                    <button type="submit" class="btn btn-primary w-100">
                                        Sepete Ekle
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary w-100" disabled>
                                    Tükendi
                                </button>
                            @endif

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</main>

<footer class="text-center text-muted py-4">
    E-Ticaret Yönetim Sistemi © {{ date('Y') }}
</footer>

</body>
</html>
