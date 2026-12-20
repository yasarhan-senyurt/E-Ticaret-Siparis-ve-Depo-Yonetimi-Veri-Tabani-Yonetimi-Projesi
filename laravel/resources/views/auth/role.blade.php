<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Türü Seçimi | E-Ticaret</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #101827, #243b55);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            padding: 25px;
        }
        .main-card {
            background: white;
            border-radius: 22px;
            padding: 45px;
            width: 100%;
            max-width: 850px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }
        .choice-card {
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 30px 20px;
            height: 100%;
            transition: .25s;
        }
        .choice-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,.1);
        }
        .choice-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        .btn-choice {
            width: 100%;
            padding: 13px;
            border-radius: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="main-card">

    <h1 class="fw-bold mb-3">E-Ticaret Yönetim Sistemi</h1>

    <p class="text-muted mb-5">
        Devam etmek için giriş türünüzü seçiniz.
    </p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">

        <div class="col-md-6">
            <div class="choice-card">
                <div class="choice-icon">🛒</div>
                <h3 class="fw-bold">Müşteri</h3>
                <p class="text-muted">
                    Ürünleri inceleyin, sepetinizi oluşturun ve sipariş verin.
                </p>
                <a href="{{ route('login.customer') }}"
                   class="btn btn-primary btn-choice">
                    Müşteri Girişi
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="choice-card">
                <div class="choice-icon">🏪</div>
                <h3 class="fw-bold">Satıcı</h3>
                <p class="text-muted">
                    Kendi mağazanızı, ürünlerinizi ve kategorilerinizi yönetin.
                </p>
                <a href="{{ route('login.admin') }}"
                   class="btn btn-dark btn-choice">
                    Satıcı Girişi
                </a>
            </div>
        </div>

    </div>

    <p class="text-muted mt-5 mb-0">
        Güvenli ve kolay alışveriş deneyimi.
    </p>

</div>

</body>
</html>
