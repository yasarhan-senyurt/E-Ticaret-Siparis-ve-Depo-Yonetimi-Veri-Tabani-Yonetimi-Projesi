
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SepetDetay extends Model
{
    protected $table = 'Sepet_Detaylari';
    protected $primaryKey = 'sepet_detay_id';
    public $timestamps = false;

    protected $fillable = [
        'sepet_id',
        'urun_id',
        'adet',
    ];

    public function sepet()
    {
        return $this->belongsTo(Sepet::class, 'sepet_id');
    }

    public function urun()
    {
        return $this->belongsTo(Urun::class, 'urun_id');
    }
}
