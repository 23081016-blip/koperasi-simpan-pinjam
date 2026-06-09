<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Anggota;
use App\Models\Pinjaman;
use Illuminate\Http\Request;

class AngsuranController extends Controller
{
    public function index()
    {
        $angsurans = Angsuran::with(['anggota', 'pinjaman'])->latest()->paginate(10);
        return view('angsuran.index', compact('angsurans'));
    }

    public function create()
    {
        $anggotas = Anggota::orderBy('nama')->get();
        $pinjamans = Pinjaman::with('anggota')->orderBy('id', 'desc')->get();
        return view('angsuran.create', compact('anggotas', 'pinjamans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_bayar' => 'required|date',
            'anggota_id' => 'required|exists:anggotas,id_anggota',
            'jumlah_bayar' => 'required|numeric|min:0',
            'pinjaman_id' => 'required|exists:pinjamans,id',
        ]);

        Angsuran::create($validated);
        return redirect()->route('angsuran.index')->with('success', 'Angsuran berhasil ditambahkan.');
    }

    public function show(Angsuran $angsuran)
    {
        return view('angsuran.show', compact('angsuran'));
    }

    public function edit(Angsuran $angsuran)
    {
        $anggotas = Anggota::orderBy('nama')->get();
        $pinjamans = Pinjaman::with('anggota')->orderBy('id', 'desc')->get();
        return view('angsuran.edit', compact('angsuran', 'anggotas', 'pinjamans'));
    }

    public function update(Request $request, Angsuran $angsuran)
    {
        $validated = $request->validate([
            'tanggal_bayar' => 'required|date',
            'anggota_id' => 'required|exists:anggotas,id_anggota',
            'jumlah_bayar' => 'required|numeric|min:0',
            'pinjaman_id' => 'required|exists:pinjamans,id',
        ]);

        $angsuran->update($validated);
        return redirect()->route('angsuran.index')->with('success', 'Angsuran berhasil diupdate.');
    }

    public function destroy(Angsuran $angsuran)
    {
        $angsuran->delete();
        return redirect()->route('angsuran.index')->with('success', 'Angsuran berhasil dihapus.');
    }
}