<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Angsuran</title></head>
<body>
    <h2>Laporan Data Angsuran</h2>
    <table border="1" width="100%" cellpadding="5">
        <thead><tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Jumlah Bayar</th><th>Pinjaman</th></tr></thead>
        <tbody>
            @foreach($angsurans as $angsuran)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $angsuran->tanggal_bayar->format('d/m/Y') }}</td>
                <td>{{ $angsuran->anggota->nama }}</td>
                <td>Rp {{ number_format($angsuran->jumlah_bayar) }}</td>
                <td>{{ $angsuran->pinjaman->jenis_simpanan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>