
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Ticaret Yönetim Sistemi')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #263445;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            background: #17283f;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 18px;
        }

        .logo {
            font-size: 19px;
            font-weight: bold;
            padding: 10px 8px 30px;
            border-bottom: 1px solid #34445a;
        }

        .menu-title {
            color: #91a1b5;
            font-size: 11px;
            margin: 30px 8px 12px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            color: #d1d9e3;
            text-decoration: none;
            padding: 12px 10px;
            margin-bottom: 5px;
            border-radius: 5px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #2d435f;
            color: white;
        }

        .main {
            margin-left: 245px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e9ef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .topbar span {
            color: #64748b;
            font-size: 14px;
        }

        .content {
            padding: 35px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #7b8795;
            font-size: 14px;
        }

        .panel {
            background: white;
            border: 1px solid #e5e9ef;
            border-radius: 7px;
            padding: 24px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo">ETİCARET YÖNETİM</div>

        <div class="menu-title">ANA MENÜ</div>

        <nav class="menu">
            <a href="#" class="active">Genel Bakış</a>
            <a href="#">Kullanıcılar</a>
            <a href="#">Kategoriler</a>
            <a href="#">Ürünler</a>
            <a href="#">Stok Yönetimi</a>
            <a href="#">Siparişler</a>
            <a href="#">Adresler</a>
        </nav>
    </aside>

    <div class="main">
        <header class="topbar">
            <strong>@yield('heading', 'Genel Bakış')</strong>
            <span>Yönetim Paneli</span>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>

</body>
</html>
