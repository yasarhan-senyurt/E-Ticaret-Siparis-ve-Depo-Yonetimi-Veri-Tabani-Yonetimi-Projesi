<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Urun;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UrunController extends Controller
{
    private function saticiId()
    {
        return session('kullanici_id');
    }

    public function index()
    {
        $saticiId = $this->saticiId();

        $urunler = Urun::with('kategori')
            ->where('satici_id', $saticiId)
            ->orderBy('urun_id', 'desc')
            ->get();

        return view('admin.urunler.index', compact('urunler'));
    }

    public function create()
    {
        $saticiId = $this->saticiId();

        return view('admin.urunler.form', [
            'urun' => new Urun(),
            'kategoriler' => Kategori::where('satici_id', $saticiId)
                ->orderBy('kategori_adi')
                ->get(),
            'baslik' => 'Yeni Ürün'
        ]);
    }

    public function store(Request $request)
    {
        $saticiId = $this->saticiId();

        $validated = $request->validate([
            'kategori_id' => [
                'required',
                Rule::exists('Kategoriler', 'kategori_id')
                    ->where('satici_id', $saticiId),
            ],
            'urun_adi' => 'required|string|max:100',
            'aciklama' => 'nullable|string|max:255',
            'fiyat' => 'required|numeric|min:0',
            'stok_miktari' => 'required|integer|min:0',
        ]);

        $validated['satici_id'] = $saticiId;

        Urun::create($validated);

        return redirect()->route('admin.urunler.index')
            ->with('success', 'Ürün başarıyla eklendi.');
    }

    public function edit($id)
    {
        $saticiId = $this->saticiId();

        $urun = Urun::where('satici_id', $saticiId)
            ->findOrFail($id);

        return view('admin.urunler.form', [
            'urun' => $urun,
            'kategoriler' => Kategori::where('satici_id', $saticiId)
                ->orderBy('kategori_adi')
                ->get(),
            'baslik' => 'Ürün Düzenle'
        ]);
    }

    public function update(Request $request, $id)
    {
        $saticiId = $this->saticiId();

        $validated = $request->validate([
            'kategori_id' => [
                'required',
                Rule::exists('Kategoriler', 'kategori_id')
                    ->where('satici_id', $saticiId),
            ],
            'urun_adi' => 'required|string|max:100',
            'aciklama' => 'nullable|string|max:255',
            'fiyat' => 'required|numeric|min:0',
            'stok_miktari' => 'required|integer|min:0',
        ]);

        $urun = Urun::where('satici_id', $saticiId)
            ->findOrFail($id);

        $urun->update($validated);

        return redirect()->route('admin.urunler.index')
            ->with('success', 'Ürün güncellendi.');
    }

    public function destroy($id)
    {
        $urun = Urun::where('satici_id', $this->saticiId())
            ->findOrFail($id);

        if (
            $urun->siparisDetaylari()->exists() ||
            $urun->sepetDetaylari()->exists()
        ) {
            return back()->with(
                'error',
                'Bu ürün siparişlerde veya sepetlerde kullanıldığı için silinemez.'
            );
        }

        $urun->delete();

        return back()->with('success', 'Ürün silindi.');
    }
}
