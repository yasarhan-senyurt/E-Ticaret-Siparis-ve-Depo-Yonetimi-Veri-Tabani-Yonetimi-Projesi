<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Urun;
use App\Models\Siparis;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $saticiId = session('kullanici_id');

        $kategoriSayisi = Kategori::where('satici_id', $saticiId)
            ->count();

        $urunSayisi = Urun::where('satici_id', $saticiId)
            ->count();

        $siparisSorgusu = Siparis::whereHas(
            'detaylar.urun',
            function ($query) use ($saticiId) {
                $query->where('satici_id', $saticiId);
            }
        );

        $siparisSayisi = (clone $siparisSorgusu)->count();

        $sonSiparisler = (clone $siparisSorgusu)
            ->with('kullanici')
            ->orderBy('siparis_tarihi', 'desc')
            ->take(8)
            ->get();

        $kullaniciSayisi = DB::table('Siparisler')
            ->join(
                'Siparis_Detaylari',
                'Siparisler.siparis_id',
                '=',
                'Siparis_Detaylari.siparis_id'
            )
            ->join(
                'Urunler',
                'Siparis_Detaylari.urun_id',
                '=',
                'Urunler.urun_id'
            )
            ->where('Urunler.satici_id', $saticiId)
            ->distinct()
            ->count('Siparisler.kullanici_id');

        return view('admin.dashboard', compact(
            'kullaniciSayisi',
            'kategoriSayisi',
            'urunSayisi',
            'siparisSayisi',
            'sonSiparisler'
        ));
    }
}
