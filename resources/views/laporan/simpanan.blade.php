<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Simpanan</title></head>
<body>
    <h2>Laporan Data Simpanan</h2>
    <table border="1" width="100%" cellpadding="5">
        <thead><tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Jenis</th><th>Jumlah</th></tr></thead>
        <tbody>
            @foreach($simpanans as $simpanan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $simpanan->tanggal->format('d/m/Y') }}</td>
                <td>{{ $simpanan->anggota->nama }}</td>
                <td>{{ $simpanan->jenis_simpanan }}</td>
                <td>Rp {{ number_format($simpanan->jumlah) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>