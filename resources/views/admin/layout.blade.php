<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Raffi Auto Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h5 class="fw-bold mb-4"><span class="text-danger">RAFFI</span> AUTO CARE</h5>
        <ul class="nav flex-column gap-2">
            <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link text-white">Dashboard</a></li>
            <li class="nav-item"><a href="{{ route('admin.profil.index') }}" class="nav-link text-white">Profil Bengkel</a></li>
            <li class="nav-item"><a href="{{ route('admin.layanan.index') }}" class="nav-link text-white">Layanan Servis</a></li>
            <li class="nav-item"><a href="{{ route('admin.artikel.index') }}" class="nav-link text-white">Artikel / Tips</a></li>
            <li class="nav-item"><a href="{{ route('admin.galeri.index') }}" class="nav-link text-white">Galeri Bengkel</a></li>
            <li class="nav-item mt-3"><a href="{{ route('home') }}" target="_blank" class="nav-link text-info">Lihat Website &rarr;</a></li>
            <li class="nav-item mt-2">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">Logout</button>
                </form>
            </li>
        </ul>
    </div>
    <div class="flex-grow-1 p-4 bg-light">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>