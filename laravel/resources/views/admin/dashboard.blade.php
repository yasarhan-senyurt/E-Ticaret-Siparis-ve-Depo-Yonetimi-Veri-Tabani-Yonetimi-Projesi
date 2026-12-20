@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Genel Bakış')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat"><span class="text-secondary">Müşteriler</span><h2>{{ $kullaniciSayisi }}</h2></div></div>
    <div class="col-md-3"><div class="stat"><span class="text-secondary">Kategoriler</span><h2>{{ $kategoriSayisi }}</h2></div></div>
    <div class="col-md-3"><div class="stat"><span class="text-secondary">Ürünler</span><h2>{{ $urunSayisi }}</h2></div></div>
    <div class="col-md-3"><div class="stat"><span class="text-secondary">Siparişler</span><h2>{{ $siparisSayisi }}</h2></div></div>
</div>

<div class="panel">
    <h5 class="mb-3">Son Siparişler</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Sipariş No</th><th>Müşteri</th><th>Tarih</th><th>Tutar</th><th>Durum</th><th></th></tr></thead>
            <tbody>
            @forelse($sonSiparisler as $siparis)
                <tr>
                    <td>#{{ $siparis->siparis_id }}</td>
                    <td>{{ $siparis->kullanici->ad ?? '' }} {{ $siparis->kullanici->soyad ?? '' }}</td>
                    <td>{{ $siparis->siparis_tarihi }}</td>
                    <td>{{ number_format($siparis->toplam_tutar, 2, ',', '.') }} ₺</td>
                    <td><span class="badge bg-secondary">{{ $siparis->durum }}</span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.siparisler.show', $siparis->siparis_id) }}">İncele</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary">Henüz sipariş bulunmuyor.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection