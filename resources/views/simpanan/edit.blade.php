@extends('layouts.app')
@section('title', 'Edit Simpanan')
@section('content')
<h4>Edit Simpanan</h4>
<form method="POST" action="{{ route('simpanan.update', $simpanan) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $simpanan->tanggal->format('Y-m-d')) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Anggota</label>
        <select name="anggota_id" class="form-select" required>
            @foreach($anggotas as $anggota)
            <option value="{{ $anggota->id_anggota }}" {{ old('anggota_id', $simpanan->anggota_id) == $anggota->id_anggota ? 'selected' : '' }}>{{ $anggota->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Jenis Simpanan</label>
        <input type="text" name="jenis_simpanan" class="form-control" value="{{ old('jenis_simpanan', $simpanan->jenis_simpanan) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $simpanan->jumlah) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('simpanan.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection