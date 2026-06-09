<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::count();
        $totalSimpanan = Simpanan::sum('jumlah');
        $totalPinjaman = Pinjaman::sum('jumlah_pinjaman');
        $totalAngsuran = Angsuran::sum('jumlah_bayar');

        $simpananBulanan = Simpanan::selectRaw('SUM(jumlah) as total, MONTH(tanggal) as bulan')
            ->whereYear('tanggal', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $pinjamanBulanan = Pinjaman::selectRaw('SUM(jumlah_pinjaman) as total, MONTH(tanggal_pinjaman) as bulan')
            ->whereYear('tanggal_pinjaman', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('dashboard', compact(
            'totalAnggota',
            'totalSimpanan',
            'totalPinjaman',
            'totalAngsuran',
            'simpananBulanan',
            'pinjamanBulanan'
        ));
    }
}