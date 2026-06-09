@extends('layouts.app')
@section('title', 'Tambah Angsuran')
@section('content')
<h4>Tambah Angsuran</h4>
<form method="POST" action="{{ route('angsuran.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Tanggal Bayar</label>
        <input type="date" name="tanggal_bayar" class="form-control" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required>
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
        <label class="form-label">Pinjaman</label>
        <select name="pinjaman_id" class="form-select" required>
            <option value="">Pilih Pinjaman</option>
            @foreach($pinjamans as $pinjaman)
            <option value="{{ $pinjaman->id }}" {{ old('pinjaman_id') == $pinjaman->id ? 'selected' : '' }}>{{ $pinjaman->anggota->nama }} - Rp {{ number_format($pinjaman->jumlah_pinjaman) }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Jumlah Bayar</label>
        <input type="number" name="jumlah_bayar" class="form-control" value="{{ old('jumlah_bayar') }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('angsuran.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection