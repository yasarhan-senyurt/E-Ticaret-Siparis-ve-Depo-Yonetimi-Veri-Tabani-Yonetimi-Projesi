<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Urun extends Model
{
    protected $table = 'Urunler';
    protected $primaryKey = 'urun_id';
    public $timestamps = false;

    protected $fillable = [
        'kategori_id',
        'urun_adi',
        'aciklama',
        'fiyat',
        'stok_miktari',
        'satici_id',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function satici()
    {
        return $this->belongsTo(Kullanici::class, 'satici_id');
    }

    public function sepetDetaylari()
    {
        return $this->hasMany(SepetDetay::class, 'urun_id');
    }

    public function siparisDetaylari()
    {
        return $this->hasMany(SiparisDetay::class, 'urun_id');
    }
}
