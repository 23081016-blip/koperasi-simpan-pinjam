@extends('layouts.app')
@section('title', 'Data Angsuran')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Angsuran</h4>
    <a href="{{ route('angsuran.create') }}" class="btn btn-primary">Tambah Angsuran</a>
</div>
<table class="table table-striped">
    <thead><tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Jumlah Bayar</th><th>Pinjaman</th><th>Aksi</th></tr></thead>
    <tbody>
        @foreach($angsurans as $angsuran)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $angsuran->tanggal_bayar->format('d/m/Y') }}</td>
            <td>{{ $angsuran->anggota->nama }}</td>
            <td>Rp {{ number_format($angsuran->jumlah_bayar) }}</td>
            <td>{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</td>
            <td>
                <a href="{{ route('angsuran.show', $angsuran) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('angsuran.edit', $angsuran) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('angsuran.destroy', $angsuran) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $angsurans->links() }}
@endsection