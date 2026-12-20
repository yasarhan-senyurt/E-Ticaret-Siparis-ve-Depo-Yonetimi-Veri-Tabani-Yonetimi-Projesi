<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = DB::table('Adresler')
            ->where('kullanici_id', session('kullanici_id'))
            ->orderByDesc('adres_id')
            ->get();

        return view('customer.addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('customer.addresses.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'adres_basligi' => 'required|string|max:100',
            'il' => 'required|string|max:50',
            'ilce' => 'required|string|max:50',
            'acik_adres' => 'required|string|max:500',
        ]);

        DB::table('Adresler')->insert([
            'kullanici_id' => session('kullanici_id'),
            'adres_basligi' => $validated['adres_basligi'],
            'il' => $validated['il'],
            'ilce' => $validated['ilce'],
            'acik_adres' => $validated['acik_adres'],
        ]);

        return redirect()->route('addresses.index')
            ->with('success', 'Adres başarıyla eklendi.');
    }

    public function edit($id)
    {
        $address = DB::table('Adresler')
            ->where('adres_id', $id)
            ->where('kullanici_id', session('kullanici_id'))
            ->first();

        if (!$address) {
            abort(404, 'Adres bulunamadı.');
        }

        return view('customer.addresses.form', compact('address'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'adres_basligi' => 'required|string|max:100',
            'il' => 'required|string|max:50',
            'ilce' => 'required|string|max:50',
            'acik_adres' => 'required|string|max:500',
        ]);

        $updated = DB::table('Adresler')
            ->where('adres_id', $id)
            ->where('kullanici_id', session('kullanici_id'))
            ->update([
                'adres_basligi' => $validated['adres_basligi'],
                'il' => $validated['il'],
                'ilce' => $validated['ilce'],
                'acik_adres' => $validated['acik_adres'],
            ]);

        if (!$updated) {
            $exists = DB::table('Adresler')
                ->where('adres_id', $id)
                ->where('kullanici_id', session('kullanici_id'))
                ->exists();

            if (!$exists) {
                abort(404, 'Adres bulunamadı.');
            }
        }

        return redirect()->route('addresses.index')
            ->with('success', 'Adres başarıyla güncellendi.');
    }

    public function destroy($id)
    {
        $deleted = DB::table('Adresler')
            ->where('adres_id', $id)
            ->where('kullanici_id', session('kullanici_id'))
            ->delete();

        if (!$deleted) {
            abort(404, 'Adres bulunamadı.');
        }

        return redirect()->route('addresses.index')
            ->with('success', 'Adres başarıyla silindi.');
    }
}
