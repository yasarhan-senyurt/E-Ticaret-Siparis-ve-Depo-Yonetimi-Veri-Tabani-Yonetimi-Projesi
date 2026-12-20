
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'Kategoriler';
    protected $primaryKey = 'kategori_id';
    public $timestamps = false;

    protected $fillable = [
        'kategori_adi',
        'aciklama',
    ];

    public function urunler()
    {
        return $this->hasMany(Urun::class, 'kategori_id');
    }
}
