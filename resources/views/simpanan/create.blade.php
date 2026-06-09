@extends('layouts.app')
@section('title', 'Tambah Simpanan')
@section('content')
<h4>Tambah Simpanan</h4>
<form method="POST" action="{{ route('simpanan.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Anggota</label>
        <select name="anggota_id" class="form-select" required>
            <option value="">Pilih Anggota</option>
            @foreach($anggotas as $anggota)
            <option value="{{ $anggota->id_anggota }}" {{ old('anggota_id') == $anggota->id_anggota ? 'selected' : '' }}>{{ $anggota->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Jenis Simpanan</label>
        <input type="text" name="jenis_simpanan" class="form-control" value="{{ old('jenis_simpanan') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah') }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('simpanan.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection