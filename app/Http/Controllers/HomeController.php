<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
          $rec = [
        'barangmasuk' => DB::table('barangmasuk')->count(),
        'barangkeluar' => DB::table('barangkeluar')->count(),
    ];

    return view('dashboard', compact('rec'));
    }

    public function create()
    {

    }

    public function store(Request $request)
    {

    }

    public function edit($id)
    {

    }

    public function update(Request $request, $id)
    {

    }

    public function destroy($id)
    {

    }
}