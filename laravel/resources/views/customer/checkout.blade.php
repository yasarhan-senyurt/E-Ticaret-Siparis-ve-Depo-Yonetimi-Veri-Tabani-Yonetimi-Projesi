<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Siparişi Tamamla - E-Ticaret</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('role.select') }}">E-Ticaret</a>
        <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm">Sepete Dön</a>
    </div>
</nav>

<div class="container py-5">
    <h2 class="mb-4">Siparişi Tamamla</h2>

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

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Sipariş Özeti</h5>
                </div>

                <div class="card-body">
                    @foreach($cartItems as $item)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                            <div>
                                <strong>{{ $item->urun_adi }}</strong>
                                <div class="text-muted small">
                                    Adet: {{ $item->adet }}
                                </div>
                            </div>

                            <strong>
                                {{ number_format($item->fiyat * $item->adet, 2, ',', '.') }} TL
                            </strong>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between mt-4">
                        <h5>Genel Toplam</h5>
                        <h5 class="text-success">
                            {{ number_format($total, 2, ',', '.') }} TL
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Teslimat Adresi</h5>
                </div>

                <div class="card-body">
                    @if($addresses->isEmpty())
                        <div class="alert alert-warning">
                            Henüz kayıtlı teslimat adresiniz bulunmuyor.
                        </div>

                        <a href="{{ route('addresses.create') }}" class="btn btn-primary w-100">
                            Yeni Adres Ekle
                        </a>
                    @else
                        <form action="{{ route('orders.place') }}" method="POST">
                            @csrf

                            @foreach($addresses as $address)
                                <label class="border rounded p-3 mb-3 d-block">
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="adres_id"
                                            value="{{ $address->adres_id }}"
                                            {{ old('adres_id') == $address->adres_id || (!$errors->any() && $loop->first) ? 'checked' : '' }}
                                            required
                                        >

                                        <span class="form-check-label fw-bold">
                                            {{ $address->adres_basligi }}
                                        </span>
                                    </div>

                                    <div class="small text-muted mt-2">
                                        {{ $address->il }} / {{ $address->ilce }}<br>
                                        {{ $address->acik_adres }}
                                    </div>
                                </label>
                            @endforeach

                            <a href="{{ route('addresses.create') }}" class="btn btn-outline-secondary w-100 mb-3">
                                Yeni Adres Ekle
                            </a>

                            <button type="submit" class="btn btn-success w-100">
                                Siparişi Onayla
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
