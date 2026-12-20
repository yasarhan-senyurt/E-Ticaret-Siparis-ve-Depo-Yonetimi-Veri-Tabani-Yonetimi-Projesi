
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siparis extends Model
{
    protected $table = 'Siparisler';
    protected $primaryKey = 'siparis_id';
    public $timestamps = false;

    protected $fillable = [
        'kullanici_id',
        'adres_id',
        'siparis_tarihi',
        'durum',
        'toplam_tutar',
    ];

    public function kullanici()
    {
        return $this->belongsTo(Kullanici::class, 'kullanici_id');
    }

    public function adres()
    {
        return $this->belongsTo(Adres::class, 'adres_id');
    }

    public function detaylar()
    {
        return $this->hasMany(SiparisDetay::class, 'siparis_id');
    }
}
