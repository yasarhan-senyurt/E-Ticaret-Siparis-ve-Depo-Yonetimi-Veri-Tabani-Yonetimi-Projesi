@extends('layouts.admin')

@section('title', $baslik)
@section('heading', $baslik)

@section('content')
<div class="panel">
    <form method="POST" action="{{ $urun->exists ? route('admin.urunler.update', $urun->urun_id) : route('admin.urunler.store') }}">
        @csrf
        @if($urun->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">Ürün Adı</label>
            <input type="text" name="urun_adi" class="form-control" value="{{ old('urun_adi', $urun->urun_adi) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori_id" class="form-select" required>
                <option value="">Kategori seçin</option>
                @foreach($kategoriler as $kategori)
                    <option value="{{ $kategori->kategori_id }}" @selected(old('kategori_id', $urun->kategori_id) == $kategori->kategori_id)>
                        {{ $kategori->kategori_adi }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Açıklama</label>
            <textarea name="aciklama" class="form-control" rows="4">{{ old('aciklama', $urun->aciklama) }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Fiyat (₺)</label>
                <input type="number" step="0.01" min="0" name="fiyat" class="form-control" value="{{ old('fiyat', $urun->fiyat) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stok Miktarı</label>
                <input type="number" min="0" name="stok_miktari" class="form-control" value="{{ old('stok_miktari', $urun->stok_miktari ?? 0) }}" required>
            </div>
        </div>

        <button class="btn btn-primary">Kaydet</button>
        <a href="{{ route('admin.urunler.index') }}" class="btn btn-secondary">Vazgeç</a>
    </form>
</div>
@endsection