<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komponen extends Model
{
    use HasFactory;

    protected $table = 'komponen';

    protected $fillable = [
        'nama_komponen',
        'kategori',
        'harga',
        'stok_terkini',
    ];
    /**
     * TAMBAHKAN METHOD INI
     * Mendefinisikan relasi "one-to-many" ke model Pembelian.
     * Satu komponen bisa memiliki banyak catatan pembelian.
     */
    // PERBAIKAN (sesuaikan 'id_komponen' dengan nama kolom Anda yang sebenarnya)
    public function pembelians()
    {
        return $this->hasMany(Pembelian::class, 'id_komponen');
    }

    public function penjualans()
    {
        // Lakukan hal yang sama untuk relasi penjualans,
        // karena kemungkinan besar nama kolomnya juga sama.
        return $this->hasMany(Penjualan::class, 'id_komponen');
    }
}