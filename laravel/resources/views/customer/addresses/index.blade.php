<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adreslerim - E-Ticaret</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('role.select') }}">E-Ticaret</a>
        <a href="{{ route('orders.checkout') }}" class="btn btn-outline-light btn-sm">Ödemeye Dön</a>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Adreslerim</h2>
        <a href="{{ route('addresses.create') }}" class="btn btn-primary">Yeni Adres Ekle</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($addresses->isEmpty())
        <div class="alert alert-info">
            Henüz kayıtlı adresiniz bulunmuyor. Sipariş verebilmek için bir adres ekleyebilirsiniz.
        </div>
    @else
        <div class="row g-3">
            @foreach($addresses as $address)
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5>{{ $address->adres_basligi }}</h5>
                            <p class="text-muted mb-2">{{ $address->il }} / {{ $address->ilce }}</p>
                            <p>{{ $address->acik_adres }}</p>

                            <div class="d-flex gap-2">
                                <a href="{{ route('addresses.edit', $address->adres_id) }}"
                                   class="btn btn-outline-primary btn-sm">Düzenle</a>

                                <form action="{{ route('addresses.destroy', $address->adres_id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Bu adresi silmek istediğinize emin misiniz?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Sil</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>
