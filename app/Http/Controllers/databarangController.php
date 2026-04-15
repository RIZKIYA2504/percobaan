<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DataBarang;

class databarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $databarang = DB::table('databarang')->get(); // Ambil semua data barang

    $suplier = DB::table('databarang')
        ->leftJoin('suplier', function ($join) {
            $join->on('databarang.nama_supplier', '=', 'suplier.nama_supplier');
        })
        ->select('databarang.*', 'suplier.nama_supplier as nama_supplier')
        ->get();

    return view('databarang.databarang', [
        'judul' => 'Table Data Barang',
        'databarang' => $databarang, // Kirim ke view
        'suplier' => $suplier,
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $suplier = DB::table('suplier')->get(); // Pastikan tabel dan modelnya benar
        
        return view('databarang.form', compact('suplier'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $databarang = DB::table('databarang')
        
        ->get();
    

        // Validasi input
        // $request->validate([
        //     'nama_barang' => 'required|string|max:255',
        //     'kode_barang' => 'required|string|max:50|unique:databarang,kode_barang',
        //     'merek_barang' => 'required|string|max:100',
        //     'stok_barang' => 'required|integer|min:0',
        //     'harga_barang' => 'required|string|max:220',
        //     'deskripsi_barang' => 'nullable|string',
        // ]);

        // Simpan data ke database
        // DB::table('databarang')->insert($request->only([
        //     'nama_barang',
        //     'kode_barang',
        //     'merek_barang',
        //     'stok_barang',
        //     'harga_barang',
        //     'deskripsi_barang',
        // ]));
        
        DataBarang::create([
            'kode_barang' => $request->kode_barang, // Pastikan ini bukan NULL
            'merek_barang' => $request->merek_barang,
            'stok_barang' => $request->stok_barang,
            'harga_barang' => $request->harga_barang,
            'nama_barang' => $request->nama_barang,
            'nama_supplier' => $request->nama_supplier,
        ]);
        

        

        return redirect()->route('databarang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $databarang = DB::table('databarang')
        
        ->get();
    

        $rec = DB::table('databarang')->where('id_barang', $id)->first();
        
        $suplier = DB::table('suplier')->get();

        if (!$rec) {
            return redirect()->route('databarang.index')->with('error', 'Data barang tidak ditemukan.');
        }

        return view('databarang.edit', [
            'judul' => 'Edit databarang',
            'suplier'=> $suplier,

            'rec' => $rec
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $databarang = DB::table('databarang')->get();

        $data = DataBarang::findOrFail($id);
        $data ->nama_barang = Request()->nama_barang;
        $data ->kode_barang = Request()->kode_barang;
        $data ->merek_barang = Request()->merek_barang;
        $data ->harga_barang = Request()->harga_barang;
        $data ->nama_supplier = Request()->nama_supplier;
        $data->save();
    
        // Validasi input
        // $request->validate([
        //     // 'suplier' => 'required|string|max:100',
        //     'nama_barang' => 'required|string|max:255',
        //     'kode_barang' => "required|string|max:50|unique:databarang,kode_barang,{$id},id_barang",
        //     'merek_barang' => 'required|string|max:100',
        //     'stok_barang' => 'required|integer|min:0',
        //     'harga_barang' => 'required|integer|max:11',
        //     // 'deskripsi_barang' => 'nullable|string',
        // ]);

        // Update data ke database
        // DB::table('databarang')->where('id_barang', $id)->update($request->only([
        //     // 'suplier',
        //     'nama_barang',
        //     'kode_barang',
        //     'merek_barang',
        //     'stok_barang',
        //     'harga_barang',
        //     'nama_supplier',
        //     //'deskripsi_barang',
        // ]));

        return redirect()->route('databarang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rec = DB::table('databarang')->where('id_barang', $id)->first();

        if (!$rec) {
            return redirect()->route('databarang.index')->with('error', 'Data barang tidak ditemukan.');
        }

        DB::table('databarang')->where('id_barang', $id)->delete();

        return redirect()->route('databarang.index')->with('success', 'Data barang berhasil dihapus.');
    }
}
