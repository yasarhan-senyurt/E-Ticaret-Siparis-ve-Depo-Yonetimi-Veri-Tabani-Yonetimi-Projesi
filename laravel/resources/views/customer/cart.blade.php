<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sepetim - E-Ticaret</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">E-Ticaret</a>
        <a href="{{ route('home') }}" class="btn btn-outline-light">Mağazaya Dön</a>
    </div>
</nav>

<div class="container py-5">
    <h2 class="mb-4">Alışveriş Sepetim</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($cartItems->isEmpty())
        <div class="alert alert-info">
            Sepetiniz şu anda boş.
        </div>
        <a href="{{ route('home') }}" class="btn btn-primary">Alışverişe Başla</a>
    @else
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Ürün</th>
                                <th>Birim Fiyat</th>
                                <th>Adet</th>
                                <th>Ara Toplam</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                                <tr>
                                    <td>{{ $item->urun_adi }}</td>
                                    <td>{{ number_format($item->fiyat, 2, ',', '.') }} TL</td>
                                    <td>
                                        <form action="{{ route('cart.update', $item->sepet_detay_id) }}" method="POST" class="d-flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="adet" value="{{ $item->adet }}" min="1" max="{{ $item->stok_miktari }}" class="form-control" style="width:90px">
                                            <button class="btn btn-sm btn-primary">Güncelle</button>
                                        </form>
                                    </td>
                                    <td>{{ number_format($item->fiyat * $item->adet, 2, ',', '.') }} TL</td>
                                    <td>
                                        <form action="{{ route('cart.remove', $item->sepet_detay_id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Sil</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-4">
                    <h4>Toplam: {{ number_format($total, 2, ',', '.') }} TL</h4>
                    <a href="{{ route('orders.checkout') }}" class="btn btn-success mt-2">Siparişi Tamamla</a>
                </div>
            </div>
        </div>
    @endif
</div>

</body>
</html>

