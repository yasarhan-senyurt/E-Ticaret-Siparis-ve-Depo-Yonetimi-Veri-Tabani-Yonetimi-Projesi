<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Paneli - E-Ticaret</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        header {
            background: #172554;
            color: white;
            padding: 22px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h2 { margin: 0; }
        button {
            background: #dc2626;
            color: white;
            border: 0;
            padding: 10px 17px;
            border-radius: 6px;
            cursor: pointer;
        }
        main { padding: 35px 5%; }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px;
            margin: 25px 0 35px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0000000d;
        }
        .card p { color: #64748b; margin-bottom: 8px; }
        .card h2 { font-size: 32px; margin: 0; color: #1d4ed8; }
        .table-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th { color: #475569; background: #f8fafc; }
        .empty { text-align: center; color: #64748b; padding: 25px; }
    </style>
</head>
<body>

<header>
    <h2>E-Ticaret Yönetim Paneli</h2>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Çıkış Yap</button>
    </form>
</header>

<main>
    <h1>Yönetim Özeti</h1>
    <p>Mağazanızın genel durumunu buradan takip edebilirsiniz.</p>

    <section class="cards">
        <div class="card">
            <p>Toplam Müşteri</p>
            <h2>{{ $kullaniciSayisi }}</h2>
        </div>

        <div class="card">
            <p>Toplam Kategori</p>
            <h2>{{ $kategoriSayisi }}</h2>
        </div>

        <div class="card">
            <p>Toplam Ürün</p>
            <h2>{{ $urunSayisi }}</h2>
        </div>

        <div class="card">
            <p>Toplam Sipariş</p>
            <h2>{{ $siparisSayisi }}</h2>
        </div>
    </section>

    <section class="table-box">
        <h2>Son Siparişler</h2>

        <table>
            <thead>
                <tr>
                    <th>Sipariş No</th>
                    <th>Müşteri</th>
                    <th>Tarih</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sonSiparisler as $siparis)
                    <tr>
                        <td>#{{ $siparis->getKey() }}</td>
                        <td>
                            {{ $siparis->kullanici?->ad ?? 'Bilinmiyor' }}
                            {{ $siparis->kullanici?->soyad ?? '' }}
                        </td>
                        <td>
                            {{ $siparis->siparis_tarihi
                                ? \Illuminate\Support\Carbon::parse($siparis->siparis_tarihi)->format('d.m.Y H:i')
                                : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty">Henüz sipariş bulunmuyor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</main>

</body>
</html>
