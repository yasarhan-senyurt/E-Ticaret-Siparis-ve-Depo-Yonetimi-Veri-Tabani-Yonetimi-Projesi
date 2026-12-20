
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kullanici extends Model
{
    protected $table = 'Kullanicilar';
    protected $primaryKey = 'kullanici_id';
    public $timestamps = false;

    protected $fillable = [
        'ad',
        'soyad',
        'email',
        'sifre',
        'rol',
    ];

    protected $hidden = [
        'sifre',
    ];

    public function adresler()
    {
        return $this->hasMany(Adres::class, 'kullanici_id');
    }

    public function sepetler()
    {
        return $this->hasMany(Sepet::class, 'kullanici_id');
    }

    public function siparisler()
    {
        return $this->hasMany(Siparis::class, 'kullanici_id');
    }
}
