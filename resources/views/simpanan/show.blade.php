@extends('layouts.app')
@section('title', 'Detail Simpanan')
@section('content')
<h4>Detail Simpanan</h4>
<div class="card">
    <div class="card-body">
        <p><strong>Tanggal:</strong> {{ $simpanan->tanggal->format('d/m/Y') }}</p>
        <p><strong>Anggota:</strong> {{ $simpanan->anggota->nama }}</p>
        <p><strong>Jenis Simpanan:</strong> {{ $simpanan->jenis_simpanan }}</p>
        <p><strong>Jumlah:</strong> Rp {{ number_format($simpanan->jumlah) }}</p>
        <a href="{{ route('simpanan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection