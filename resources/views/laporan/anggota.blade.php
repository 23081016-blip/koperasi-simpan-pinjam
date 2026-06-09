<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Anggota</title></head>
<body>
    <h2>Laporan Data Anggota</h2>
    <table border="1" width="100%" cellpadding="5">
        <thead><tr><th>No</th><th>Nama</th><th>Alamat</th><th>No Telepon</th></tr></thead>
        <tbody>
            @foreach($anggotas as $anggota)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $anggota->nama }}</td>
                <td>{{ $anggota->alamat }}</td>
                <td>{{ $anggota->no_telepon }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>