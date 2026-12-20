@extends('layouts.admin')

@section('title', $baslik)
@section('heading', $baslik)

@section('content')
<div class="panel">
    <form method="POST" action="{{ $kategori->exists ? route('admin.kategoriler.update', $kategori->kategori_id) : route('admin.kategoriler.store') }}">
        @csrf
        @if($kategori->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">Kategori Adı</label>
            <input type="text" name="kategori_adi" class="form-control" value="{{ old('kategori_adi', $kategori->kategori_adi) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Açıklama</label>
            <textarea name="aciklama" class="form-control" rows="4">{{ old('aciklama', $kategori->aciklama) }}</textarea>
        </div>

        <button class="btn btn-primary">Kaydet</button>
        <a href="{{ route('admin.kategoriler.index') }}" class="btn btn-secondary">Vazgeç</a>
    </form>
</div>
@endsection