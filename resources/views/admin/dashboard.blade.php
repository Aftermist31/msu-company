<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - MSU Company</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172b4d;
            position: fixed;
            right: 0;
            top: 0;
            padding: 28px 18px;
            color: white;
        }

        .main-content {
            margin-right: 250px;
            padding: 40px;
        }

        .sidebar-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .menu-link {
            display: block;
            color: #dce6f2;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #2d4770;
            color: white;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            height: 100%;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #172b4d;
        }

        .stat-label {
            color: #718096;
            font-size: 14px;
        }

        .welcome-card {
            background: white;
            border: none;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 28px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-right: 0;
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-title text-center">
    <img src="{{ asset('images/Logo msu.png') }}"
         alt="Logo PT Muara Sakti Utama"
         style="width: 150px; height: 90px; object-fit: contain;">
    </div>
    <small class="text-white-50">ADMINISTRATOR MENU</small>

    <div class="mt-4">
        <a href="{{ route('admin.dashboard') }}"
           class="menu-link active">▦ Dashboard</a>

        <a href="{{ route('admin.produk-alkes.index') }}"
           class="menu-link">▣ Produk Alkes</a>

        <a href="{{ route('admin.artikel.index') }}"
           class="menu-link">▤ Artikel / Berita</a>

        <a href="{{ route('admin.profil-perusahaan.index') }}"
           class="menu-link">▣ Profil Perusahaan</a>

        <a href="{{ route('admin.galeri.index') }}"
           class="menu-link">▧ Galeri</a>
    </div>

    <hr class="border-secondary">

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100">
            Logout
        </button>
    </form>
</aside>

<!-- MAIN CONTENT -->
<main class="main-content">

    <div class="mb-4">
        <h2 class="fw-bold" style="color:#172b4d;">
            Dashboard Administrator
        </h2>
        <p class="text-muted mb-0">
            Selamat datang, {{ Auth::user()->name }}!
            Berikut ringkasan data perusahaan.
        </p>
    </div>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body p-4">
                    <div class="stat-label">Total Produk Alkes</div>
                    <div class="stat-number">
                        {{ \App\Models\ProdukAlkes::count() }}
                    </div>
                    <small class="text-primary">Data produk perusahaan</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body p-4">
                    <div class="stat-label">Total Artikel</div>
                    <div class="stat-number">
                        {{ \App\Models\Artikel::count() }}
                    </div>
                    <small class="text-primary">Artikel dan berita</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body p-4">
                    <div class="stat-label">Profil Perusahaan</div>
                    <div class="stat-number">
                        {{ \App\Models\ProfilPerusahaan::count() }}
                    </div>
                    <small class="text-primary">Data profil perusahaan</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body p-4">
                    <div class="stat-label">Total Galeri</div>
                    <div class="stat-number">
                        {{ \App\Models\Galeri::count() }}
                    </div>
                    <small class="text-primary">Foto kegiatan perusahaan</small>
                </div>
            </div>
        </div>

    </div>

    <!-- INFORMASI -->
    <div class="welcome-card shadow-sm">
        <h5 class="fw-bold" style="color:#172b4d;">
            Selamat Bekerja!
        </h5>
        <p class="text-muted mb-0">
            Gunakan menu administrasi di sebelah kanan untuk mengelola
            data produk, artikel, profil perusahaan, dan galeri
            PT Muara Sakti Utama.
        </p>
    </div>

</main>

</body>
</html>
