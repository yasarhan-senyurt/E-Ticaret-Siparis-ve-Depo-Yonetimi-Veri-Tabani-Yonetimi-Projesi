
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sepet extends Model
{
    protected $table = 'Sepetler';
    protected $primaryKey = 'sepet_id';
    public $timestamps = false;

    protected $fillable = [
        'kullanici_id',
        'olusturma_tarihi',
    ];

    public function kullanici()
    {
        return $this->belongsTo(Kullanici::class, 'kullanici_id');
    }

    public function detaylar()
    {
        return $this->hasMany(SepetDetay::class, 'sepet_id');
    }
}
