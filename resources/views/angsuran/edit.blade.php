@extends('layouts.app')
@section('title', 'Edit Angsuran')
@section('content')
<h4>Edit Angsuran</h4>
<form method="POST" action="{{ route('angsuran.update', $angsuran) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Tanggal Bayar</label>
        <input type="date" name="tanggal_bayar" class="form-control" value="{{ old('tanggal_bayar', $angsuran->tanggal_bayar->format('Y-m-d')) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Anggota</label>
        <select name="anggota_id" class="form-select" required>
            @foreach($anggotas as $anggota)
            <option value="{{ $anggota->id_anggota }}" {{ old('anggota_id', $angsuran->anggota_id) == $anggota->id_anggota ? 'selected' : '' }}>{{ $anggota->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Pinjaman</label>
        <select name="pinjaman_id" class="form-select" required>
            @foreach($pinjamans as $pinjaman)
            <option value="{{ $pinjaman->id }}" {{ old('pinjaman_id', $angsuran->pinjaman_id) == $pinjaman->id ? 'selected' : '' }}>{{ $pinjaman->anggota->nama }} - Rp {{ number_format($pinjaman->jumlah_pinjaman) }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Jumlah Bayar</label>
        <input type="number" name="jumlah_bayar" class="form-control" value="{{ old('jumlah_bayar', $angsuran->jumlah_bayar) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('angsuran.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection