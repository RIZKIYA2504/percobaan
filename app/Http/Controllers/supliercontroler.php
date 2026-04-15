<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class supliercontroler extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('suplier.suplier')
        ->with('judul', 'Table suplier');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('suplier.form')
              ->with('judul', 'Tambah suplier');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $x = [
            'nama_supplier' => $request->nama_supplier,
           
            'nohp' => $request->nohp,
            'email' => $request->email,
            'alamat' => $request->alamat,

            // 'created_at' => $request->created_at,
            // 'updated_at' => $request->updated_at,

        ];

        DB::table('suplier')->insert($x);
        return redirect('suplier');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $rec = DB::table('suplier')
        ->where('id', $id)
        ->first();

        return view('suplier.edit')
        ->with('id', $id)
        ->with('rec', $rec)
        ->with('judul', 'Edit suplier');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $rec = DB::table('suplier')
        ->where('id', $id)
        ->first();

        return view('suplier.edit')
        ->with('id', $id)
        ->with('rec', $rec)
        ->with('judul', 'Edit suplier');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
     
        DB::table('suplier')
        ->where('id', $id)
        ->update([
            'nama_supplier' => $request->nama_supplier,
           
            'nohp' => $request->nohp,
            'email' => $request->email,
            'alamat' => $request->alamat,

            // 'created_at' => $request->created_at,
            // 'updated_at' => $request->updated_at,

        ]);
        return redirect('suplier');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('suplier')
        ->where('id', $id)
        ->delete();

        return redirect('suplier'); 
    }
}
