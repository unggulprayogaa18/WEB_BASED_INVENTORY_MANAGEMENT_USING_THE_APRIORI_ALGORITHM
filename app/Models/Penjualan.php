<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $primaryKey = 'idtransaksi';

    protected $fillable = [
        'tanggaltransaksi',
        'id_komponen',
        'jumlahterjual',
        'totalharga'
    ];
    protected $casts = [
        'tanggaltransaksi' => 'date', 
    ];
    public function komponen()
    {
        return $this->belongsTo(Komponen::class, 'id_komponen');
    }

}
