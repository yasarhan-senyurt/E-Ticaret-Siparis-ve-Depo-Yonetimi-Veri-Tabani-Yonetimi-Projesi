<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function getCart()
    {
        $userId = session('kullanici_id');

        $cart = DB::table('Sepetler')
            ->where('kullanici_id', $userId)
            ->first();

        if (!$cart) {
            $cartId = DB::table('Sepetler')->insertGetId([
                'kullanici_id' => $userId,
                'olusturma_tarihi' => now(),
            ], 'sepet_id');

            $cart = DB::table('Sepetler')
                ->where('sepet_id', $cartId)
                ->first();
        }

        return $cart;
    }

    public function index()
    {
        $cart = $this->getCart();

        $cartItems = DB::table('Sepet_Detaylari')
            ->join('Urunler', 'Sepet_Detaylari.urun_id', '=', 'Urunler.urun_id')
            ->where('Sepet_Detaylari.sepet_id', $cart->sepet_id)
            ->select(
                'Sepet_Detaylari.sepet_detay_id',
                'Sepet_Detaylari.adet',
                'Urunler.urun_id',
                'Urunler.urun_adi',
                'Urunler.fiyat',
                'Urunler.stok_miktari'
            )
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->fiyat * $item->adet;
        });

        return view('customer.cart', compact(
            'cartItems',
            'total'
        ));
    }

    public function add(Request $request, $id)
    {
        $request->validate([
            'adet' => 'nullable|integer|min:1',
        ]);

        $adet = (int) ($request->adet ?? 1);

        $urun = DB::table('Urunler')
            ->where('urun_id', $id)
            ->first();

        if (!$urun) {
            return back()->with('error', 'Ürün bulunamadı.');
        }

        if ($urun->stok_miktari < $adet) {
            return back()->with('error', 'Yeterli stok bulunmuyor.');
        }

        $cart = $this->getCart();

        $detail = DB::table('Sepet_Detaylari')
            ->where('sepet_id', $cart->sepet_id)
            ->where('urun_id', $id)
            ->first();

        if ($detail) {
            $newQuantity = $detail->adet + $adet;

            if ($newQuantity > $urun->stok_miktari) {
                return back()->with('error', 'Stok miktarını aşamazsınız.');
            }

            DB::table('Sepet_Detaylari')
                ->where('sepet_detay_id', $detail->sepet_detay_id)
                ->update([
                    'adet' => $newQuantity,
                ]);
        } else {
            DB::table('Sepet_Detaylari')->insert([
                'sepet_id' => $cart->sepet_id,
                'urun_id' => $id,
                'adet' => $adet,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Ürün sepetinize eklendi.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'adet' => 'required|integer|min:1',
        ]);

        $cart = $this->getCart();

        $detail = DB::table('Sepet_Detaylari')
            ->join('Urunler', 'Sepet_Detaylari.urun_id', '=', 'Urunler.urun_id')
            ->where('Sepet_Detaylari.sepet_detay_id', $id)
            ->where('Sepet_Detaylari.sepet_id', $cart->sepet_id)
            ->select(
                'Sepet_Detaylari.sepet_detay_id',
                'Urunler.stok_miktari'
            )
            ->first();

        if (!$detail) {
            return back()->with('error', 'Sepet ürünü bulunamadı.');
        }

        if ($request->adet > $detail->stok_miktari) {
            return back()->with('error', 'Girilen miktar mevcut stoktan fazla.');
        }

        DB::table('Sepet_Detaylari')
            ->where('sepet_detay_id', $id)
            ->update([
                'adet' => $request->adet,
            ]);

        return back()->with('success', 'Sepet güncellendi.');
    }

    public function remove($id)
    {
        $cart = $this->getCart();

        DB::table('Sepet_Detaylari')
            ->where('sepet_detay_id', $id)
            ->where('sepet_id', $cart->sepet_id)
            ->delete();

        return back()->with('success', 'Ürün sepetten kaldırıldı.');
    }
}
