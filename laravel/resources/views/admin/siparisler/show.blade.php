@extends('layouts.admin')

@section('title', 'Sipariş Detayı')
@section('heading', 'Sipariş Detayı')

@section('content')
<div class="panel mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Sipariş #{{ $siparis->siparis_id }}</h5>
        <a href="{{ route('admin.siparisler.index') }}" class="btn btn-secondary btn-sm">Siparişlere Dön</a>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <strong>Müşteri</strong>
            <p>{{ $siparis->kullanici->ad ?? '' }} {{ $siparis->kullanici->soyad ?? '' }}</p>
        </div>
        <div class="col-md-6 mb-3">
            <strong>Sipariş Tarihi</strong>
            <p>{{ $siparis->siparis_tarihi }}</p>
        </div>
        <div class="col-md-6 mb-3">
            <strong>Adres</strong>
            <p>
                {{ $siparis->adres->il ?? '' }} /
                {{ $siparis->adres->ilce ?? '' }}<br>
                {{ $siparis->adres->acik_adres ?? '' }}
            </p>
        </div>
        <div class="col-md-6 mb-3">
            <strong>Toplam Tutar</strong>
            <p class="fw-bold">{{ number_format($siparis->toplam_tutar, 2, ',', '.') }} ₺</p>
        </div>
    </div>

    <hr>

    <form method="POST" action="{{ route('admin.siparisler.durum', $siparis->siparis_id) }}" class="row align-items-end">
        @csrf
        @method('PATCH')

        <div class="col-md-5">
            <label class="form-label">Sipariş Durumu</label>
            <select name="durum" class="form-select" required>
                @foreach(['Beklemede', 'Hazırlanıyor', 'Kargoya Verildi', 'Teslim Edildi', 'İptal Edildi'] as $durum)
                    <option value="{{ $durum }}" @selected($siparis->durum === $durum)>{{ $durum }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">Durumu Güncelle</button>
        </div>
    </form>
</div>

<div class="panel">
    <h5 class="mb-3">Sipariş Ürünleri</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Ürün</th><th>Adet</th><th>Birim Fiyat</th><th>Toplam</th></tr></thead>
            <tbody>
            @forelse($siparis->detaylar as $detay)
                <tr>
                    <td>{{ $detay->urun->urun_adi ?? 'Ürün bulunamadı' }}</td>
                    <td>{{ $detay->adet }}</td>
                    <td>{{ number_format($detay->birim_fiyat, 2, ',', '.') }} ₺</td>
                    <td>{{ number_format($detay->adet * $detay->birim_fiyat, 2, ',', '.') }} ₺</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Sipariş detay kaydı bulunamadı.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection