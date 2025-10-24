<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $barangRusak = Barang::where('kondisi', 'Rusak')->count();
        $barangHilang = Barang::where('kondisi', 'Hilang')->count();
        $barangDipinjam = Peminjaman::where('status', 'Dipinjam')->count();

        $barangTersedia = $totalBarang - $barangDipinjam;

        return view('dashboard.index', compact(
            'totalBarang',
            'barangRusak',
            'barangHilang',
            'barangDipinjam',
            'barangTersedia'
        ));
    }
}
