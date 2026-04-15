<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\DataBarang;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    // Fungsi untuk menampilkan data barang keluar
    public function index()
    {
        $barangmasuk = BarangMasuk::all(); // Ambil semua data barang keluar
        return view('barangmasuk.index', compact('barangmasuk')); // Kirim data ke view
    }

    // Fungsi untuk menampilkan form tambah data
    public function create()
    {
        $barang = DataBarang::all();
        return view('barangmasuk.create', compact('barang'));
    }

    // Fungsi untuk menyimpan data barang keluar baru
    public function store(Request $request)
    {
        $kode_barang = $request->kode;
        $stok = $request->stok;
        $tanggal = $request->tanggal_masuk;
     
        $barang_masuk = DataBarang::where('kode_barang',$kode_barang)->first();
        
        $stokawal = $barang_masuk->stok_barang;
        $stok2 = $stokawal + $stok;
        $barang_masuk->stok_barang = $stok2;
       
        $barang_masuk->save();

        Barangmasuk::create([
            'kode'=>$kode_barang,
            'nama_barang'=>$barang_masuk->nama_barang,
            'merek'=>$barang_masuk->merek_barang,
            'stok'=>$stok,
            'tanggal_masuk'=>$tanggal,
        ]);

        return redirect('/barangmasuk')->with('success', 'Data barang masuk berhasil ditambahkan!');
    }

    // Fungsi untuk menampilkan form edit data
    public function edit($id)
    {
       // $barangmasuk = Barangmasuk::findOrFail($id);
        //return view('barangmasuk.edit', compact('barangmasuk'));
    }

    // Fungsi untuk memperbarui data barang keluar
    public function update(Request $request, $id)
    {
        //
    }

    // Fungsi untuk menghapus data barang keluar
    public function destroy($id)
    {
        $barangmasuk = Barangmasuk::findOrFail($id);
        $barangmasuk->delete();

        return redirect()->route('barangmasuk.index')->with('success', 'Data barang keluar berhasil dihapus!');
    }
}