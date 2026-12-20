<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Yönetim Paneli') | E-Ticaret</title>

    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #eff6ff;
            --sidebar: #17243a;
            --sidebar-hover: #263852;
            --background: #f5f7fb;
            --surface: #ffffff;
            --text: #1e293b;
            --muted: #8491a5;
            --border: #e8edf4;
            --success: #16a36a;
            --warning: #d99118;
            --danger: #dc5555;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: var(--sidebar);
            color: white;
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 9px 27px;
            border-bottom: 1px solid rgba(255,255,255,0.10);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            border-radius: 11px;
            font-size: 21px;
            font-weight: bold;
        }

        .brand-text strong {
            display: block;
            font-size: 16px;
            letter-spacing: 0.3px;
        }

        .brand-text span {
            display: block;
            color: #9eacc0;
            font-size: 11px;
            margin-top: 4px;
        }

        .menu-heading {
            color: #8190a7;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            margin: 29px 11px 12px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            border-radius: 8px;
            color: #c4cede;
            font-size: 13px;
            transition: 0.2s;
        }

        .menu a:hover {
            background: var(--sidebar-hover);
            color: white;
        }

        .menu a.active {
            background: var(--primary);
            color: white;
            font-weight: 600;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 17px 12px 5px;
            border-top: 1px solid rgba(255,255,255,0.10);
            color: #9eacc0;
            font-size: 11px;
            line-height: 1.7;
        }

        .main {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 36px;
        }

        .topbar-left strong {
            display: block;
            font-size: 16px;
            font-weight: 650;
        }

        .topbar-left span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .admin-avatar {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
        }

        .admin-info strong {
            display: block;
            font-size: 12px;
        }

        .admin-info span {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .content {
            padding: 32px 36px;
            max-width: 1600px;
            margin: auto;
        }

        .footer {
            padding: 20px 36px;
            color: var(--muted);
            font-size: 11px;
            border-top: 1px solid var(--border);
            margin-top: 30px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 215px;
            }

            .main {
                margin-left: 215px;
            }

            .content {
                padding: 25px 20px;
            }

            .topbar {
                padding: 0 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 15px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .menu-heading {
                margin-top: 18px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar-bottom {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: 65px;
            }

            .content {
                padding: 22px 15px;
            }

            .footer {
                padding: 18px 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">E</div>

            <div class="brand-text">
                <strong>ETİCARET</strong>
                <span>Sipariş ve Depo Yönetimi</span>
            </div>
        </div>

        <div class="menu-heading">ANA MENÜ</div>

        <nav class="menu">
            <a href="/" class="active">
                <span class="menu-icon">▦</span>
                Genel Bakış
            </a>

            <a href="#" title="Bu modül henüz geliştirilmedi">
                <span class="menu-icon">♙</span>
                Kullanıcılar
            </a>

            <a href="#" title="Bu modül henüz geliştirilmedi">
                <span class="menu-icon">▤</span>
                Kategoriler
            </a>

            <a href="#" title="Bu modül henüz geliştirilmedi">
                <span class="menu-icon">□</span>
                Ürünler
            </a>

            <a href="#" title="Bu modül henüz geliştirilmedi">
                <span class="menu-icon">▣</span>
                Stok Yönetimi
            </a>

            <a href="#" title="Bu modül henüz geliştirilmedi">
                <span class="menu-icon">▧</span>
                Siparişler
            </a>

            <a href="#" title="Bu modül henüz geliştirilmedi">
                <span class="menu-icon">⌖</span>
                Adresler
            </a>
        </nav>

        <div class="sidebar-bottom">
            <strong>E-Ticaret Yönetim Sistemi</strong>
            <br>
            Proje Yönetim Paneli · v1.0
        </div>

    </aside>

    <div class="main">

        <header class="topbar">

            <div class="topbar-left">
                <strong>@yield('heading', 'Genel Bakış')</strong>
                <span>Yönetim Paneli / @yield('breadcrumb', 'Genel Bakış')</span>
            </div>

            <div class="topbar-right">
                <div class="admin-avatar">Y</div>

                <div class="admin-info">
                    <strong>Yönetici</strong>
                    <span>Sistem Yöneticisi</span>
                </div>
            </div>

        </header>

        <main class="content">
            @yield('content')
        </main>

        <footer class="footer">
            © {{ date('Y') }} E-Ticaret Sipariş ve Depo Yönetimi Sistemi
        </footer>

    </div>

</body>
</html>