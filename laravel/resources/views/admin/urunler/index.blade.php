@extends('layouts.admin')

@section('title', 'Ürünler')
@section('heading', 'Ürün Yönetimi')

@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Ürünler</h5>
        <a href="{{ route('admin.urunler.create') }}" class="btn btn-primary">+ Yeni Ürün</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>ID</th><th>Ürün</th><th>Kategori</th><th>Fiyat</th><th>Stok</th><th>İşlemler</th></tr></thead>
            <tbody>
            @forelse($urunler as $urun)
                <tr>
                    <td>{{ $urun->urun_id }}</td>
                    <td>{{ $urun->urun_adi }}</td>
                    <td>{{ $urun->kategori->kategori_adi ?? 'Kategorisiz' }}</td>
                    <td>{{ number_format($urun->fiyat, 2, ',', '.') }} ₺</td>
                    <td>
                        @if($urun->stok_miktari > 0)
                            <span class="badge bg-success">{{ $urun->stok_miktari }}</span>
                        @else
                            <span class="badge bg-danger">Stokta yok</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.urunler.edit', $urun->urun_id) }}" class="btn btn-sm btn-warning">Düzenle</a>
                        <form action="{{ route('admin.urunler.destroy', $urun->urun_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Ürünü silmek istiyor musunuz?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Sil</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Henüz ürün eklenmemiş.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection