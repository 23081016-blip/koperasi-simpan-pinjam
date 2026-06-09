@extends('layouts.app')
@section('title', 'Detail Angsuran')
@section('content')
<h4>Detail Angsuran</h4>
<div class="card">
    <div class="card-body">
        <p><strong>Tanggal:</strong> {{ $angsuran->tanggal_bayar->format('d/m/Y') }}</p>
        <p><strong>Anggota:</strong> {{ $angsuran->anggota->nama }}</p>
        <p><strong>Jumlah Bayar:</strong> Rp {{ number_format($angsuran->jumlah_bayar) }}</p>
        <p><strong>Pinjaman:</strong> {{ $angsuran->pinjaman->anggota->nama ?? '-' }}</p>
        <a href="{{ route('angsuran.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection