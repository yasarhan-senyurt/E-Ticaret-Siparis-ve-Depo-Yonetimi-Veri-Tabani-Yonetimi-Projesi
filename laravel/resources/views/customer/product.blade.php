<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $urun->urun_adi }} | E-Ticaret</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .product-card { border: 0; border-radius: 18px; overflow: hidden; }
        .product-image {
            min-height: 350px;
            background: linear-gradient(135deg, #e8eefc, #f5f7fb);
            display: flex; align-items: center; justify-content: center;
            font-size: 100px; color: #5271a5;
        }
        .price { color: #198754; font-size: 30px; font-weight: 700; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">E-TİCARET</a>
        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-primary">Mağaza</a>
            <a href="{{ route('cart.index') }}" class="btn btn-primary">Sepetim</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <a href="{{ route('home') }}" class="text-decoration-none">← Ürünlere dön</a>

    <div class="card product-card shadow-sm mt-4">
        <div class="row g-0">
            <div class="col-md-5">
                <div class="product-image">
                    <span>🛍️</span>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card-body p-4 p-lg-5">
                    <span class="badge bg-primary mb-3">
                        {{ $urun->kategori_adi ?? 'Ürün' }}
                    </span>

                    <h1 class="fw-bold mb-3">{{ $urun->urun_adi }}</h1>

                    <p class="text-muted mb-4">
                        {{ $urun->aciklama ?: 'Bu ürün için henüz açıklama girilmemiş.' }}
                    </p>

                    <div class="price mb-3">
                        {{ number_format((float) $urun->fiyat, 2, ',', '.') }} TL
                    </div>

                    <p class="mb-4">
                        <strong>Stok:</strong>
                        @if($urun->stok_miktari > 0)
                            <span class="text-success">{{ $urun->stok_miktari }} adet mevcut</span>
                        @else
                            <span class="text-danger">Stokta yok</span>
                        @endif
                    </p>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($urun->stok_miktari > 0)
                        <form action="{{ route('cart.add', $urun->urun_id) }}" method="POST">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-4">
                                    <label class="form-label">Adet</label>
                                    <input type="number" name="adet" class="form-control"
                                           value="1" min="1"
                                           max="{{ $urun->stok_miktari }}" required>
                                </div>
                                <div class="col-8">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        Sepete Ekle
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            Stokta Yok
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
