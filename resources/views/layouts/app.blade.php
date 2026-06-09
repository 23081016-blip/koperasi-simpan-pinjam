<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Koperasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Koperasi</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('anggota.index') }}">Anggota</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('simpanan.index') }}">Simpanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pinjaman.index') }}">Pinjaman</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('angsuran.index') }}">Angsuran</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Laporan</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('laporan.anggota') }}">Laporan Anggota</a></li>
                            <li><a class="dropdown-item" href="{{ route('laporan.simpanan') }}">Laporan Simpanan</a></li>
                            <li><a class="dropdown-item" href="{{ route('laporan.pinjaman') }}">Laporan Pinjaman</a></li>
                            <li><a class="dropdown-item" href="{{ route('laporan.angsuran') }}">Laporan Angsuran</a></li>
                        </ul>
                    </li>
                </ul>
                <form method="POST" action="{{ route('logout') }}" class="d-flex">
                    @csrf
                    <button class="btn btn-outline-light" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </nav>
    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>