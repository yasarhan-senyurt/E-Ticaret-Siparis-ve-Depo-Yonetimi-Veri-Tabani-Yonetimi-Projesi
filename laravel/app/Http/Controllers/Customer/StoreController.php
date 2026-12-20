<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('Urunler')
            ->leftJoin('Kategoriler', 'Urunler.kategori_id', '=', 'Kategoriler.kategori_id')
            ->select(
                'Urunler.*',
                'Kategoriler.kategori_adi'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('Urunler.urun_adi', 'like', "%{$search}%");
        }

        if ($request->filled('kategori')) {
            $query->where('Urunler.kategori_id', $request->kategori);
        }

        $products = $query
            ->orderBy('Urunler.urun_id', 'desc')
            ->get();

        $categories = DB::table('Kategoriler')
            ->orderBy('kategori_adi')
            ->get();

        return view('customer.home', compact(
            'products',
            'categories'
        ));
    }

    public function show($id)
    {
        $urun = DB::table('Urunler')
            ->leftJoin('Kategoriler', 'Urunler.kategori_id', '=', 'Kategoriler.kategori_id')
            ->select(
                'Urunler.*',
                'Kategoriler.kategori_adi'
            )
            ->where('Urunler.urun_id', $id)
            ->first();

        if (!$urun) {
            abort(404, 'Ürün bulunamadı.');
        }

        return view('customer.product', compact('urun'));
    }
}
