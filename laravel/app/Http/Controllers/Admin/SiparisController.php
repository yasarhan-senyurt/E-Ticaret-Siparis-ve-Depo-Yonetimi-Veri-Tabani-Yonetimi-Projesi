<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siparis;
use Illuminate\Http\Request;

class SiparisController extends Controller
{
    private function saticininSiparisleri()
    {
        $saticiId = session('kullanici_id');

        return Siparis::whereHas(
            'detaylar.urun',
            function ($query) use ($saticiId) {
                $query->where('satici_id', $saticiId);
            }
        );
    }

    public function index()
    {
        $siparisler = $this->saticininSiparisleri()
            ->with(['kullanici', 'adres'])
            ->orderBy('siparis_tarihi', 'desc')
            ->get();

        return view('admin.siparisler.index', compact('siparisler'));
    }

    public function show($id)
    {
        $saticiId = session('kullanici_id');

        $siparis = $this->saticininSiparisleri()
            ->with([
                'kullanici',
                'adres',
                'detaylar' => function ($query) use ($saticiId) {
                    $query->whereHas('urun', function ($urunQuery) use ($saticiId) {
                        $urunQuery->where('satici_id', $saticiId);
                    })->with('urun');
                }
            ])
            ->findOrFail($id);

        return view('admin.siparisler.show', compact('siparis'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'durum' => 'required|in:Beklemede,Hazırlanıyor,Kargoya Verildi,Teslim Edildi,İptal Edildi',
        ]);

        $siparis = $this->saticininSiparisleri()
            ->findOrFail($id);

        $siparis->update([
            'durum' => $validated['durum']
        ]);

        return back()->with('success', 'Sipariş durumu güncellendi.');
    }
}
