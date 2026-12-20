<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap | E-Ticaret</title>

    <style>
        * {
            box-sizing: border-box;
        }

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
            max-width: 420px;
            padding: 38px;
            border-radius: 18px;
            box-shadow: 0 15px 45px #0003;
        }

        h1 {
            color: #17243a;
            margin-top: 0;
        }

        p {
            color: #64748b;
        }

        label {
            display: block;
            margin: 18px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        button {
            width: 100%;
            margin-top: 24px;
            padding: 14px;
            border: 0;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        .message {
            color: #dc2626;
            margin-top: 12px;
        }

        .success {
            color: #15803d;
            margin-top: 12px;
        }

        .bottom {
            text-align: center;
            margin-top: 22px;
        }
    </style>
</head>

<body>

    <div class="panel">

        <h1>Hoş Geldiniz</h1>

        <p>E-Ticaret sistemine giriş yapın.</p>

        @if(session('error'))
            <div class="message">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="message">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">

            @csrf

            <label for="email">E-posta</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="E-posta adresiniz"
                required
            >

            <label for="password">Şifre</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Şifreniz"
                required
            >

            <button type="submit">Giriş Yap</button>

        </form>

        <div class="bottom">
            Hesabınız yok mu?
            <a href="{{ route('register') }}">Kayıt Ol</a>
        </div>

    </div>

</body>
</html>
