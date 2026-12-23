<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($address) ? 'Adres Düzenle' : 'Yeni Adres Ekle' }} - E-Ticaret</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('role.select') }}">E-Ticaret</a>
        <a href="{{ route('addresses.index') }}" class="btn btn-outline-light btn-sm">Adreslerime Dön</a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0">{{ isset($address) ? 'Adresi Düzenle' : 'Yeni Adres Ekle' }}</h4>
                </div>

                <div class="card-body p-4">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        action="{{ isset($address) ? route('addresses.update', $address->adres_id) : route('addresses.store') }}"
                        method="POST">

                        @csrf

                        @if(isset($address))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Adres Başlığı</label>
                            <input
                                type="text"
                                name="adres_basligi"
                                class="form-control"
                                placeholder="Örn: Ev, İş"
                                value="{{ old('adres_basligi', $address->adres_basligi ?? '') }}"
                                maxlength="100"
                                required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">İl</label>
                                <input
                                    type="text"
                                    name="il"
                                    class="form-control"
                                    placeholder="Örn: Konya"
                                    value="{{ old('il', $address->il ?? '') }}"
                                    maxlength="50"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">İlçe</label>
                                <input
                                    type="text"
                                    name="ilce"
                                    class="form-control"
                                    placeholder="Örn: Selçuklu"
                                    value="{{ old('ilce', $address->ilce ?? '') }}"
                                    maxlength="50"
                                    required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Açık Adres</label>
                            <textarea
                                name="acik_adres"
                                class="form-control"
                                rows="4"
                                maxlength="500"
                                placeholder="Mahalle, cadde, sokak, bina ve daire numarası..."
                                required>{{ old('acik_adres', $address->acik_adres ?? '') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('addresses.index') }}" class="btn btn-outline-secondary w-50">Vazgeç</a>
                            <button type="submit" class="btn btn-primary w-50">
                                {{ isset($address) ? 'Değişiklikleri Kaydet' : 'Adresi Kaydet' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
