<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PinjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $pinjamans = Pinjaman::with('anggota')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('anggota', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);
        return view('pinjaman.index', compact('pinjamans', 'search'));
    }

    public function create()
    {
        $anggotas = Anggota::orderBy('nama')->get();
        return view('pinjaman.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pinjaman' => 'required|date',
            'anggota_id' => 'required|exists:anggotas,id_anggota',
            'jumlah_pinjaman' => 'required|numeric|min:0',
            'lama_angsuran' => 'required|integer|min:1',
        ]);

        Pinjaman::create($validated);
        return redirect()->route('pinjaman.index')->with('success', 'Pinjaman berhasil ditambahkan.');
    }

    public function show(Pinjaman $pinjaman)
    {
        return view('pinjaman.show', compact('pinjaman'));
    }

    public function edit(Pinjaman $pinjaman)
    {
        $anggotas = Anggota::orderBy('nama')->get();
        return view('pinjaman.edit', compact('pinjaman', 'anggotas'));
    }

    public function update(Request $request, Pinjaman $pinjaman)
    {
        $validated = $request->validate([
            'tanggal_pinjaman' => 'required|date',
            'anggota_id' => 'required|exists:anggotas,id_anggota',
            'jumlah_pinjaman' => 'required|numeric|min:0',
            'lama_angsuran' => 'required|integer|min:1',
        ]);

        $pinjaman->update($validated);
        return redirect()->route('pinjaman.index')->with('success', 'Pinjaman berhasil diupdate.');
    }

    public function destroy(Pinjaman $pinjaman)
    {
        $pinjaman->delete();
        return redirect()->route('pinjaman.index')->with('success', 'Pinjaman berhasil dihapus.');
    }
}