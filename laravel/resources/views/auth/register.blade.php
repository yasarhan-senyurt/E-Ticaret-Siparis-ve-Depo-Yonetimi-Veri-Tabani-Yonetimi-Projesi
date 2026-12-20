
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol | E-Ticaret</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #17243a, #2563eb);
            padding: 20px;
        }

        .panel {
            background: white;
            width: 100%;
            max-width: 460px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 15px 45px #0003;
        }

        h1 {
            color: #17243a;
            margin-top: 0;
        }

        label {
            display: block;
            margin: 14px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            border: 0;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        .message {
            color: #dc2626;
            margin-top: 12px;
        }

        .bottom {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="panel">
        <h1>Hesap Oluştur</h1>

        @if($errors->any())
            <div class="message">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <label>Ad</label>
            <input type="text" name="ad" value="{{ old('ad') }}" required>

            <label>Soyad</label>
            <input type="text" name="soyad" value="{{ old('soyad') }}" required>

            <label>E-posta</label>
            <input type="email" name="email" value="{{ old('email') }}" required>

            <label>Şifre</label>
            <input type="password" name="password" required>

            <label>Şifre Tekrar</label>
            <input type="password" name="password_confirmation" required>

            <button type="submit">Kayıt Ol</button>
        </form>

        <div class="bottom">
            Zaten hesabınız var mı?
            <a href="{{ route('login') }}">Giriş Yap</a>
        </div>
    </div>

</body>
</html>
