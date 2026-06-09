<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function anggota()
    {
        $anggotas = Anggota::latest()->get();
        $pdf = Pdf::loadView('laporan.anggota', compact('anggotas'));
        return $pdf->download('laporan-anggota.pdf');
    }

    public function simpanan()
    {
        $simpanans = Simpanan::with('anggota')->latest()->get();
        $pdf = Pdf::loadView('laporan.simpanan', compact('simpanans'));
        return $pdf->download('laporan-simpanan.pdf');
    }

    public function pinjaman()
    {
        $pinjamans = Pinjaman::with('anggota')->latest()->get();
        $pdf = Pdf::loadView('laporan.pinjaman', compact('pinjamans'));
        return $pdf->download('laporan-pinjaman.pdf');
    }

    public function angsuran()
    {
        $angsurans = Angsuran::with(['anggota', 'pinjaman'])->latest()->get();
        $pdf = Pdf::loadView('laporan.angsuran', compact('angsurans'));
        return $pdf->download('laporan-angsuran.pdf');
    }
}