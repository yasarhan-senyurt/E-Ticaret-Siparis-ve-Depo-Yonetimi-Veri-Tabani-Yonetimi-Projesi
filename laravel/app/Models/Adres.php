
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adres extends Model
{
    protected $table = 'Adresler';
    protected $primaryKey = 'adres_id';
    public $timestamps = false;

    protected $fillable = [
        'kullanici_id',
        'adres_basligi',
        'il',
        'ilce',
        'acik_adres',
    ];

    public function kullanici()
    {
        return $this->belongsTo(Kullanici::class, 'kullanici_id');
    }

    public function siparisler()
    {
        return $this->hasMany(Siparis::class, 'adres_id');
    }
}
