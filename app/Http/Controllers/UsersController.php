<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('user.table')
        ->with('judul', 'Kelola Akun');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.tambah')
        ->with('judul', 'Tambah User');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi untuk memastikan email tidak duplikat
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required|string|max:255',
            'role' => 'required',
            'status' => 'required',
        ], [
            'email.unique' => 'Email sudah terpakai',  // Pesan khusus untuk duplikasi email
        ]);
        
        // Jika validasi berhasil, simpan data pengguna
        $x = [
            'nama' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status,
        ];
    
        DB::table('users')->insert($x);
    
        return redirect('user');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $rec = DB::table('users')
        ->where('id',$id)
        ->first();

        return view('user.edit')
        ->with('id',$id)
        ->with('rec',$rec)
        ->with('judul','From Edit User');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $rec = DB::table('users')
        ->where('id',$id)
        ->first();

        return view('user.edit')
        ->with('id',$id)
        ->with('rec',$rec)
        ->with('judul','From Edit User');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Cek apakah email sudah ada di database selain untuk pengguna yang sedang diupdate
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'nama' => 'required|string|max:255',
            'role' => 'required',
            'status' => 'required',
        ], [
            'email.unique' => 'Email sudah terpakai',  // Pesan khusus untuk duplikasi email
        ]);
        
        // Update data pengguna jika validasi berhasil
        DB::table('users')
            ->where('id', $id)
            ->update([
                'nama' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'status' => $request->status,
            ]);

        return redirect('user');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('users')
        ->where('id',$id)
        ->delete();

        return redirect('user');
    }
}
