<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Pinjaman</title></head>
<body>
    <h2>Laporan Data Pinjaman</h2>
    <table border="1" width="100%" cellpadding="5">
        <thead><tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Jumlah</th><th>Lama Angsuran</th></tr></thead>
        <tbody>
            @foreach($pinjamans as $pinjaman)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pinjaman->tanggal_pinjaman->format('d/m/Y') }}</td>
                <td>{{ $pinjaman->anggota->nama }}</td>
                <td>Rp {{ number_format($pinjaman->jumlah_pinjaman) }}</td>
                <td>{{ $pinjaman->lama_angsuran }} bulan</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>