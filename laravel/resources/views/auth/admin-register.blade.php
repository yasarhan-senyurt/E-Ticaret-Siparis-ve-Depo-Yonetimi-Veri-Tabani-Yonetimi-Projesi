
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satıcı Kaydı | E-Ticaret</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #101827, #243b55);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        .register-card {
            background: white;
            width: 100%;
            max-width: 480px;
            padding: 38px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }
        .form-control {
            padding: 12px;
            border-radius: 10px;
        }
        .btn-register {
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="register-card">

    <div class="text-center mb-4">
        <div style="font-size:45px">🏪</div>
        <h2 class="fw-bold">Satıcı Hesabı Oluştur</h2>
        <p class="text-muted">Kendi mağazanızı oluşturup ürünlerinizi yönetin.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.admin.post') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Ad</label>
            <input type="text" name="ad" class="form-control"
                   value="{{ old('ad') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Soyad</label>
            <input type="text" name="soyad" class="form-control"
                   value="{{ old('soyad') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">E-posta</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Şifre</label>
            <input type="password" name="password"
                   class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Şifre Tekrar</label>
            <input type="password" name="password_confirmation"
                   class="form-control" required>
        </div>

        <button type="submit" class="btn btn-dark btn-register w-100">
            Satıcı Hesabı Oluştur
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('login.admin') }}" class="text-decoration-none">
            Zaten hesabınız var mı? Giriş yapın
        </a>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('role.select') }}" class="text-muted text-decoration-none">
            Ana sayfaya dön
        </a>
    </div>

</div>

</body>
</html>
