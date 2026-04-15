<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembeliController extends Controller
{
    /**
     * Menampilkan daftar data pembeli.
     */
    public function index()
    {
        $databarang = DB::table('pembeli')
            ->leftJoin('databarang', function ($join) {
                $join->on('pembeli.kode', '=', 'databarang.kode_barang');
            })
            ->select('pembeli.*', 'databarang.nama_barang as nama_databarang')
            ->get();

        return view('pembeli.tampilan', [
            'judul' => 'Daftar Pembeli',
            'databarang' => $databarang,
        ]);
    }

    /**
     * Menampilkan form tambah data pembeli.
     */
    public function create()
    {
        $databarang = DB::table('databarang')->get();

        return view('pembeli.form', [
            'judul' => 'Tambah Data Servis',
            'databarang' => $databarang,
        ]);
    }

    /**
     * Menyimpan data pembeli baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'kode' => 'required|array', // Pastikan ini array
            'nama' => 'required|string|max:255',
            'hp' => 'required|string|max:15',
            'tanggal_servis' => 'required|date',
        ]);

        // Simpan data ke database
        DB::table('pembeli')->insert([
            'kode' => json_encode($request->kode), // Simpan kode dalam JSON
            'nama' => $request->nama,
            'hp' => $request->hp,
            'tanggal_servis' => $request->tanggal_servis,
        ]);

        return redirect()->route('pembeli.index');
    }

    /**
     * Menampilkan form edit pembeli.
     */
    public function edit(string $id)
    {
        $rec = DB::table('pembeli')->where('id', $id)->first();
        $databarang = DB::table('databarang')->get();

        if (!$rec) {
            return redirect()->route('pembeli.index')->with('error', 'Data tidak ditemukan');
        }

        return view('pembeli.edit', [
            'judul' => 'Edit Pembeli',
            'databarang' => $databarang,
            'rec' => $rec,
        ]);
    }

    /**
     * Memperbarui data pembeli yang sudah ada.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'kode' => 'required|array',
            'nama' => 'required|string|max:255',
            'hp' => 'required|string|max:15',
            'tanggal_servis' => 'required|date',
        ]);

        // Update data di database
        DB::table('pembeli')->where('id', $id)->update([
            'kode' => json_encode($request->kode),
            'nama' => $request->nama,
            'hp' => $request->hp,
            'tanggal_servis' => $request->tanggal_servis,
        ]);

        return redirect()->route('pembeli.index');
    }

    /**
     * Menghapus data pembeli.
     */
    public function destroy(string $id)
    {
        $rec = DB::table('pembeli')->where('id', $id)->first();

        if (!$rec) {
            return redirect()->route('pembeli.index')->with('error', 'Data tidak ditemukan');
        }

        DB::table('pembeli')->where('id', $id)->delete();

        return redirect()->route('pembeli.index')->with('success', 'Data berhasil dihapus');
    }
}
