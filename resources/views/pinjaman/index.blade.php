@extends('layouts.app')
@section('title', 'Data Pinjaman')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Pinjaman</h4>
    <a href="{{ route('pinjaman.create') }}" class="btn btn-primary">Tambah Pinjaman</a>
</div>
<form method="GET" class="mb-3">
    <div class="input-group" style="max-width: 300px;">
        <input type="text" name="search" class="form-control" placeholder="Cari nama anggota..." value="{{ $search ?? '' }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>
<table class="table table-striped">
    <thead><tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Jumlah</th><th>Lama Angsuran</th><th>Aksi</th></tr></thead>
    <tbody>
        @foreach($pinjamans as $pinjaman)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $pinjaman->tanggal_pinjaman->format('d/m/Y') }}</td>
            <td>{{ $pinjaman->anggota->nama }}</td>
            <td>Rp {{ number_format($pinjaman->jumlah_pinjaman) }}</td>
            <td>{{ $pinjaman->lama_angsuran }} bulan</td>
            <td>
                <a href="{{ route('pinjaman.show', $pinjaman) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('pinjaman.edit', $pinjaman) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('pinjaman.destroy', $pinjaman) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $pinjamans->links() }}
@endsection