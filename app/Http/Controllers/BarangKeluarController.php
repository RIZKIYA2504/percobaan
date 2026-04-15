<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\DataBarang;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    // Fungsi untuk menampilkan data barang keluar
    public function index()
    {
        $barangkeluar = BarangKeluar::all(); // Ambil semua data barang keluar
        return view('barangkeluar.index', compact('barangkeluar')); // Kirim data ke view
    }

    // Fungsi untuk menampilkan form tambah data
    public function create()
    {
        $barang = DataBarang::all();
    
        return view('barangkeluar.create',compact('barang'));
    }

    // Fungsi untuk menyimpan data barang keluar baru
    public function store(Request $request)
    
    {
        $kode_barang = $request->kode;
        $stok = $request->stok;
        $tanggal = $request->tanggal_keluar;
     
        $barang_keluar = DataBarang::where('kode_barang',$kode_barang)->first();
        
        $stokawal = $barang_keluar->stok_barang;
        $stok2 = $stokawal - $stok;
        $barang_keluar->stok_barang = $stok2;
       
        $barang_keluar->save();

        Barangkeluar::create([
            'kode'=>$kode_barang,
            'nama_barang'=>$barang_keluar->nama_barang,
            'merek'=>$barang_keluar->merek_barang,
            'stok'=>$stok2,
            'tanggal_keluar'=>$tanggal,
        ]);

        return redirect('/barangkeluar')->with('success', 'Data barang keluar berhasil ditambahkan!');
    }


    // Fungsi untuk menampilkan form edit data
    public function edit($id)
    {
        //$barangkeluar = BarangKeluar::findOrFail($id);
        //return view('barangkeluar.edit', compact('barangkeluar'));
    }

    // Fungsi untuk memperbarui data barang keluar
    public function update(Request $request, $id)
    {
        //
    }

    // Fungsi untuk menghapus data barang keluar
    public function destroy($id)
    {
        $barangkeluar = BarangKeluar::findOrFail($id);
        $barangkeluar->delete();

        return redirect()->route('barangkeluar.index')->with('success', 'Data barang keluar berhasil dihapus!');
    }
}