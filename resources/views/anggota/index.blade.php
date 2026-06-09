@extends('layouts.app')
@section('title', 'Data Anggota')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Anggota</h4>
    <a href="{{ route('anggota.create') }}" class="btn btn-primary">Tambah Anggota</a>
</div>
<form method="GET" class="mb-3">
    <div class="input-group" style="max-width: 300px;">
        <input type="text" name="search" class="form-control" placeholder="Cari nama/no telepon..." value="{{ $search ?? '' }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>
<table class="table table-striped">
    <thead><tr><th>No</th><th>Nama</th><th>Alamat</th><th>No Telepon</th><th>Aksi</th></tr></thead>
    <tbody>
        @foreach($anggotas as $anggota)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $anggota->nama }}</td>
            <td>{{ $anggota->alamat }}</td>
            <td>{{ $anggota->no_telepon }}</td>
            <td>
                <a href="{{ route('anggota.show', $anggota) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('anggota.edit', $anggota) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('anggota.destroy', $anggota) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $anggotas->links() }}
@endsection