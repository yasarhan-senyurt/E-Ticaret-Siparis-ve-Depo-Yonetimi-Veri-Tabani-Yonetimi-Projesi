@extends('layouts.admin')

@section('title', 'Kategoriler')
@section('heading', 'Kategori Yönetimi')

@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Kategoriler</h5>
        <a href="{{ route('admin.kategoriler.create') }}" class="btn btn-primary">+ Yeni Kategori</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>ID</th><th>Kategori Adı</th><th>Açıklama</th><th>Ürün Sayısı</th><th>İşlemler</th></tr></thead>
            <tbody>
            @forelse($kategoriler as $kategori)
                <tr>
                    <td>{{ $kategori->kategori_id }}</td>
                    <td>{{ $kategori->kategori_adi }}</td>
                    <td>{{ $kategori->aciklama }}</td>
                    <td>{{ $kategori->urunler_count }}</td>
                    <td>
                        <a href="{{ route('admin.kategoriler.edit', $kategori->kategori_id) }}" class="btn btn-sm btn-warning">Düzenle</a>
                        <form action="{{ route('admin.kategoriler.destroy', $kategori->kategori_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu kategoriyi silmek istiyor musunuz?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Sil</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Henüz kategori eklenmemiş.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection