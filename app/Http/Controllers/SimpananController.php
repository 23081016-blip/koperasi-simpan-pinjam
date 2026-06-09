<?php

namespace App\Http\Controllers;

use App\Models\Simpanan;
use App\Models\Anggota;
use Illuminate\Http\Request;

class SimpananController extends Controller
{
    public function index()
    {
        $simpanans = Simpanan::with('anggota')->latest()->paginate(10);
        return view('simpanan.index', compact('simpanans'));
    }

    public function create()
    {
        $anggotas = Anggota::orderBy('nama')->get();
        return view('simpanan.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'anggota_id' => 'required|exists:anggotas,id_anggota',
            'jenis_simpanan' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
        ]);

        Simpanan::create($validated);
        return redirect()->route('simpanan.index')->with('success', 'Simpanan berhasil ditambahkan.');
    }

    public function show(Simpanan $simpanan)
    {
        return view('simpanan.show', compact('simpanan'));
    }

    public function edit(Simpanan $simpanan)
    {
        $anggotas = Anggota::orderBy('nama')->get();
        return view('simpanan.edit', compact('simpanan', 'anggotas'));
    }

    public function update(Request $request, Simpanan $simpanan)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'anggota_id' => 'required|exists:anggotas,id_anggota',
            'jenis_simpanan' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
        ]);

        $simpanan->update($validated);
        return redirect()->route('simpanan.index')->with('success', 'Simpanan berhasil diupdate.');
    }

    public function destroy(Simpanan $simpanan)
    {
        $simpanan->delete();
        return redirect()->route('simpanan.index')->with('success', 'Simpanan berhasil dihapus.');
    }
}