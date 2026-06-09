@extends('layouts.app')
@section('title', 'Edit Pinjaman')
@section('content')
<h4>Edit Pinjaman</h4>
<form method="POST" action="{{ route('pinjaman.update', $pinjaman) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Tanggal Pinjaman</label>
        <input type="date" name="tanggal_pinjaman" class="form-control" value="{{ old('tanggal_pinjaman', $pinjaman->tanggal_pinjaman->format('Y-m-d')) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Anggota</label>
        <select name="anggota_id" class="form-select" required>
            @foreach($anggotas as $anggota)
            <option value="{{ $anggota->id_anggota }}" {{ old('anggota_id', $pinjaman->anggota_id) == $anggota->id_anggota ? 'selected' : '' }}>{{ $anggota->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Jumlah Pinjaman</label>
        <input type="number" name="jumlah_pinjaman" class="form-control" value="{{ old('jumlah_pinjaman', $pinjaman->jumlah_pinjaman) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Lama Angsuran (bulan)</label>
        <input type="number" name="lama_angsuran" class="form-control" value="{{ old('lama_angsuran', $pinjaman->lama_angsuran) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection