@extends('layouts.admin')

@section('title', 'Siparişler')
@section('heading', 'Sipariş Yönetimi')

@section('content')
<div class="panel">
    <h5 class="mb-4">Tüm Siparişler</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>Sipariş No</th><th>Müşteri</th><th>Tarih</th><th>Tutar</th><th>Durum</th><th>İşlem</th></tr>
            </thead>
            <tbody>
            @forelse($siparisler as $siparis)
                <tr>
                    <td>#{{ $siparis->siparis_id }}</td>
                    <td>{{ $siparis->kullanici->ad ?? '' }} {{ $siparis->kullanici->soyad ?? '' }}</td>
                    <td>{{ $siparis->siparis_tarihi }}</td>
                    <td>{{ number_format($siparis->toplam_tutar, 2, ',', '.') }} ₺</td>
                    <td><span class="badge bg-secondary">{{ $siparis->durum }}</span></td>
                    <td>
                        <a href="{{ route('admin.siparisler.show', $siparis->siparis_id) }}" class="btn btn-sm btn-primary">Detay</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Henüz sipariş bulunmuyor.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection