<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category;
use App\Models\item;
use App\Models\transaction;


class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalKategori = category::count();
        $totalItem = item::count();
        $totalTransaksi = transaction::count();
        $totalPendapatan = transaction::sum('total');
        $stokMenipis = item::where('stock' ,'<=', 10)->orderBy('stock')->get();

        return view('dashboard', compact('totalKategori', 'totalItem', 'totalTransaksi', 'totalPendapatan', 'stokMenipis'
        ));
    }
}
