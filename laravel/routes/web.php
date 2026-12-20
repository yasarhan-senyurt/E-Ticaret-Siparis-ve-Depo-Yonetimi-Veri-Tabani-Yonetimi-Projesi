<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\UrunController;
use App\Http\Controllers\Admin\SiparisController;
use App\Http\Controllers\Customer\StoreController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\AddressController;
use App\Http\Controllers\Customer\OrderController;

// Ana giriş seçimi
Route::view('/', 'auth.role')->name('role.select');

Route::get('/giris', function () {
    return redirect()->route('role.select');
})->name('login');

// Müşteri giriş
Route::get('/giris/musteri', [AuthController::class, 'showCustomerLogin'])
    ->name('login.customer');

Route::post('/giris/musteri', [AuthController::class, 'customerLogin'])
    ->name('login.customer.post');

// Satıcı giriş
Route::get('/giris/yonetici', [AuthController::class, 'showAdminLogin'])
    ->name('login.admin');

Route::post('/giris/yonetici', [AuthController::class, 'adminLogin'])
    ->name('login.admin.post');

// Müşteri kayıt
Route::get('/kayit', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/kayit', [AuthController::class, 'register'])
    ->name('register.post');

// Satıcı kayıt
Route::get('/kayit/yonetici', [AuthController::class, 'showAdminRegister'])
    ->name('register.admin');

Route::post('/kayit/yonetici', [AuthController::class, 'adminRegister'])
    ->name('register.admin.post');

// Çıkış
Route::post('/cikis', [AuthController::class, 'logout'])
    ->name('logout');

// Satıcı yönetim paneli
Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('kategoriler', KategoriController::class)
            ->except(['show']);

        Route::resource('urunler', UrunController::class)
            ->except(['show']);

        Route::get('/siparisler', [SiparisController::class, 'index'])
            ->name('siparisler.index');

        Route::get('/siparisler/{id}', [SiparisController::class, 'show'])
            ->name('siparisler.show');

        Route::patch('/siparisler/{id}/durum', [SiparisController::class, 'updateStatus'])
            ->name('siparisler.durum');
    });

// Müşteri işlemleri
Route::middleware('customer')->group(function () {

    Route::get('/magaza', [StoreController::class, 'index'])
        ->name('home');

    Route::get('/urun/{id}', [StoreController::class, 'show'])
        ->name('customer.product');

    Route::get('/sepet', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/sepet/ekle/{id}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::patch('/sepet/guncelle/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/sepet/sil/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::get('/adreslerim', [AddressController::class, 'index'])
        ->name('addresses.index');

    Route::get('/adres-ekle', [AddressController::class, 'create'])
        ->name('addresses.create');

    Route::post('/adres-ekle', [AddressController::class, 'store'])
        ->name('addresses.store');

    Route::get('/adres-duzenle/{id}', [AddressController::class, 'edit'])
        ->name('addresses.edit');

    Route::put('/adres-duzenle/{id}', [AddressController::class, 'update'])
        ->name('addresses.update');

    Route::delete('/adres-sil/{id}', [AddressController::class, 'destroy'])
        ->name('addresses.destroy');

    Route::get('/odeme', [OrderController::class, 'checkout'])
        ->name('orders.checkout');

    Route::post('/siparis-olustur', [OrderController::class, 'place'])
        ->name('orders.place');

    Route::get('/siparislerim', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/siparislerim/{id}', [OrderController::class, 'show'])
        ->name('orders.show');
});
