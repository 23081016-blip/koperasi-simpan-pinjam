@extends('layouts.app')
@section('title', 'Detail Anggota')
@section('content')
<h4>Detail Anggota</h4>
<div class="card">
    <div class="card-body">
        <p><strong>Nama:</strong> {{ $anggota->nama }}</p>
        <p><strong>Alamat:</strong> {{ $anggota->alamat }}</p>
        <p><strong>No Telepon:</strong> {{ $anggota->no_telepon }}</p>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection