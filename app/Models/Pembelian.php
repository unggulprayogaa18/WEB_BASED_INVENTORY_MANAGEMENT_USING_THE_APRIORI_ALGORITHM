<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $table = 'pembelians'; 
    protected $primaryKey = 'id_pembelian'; 
   public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'tanggal_pembelian',
        'id_komponen',
        'jumlah_dibeli',
        'harga_per_unit',
        'foto',
    ];

    public function komponen()
    {
        return $this->belongsTo(Komponen::class, 'id_komponen', 'id');
    }


}