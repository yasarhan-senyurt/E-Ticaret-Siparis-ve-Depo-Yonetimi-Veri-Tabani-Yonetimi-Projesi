<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Müşteri Girişi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #101827, #243b55);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: white;
            width: 100%;
            max-width: 430px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }
        .form-control {
            padding: 12px;
            border-radius: 10px;
        }
        .btn-login {
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div style="font-size:45px">🛍️</div>
        <h2 class="fw-bold">Müşteri Girişi</h2>
        <p class="text-muted">Alışverişe devam etmek için giriş yapın.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.customer.post') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">E-posta</label>
            <input type="email" name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="E-posta adresiniz"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Şifre</label>
            <input type="password" name="password"
                   class="form-control"
                   placeholder="Şifreniz"
                   required>
        </div>

        <button type="submit" class="btn btn-primary btn-login w-100">
            Giriş Yap
        </button>
    </form>

    <div class="text-center mt-3">
        Hesabınız yok mu?
        <a href="{{ route('register') }}" class="text-decoration-none fw-bold">
            Kayıt Ol
        </a>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('role.select') }}" class="text-decoration-none">
            ← Giriş türü seçimine dön
        </a>
    </div>

</div>

</body>
</html>
