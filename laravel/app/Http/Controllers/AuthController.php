<?php

namespace App\Http\Controllers;

use App\Models\Kullanici;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showCustomerLogin()
    {
        return view('auth.customer-login');
    }

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function customerLogin(Request $request)
    {
        return $this->authenticate($request, 'musteri');
    }

    public function adminLogin(Request $request)
    {
        return $this->authenticate($request, 'admin');
    }

    private function authenticate(Request $request, string $expectedRole)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $kullanici = Kullanici::where('email', $request->email)->first();

        if (
            !$kullanici ||
            !Hash::check($request->password, $kullanici->sifre)
        ) {
            return back()
                ->withErrors(['email' => 'E-posta veya şifre hatalı.'])
                ->onlyInput('email');
        }

        if ($kullanici->rol !== $expectedRole) {
            $mesaj = $expectedRole === 'admin'
                ? 'Bu hesap bir satıcı hesabı değil.'
                : 'Bu hesap bir müşteri hesabı değil.';

            return back()
                ->withErrors(['email' => $mesaj])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $request->session()->put([
            'kullanici_id' => $kullanici->kullanici_id,
            'kullanici_adi' => $kullanici->ad . ' ' . $kullanici->soyad,
            'kullanici_rol' => $kullanici->rol,
        ]);

        if ($expectedRole === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'ad' => 'required|string|max:50',
            'soyad' => 'required|string|max:50',
            'email' => 'required|email|max:100|unique:Kullanicilar,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $kullanici = Kullanici::create([
            'ad' => $validated['ad'],
            'soyad' => $validated['soyad'],
            'email' => $validated['email'],
            'sifre' => Hash::make($validated['password']),
            'rol' => 'musteri',
        ]);

        $request->session()->regenerate();

        $request->session()->put([
            'kullanici_id' => $kullanici->kullanici_id,
            'kullanici_adi' => $kullanici->ad . ' ' . $kullanici->soyad,
            'kullanici_rol' => $kullanici->rol,
        ]);

        return redirect()->route('home');
    }

    public function showAdminRegister()
    {
        return view('auth.admin-register');
    }

    public function adminRegister(Request $request)
    {
        $validated = $request->validate([
            'ad' => 'required|string|max:50',
            'soyad' => 'required|string|max:50',
            'email' => 'required|email|max:100|unique:Kullanicilar,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $kullanici = Kullanici::create([
            'ad' => $validated['ad'],
            'soyad' => $validated['soyad'],
            'email' => $validated['email'],
            'sifre' => Hash::make($validated['password']),
            'rol' => 'admin',
        ]);

        $request->session()->regenerate();

        $request->session()->put([
            'kullanici_id' => $kullanici->kullanici_id,
            'kullanici_adi' => $kullanici->ad . ' ' . $kullanici->soyad,
            'kullanici_rol' => $kullanici->rol,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Satıcı hesabınız başarıyla oluşturuldu.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('role.select')
            ->with('success', 'Başarıyla çıkış yaptınız.');
    }
}
