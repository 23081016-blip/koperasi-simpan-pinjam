@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('content')
<h4>Edit Anggota</h4>
<form method="POST" action="{{ route('anggota.update', $anggota) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $anggota->nama) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" required>{{ old('alamat', $anggota->alamat) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">No Telepon</label>
        <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon', $anggota->no_telepon) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection