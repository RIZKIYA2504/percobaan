<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $rec = [
        'barangmasuk' => DB::table('barangmasuk')->count(),
        'barangkeluar' => DB::table('barangkeluar')->count(),
        'databarang' => DB::table('databarang')->count(),
        'dataservis' => DB::table('pembeli')->count(),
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