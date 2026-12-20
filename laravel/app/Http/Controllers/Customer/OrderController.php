<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function checkout()
    {
        $userId = session('kullanici_id');

        $cart = DB::table('Sepetler')
            ->where('kullanici_id', $userId)
            ->first();

        if (!$cart) {
            return redirect()->route('cart.index')
                ->with('error', 'Sepetiniz boş.');
        }

        $cartItems = DB::table('Sepet_Detaylari')
            ->join('Urunler', 'Sepet_Detaylari.urun_id', '=', 'Urunler.urun_id')
            ->where('Sepet_Detaylari.sepet_id', $cart->sepet_id)
            ->select(
                'Sepet_Detaylari.adet',
                'Urunler.urun_id',
                'Urunler.urun_adi',
                'Urunler.fiyat',
                'Urunler.stok_miktari'
            )
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Sepetiniz boş.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->fiyat * $item->adet;
        });

        $addresses = DB::table('Adresler')
            ->where('kullanici_id', $userId)
            ->get();

        return view('customer.checkout', compact(
            'cartItems',
            'total',
            'addresses'
        ));
    }

    public function place(Request $request)
    {
        $validated = $request->validate([
            'adres_id' => 'required|integer',
        ]);

        $userId = session('kullanici_id');

        $address = DB::table('Adresler')
            ->where('adres_id', $validated['adres_id'])
            ->where('kullanici_id', $userId)
            ->first();

        if (!$address) {
            return back()->with('error', 'Geçerli bir teslimat adresi seçiniz.');
        }

        try {
            $orderId = DB::transaction(function () use ($userId, $validated) {

                $cart = DB::table('Sepetler')
                    ->where('kullanici_id', $userId)
                    ->first();

                if (!$cart) {
                    throw ValidationException::withMessages([
                        'cart' => 'Sepetiniz bulunamadı.',
                    ]);
                }

                $items = DB::table('Sepet_Detaylari')
                    ->join('Urunler', 'Sepet_Detaylari.urun_id', '=', 'Urunler.urun_id')
                    ->where('Sepet_Detaylari.sepet_id', $cart->sepet_id)
                    ->select(
                        'Sepet_Detaylari.urun_id',
                        'Sepet_Detaylari.adet',
                        'Urunler.urun_adi',
                        'Urunler.fiyat',
                        'Urunler.stok_miktari'
                    )
                    ->lockForUpdate()
                    ->get();

                if ($items->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Sepetiniz boş.',
                    ]);
                }

                $total = 0;

                foreach ($items as $item) {
                    if ($item->adet > $item->stok_miktari) {
                        throw ValidationException::withMessages([
                            'cart' => $item->urun_adi . ' için yeterli stok bulunmuyor.',
                        ]);
                    }

                    $total += $item->fiyat * $item->adet;
                }

                $orderId = DB::table('Siparisler')->insertGetId([
                    'kullanici_id' => $userId,
                    'adres_id' => $validated['adres_id'],
                    'siparis_tarihi' => now(),
                    'durum' => 'Beklemede',
                    'toplam_tutar' => $total,
                ], 'siparis_id');

                foreach ($items as $item) {
                    DB::table('Siparis_Detaylari')->insert([
                        'siparis_id' => $orderId,
                        'urun_id' => $item->urun_id,
                        'adet' => $item->adet,
                        'birim_fiyat' => $item->fiyat,
                    ]);

                    DB::table('Urunler')
                        ->where('urun_id', $item->urun_id)
                        ->decrement('stok_miktari', $item->adet);
                }

                DB::table('Sepet_Detaylari')
                    ->where('sepet_id', $cart->sepet_id)
                    ->delete();

                return $orderId;
            });

            return redirect()
                ->route('orders.show', $orderId)
                ->with('success', 'Siparişiniz başarıyla oluşturuldu.');

        } catch (ValidationException $e) {
            throw $e;
        }
    }

    public function index()
    {
        $orders = DB::table('Siparisler')
            ->where('kullanici_id', session('kullanici_id'))
            ->orderByDesc('siparis_tarihi')
            ->get();

        return view('customer.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = DB::table('Siparisler')
            ->leftJoin('Adresler', 'Siparisler.adres_id', '=', 'Adresler.adres_id')
            ->where('Siparisler.siparis_id', $id)
            ->where('Siparisler.kullanici_id', session('kullanici_id'))
            ->select(
                'Siparisler.*',
                'Adresler.adres_basligi',
                'Adresler.il',
                'Adresler.ilce',
                'Adresler.acik_adres'
            )
            ->first();

        if (!$order) {
            abort(404, 'Sipariş bulunamadı.');
        }

        $details = DB::table('Siparis_Detaylari')
            ->join('Urunler', 'Siparis_Detaylari.urun_id', '=', 'Urunler.urun_id')
            ->where('Siparis_Detaylari.siparis_id', $id)
            ->select(
                'Siparis_Detaylari.*',
                'Urunler.urun_adi'
            )
            ->get();

        return view('customer.orders.show', compact(
            'order',
            'details'
        ));
    }
}
