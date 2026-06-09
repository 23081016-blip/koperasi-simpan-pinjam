@extends('layouts.app')
@section('title', 'Detail Pinjaman')
@section('content')
<h4>Detail Pinjaman</h4>
<div class="card">
    <div class="card-body">
        <p><strong>Tanggal:</strong> {{ $pinjaman->tanggal_pinjaman->format('d/m/Y') }}</p>
        <p><strong>Anggota:</strong> {{ $pinjaman->anggota->nama }}</p>
        <p><strong>Jumlah:</strong> Rp {{ number_format($pinjaman->jumlah_pinjaman) }}</p>
        <p><strong>Lama Angsuran:</strong> {{ $pinjaman->lama_angsuran }} bulan</p>
        <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection