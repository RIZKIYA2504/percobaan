<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataBarang extends Model
{
    protected $table = 'databarang'; // Nama tabel
    protected $primaryKey = 'id_barang'; // Primary key
    // public $timestamps = false; // Jika tidak menggunakan created_at & updated_at

    protected $fillable = [
        'kode_barang',
        'merek_barang',
        'stok_barang',
        'harga_barang',
        'nama_barang',
        'nama_supplier',
        'gambar_barang',
    ];

    public function getGambarUrlAttribute()
    {
        return $this->gambar_barang ? asset('storage/' . $this->gambar_barang) : asset('images/default.png');
    }
}
