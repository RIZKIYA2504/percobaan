<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'barangkeluar'; // Nama tabel
    protected $primaryKey = 'id'; // Primary key
    public $timestamps = false; // Jika tidak menggunakan created_at & updated_at

    protected $fillable = [
        'kode',  
        'nama_barang',   
        'merek',   
        'stok',
        'tanggal_keluar',
    ];
}
