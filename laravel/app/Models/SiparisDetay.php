
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiparisDetay extends Model
{
    protected $table = 'Siparis_Detaylari';
    protected $primaryKey = 'siparis_detay_id';
    public $timestamps = false;

    protected $fillable = [
        'siparis_id',
        'urun_id',
        'adet',
        'birim_fiyat',
    ];

    public function siparis()
    {
        return $this->belongsTo(Siparis::class, 'siparis_id');
    }

    public function urun()
    {
        return $this->belongsTo(Urun::class, 'urun_id');
    }
}
