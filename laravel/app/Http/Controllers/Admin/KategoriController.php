<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    private function saticiId()
    {
        return session('kullanici_id');
    }

    public function index()
    {
        $saticiId = $this->saticiId();

        $kategoriler = Kategori::where('satici_id', $saticiId)
            ->withCount(['urunler' => function ($query) use ($saticiId) {
                $query->where('satici_id', $saticiId);
            }])
            ->orderBy('kategori_id', 'desc')
            ->get();

        return view('admin.kategoriler.index', compact('kategoriler'));
    }

    public function create()
    {
        return view('admin.kategoriler.form', [
            'kategori' => new Kategori(),
            'baslik' => 'Yeni Kategori'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_adi' => 'required|string|max:100',
            'aciklama' => 'nullable|string|max:255',
        ]);

        $validated['satici_id'] = $this->saticiId();

        Kategori::create($validated);

        return redirect()->route('admin.kategoriler.index')
            ->with('success', 'Kategori başarıyla eklendi.');
    }

    public function edit($id)
    {
        $kategori = Kategori::where('satici_id', $this->saticiId())
            ->findOrFail($id);

        return view('admin.kategoriler.form', [
            'kategori' => $kategori,
            'baslik' => 'Kategori Düzenle'
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kategori_adi' => 'required|string|max:100',
            'aciklama' => 'nullable|string|max:255',
        ]);

        $kategori = Kategori::where('satici_id', $this->saticiId())
            ->findOrFail($id);

        $kategori->update($validated);

        return redirect()->route('admin.kategoriler.index')
            ->with('success', 'Kategori güncellendi.');
    }

    public function destroy($id)
    {
        $kategori = Kategori::where('satici_id', $this->saticiId())
            ->findOrFail($id);

        if ($kategori->urunler()->exists()) {
            return back()->with(
                'error',
                'Bu kategoride ürünler var. Önce ürünleri başka kategoriye taşımalısınız.'
            );
        }

        $kategori->delete();

        return back()->with('success', 'Kategori silindi.');
    }
}
