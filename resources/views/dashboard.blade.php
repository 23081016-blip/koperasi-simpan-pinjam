@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5>Total Anggota</h5>
                <h3>{{ $totalAnggota }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5>Total Simpanan</h5>
                <h3>Rp {{ number_format($totalSimpanan) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5>Total Pinjaman</h5>
                <h3>Rp {{ number_format($totalPinjaman) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5>Total Angsuran</h5>
                <h3>Rp {{ number_format($totalAngsuran) }}</h3>
            </div>
        </div>
    </div>
</div>

<h4>Laporan PDF</h4>
<div class="list-group w-50">
    <a href="{{ route('laporan.anggota') }}" class="list-group-item">Laporan Anggota</a>
    <a href="{{ route('laporan.simpanan') }}" class="list-group-item">Laporan Simpanan</a>
    <a href="{{ route('laporan.pinjaman') }}" class="list-group-item">Laporan Pinjaman</a>
    <a href="{{ route('laporan.angsuran') }}" class="list-group-item">Laporan Angsuran</a>
</div>
@endsection