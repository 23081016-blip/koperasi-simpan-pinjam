@extends('layouts.app')
@section('title', 'Data Simpanan')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Simpanan</h4>
    <a href="{{ route('simpanan.create') }}" class="btn btn-primary">Tambah Simpanan</a>
</div>
<table class="table table-striped">
    <thead><tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Jenis</th><th>Jumlah</th><th>Aksi</th></tr></thead>
    <tbody>
        @foreach($simpanans as $simpanan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $simpanan->tanggal->format('d/m/Y') }}</td>
            <td>{{ $simpanan->anggota->nama }}</td>
            <td>{{ $simpanan->jenis_simpanan }}</td>
            <td>Rp {{ number_format($simpanan->jumlah) }}</td>
            <td>
                <a href="{{ route('simpanan.show', $simpanan) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('simpanan.edit', $simpanan) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('simpanan.destroy', $simpanan) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $simpanans->links() }}
@endsection