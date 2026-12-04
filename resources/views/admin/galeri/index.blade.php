<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Galeri - MSU</title>

    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">

    <style>
        body { background: #f4f7fb; font-family: Arial, sans-serif; }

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
        }

        .menu-link:hover, .menu-link.active {
            background: #2d4770;
            color: white;
        }

        .main-content {
            margin-right: 250px;
            padding: 40px;
        }

        .content-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .page-title { color: #172b4d; font-weight: bold; }

        .table thead th {
            background: #eaf0f8;
            color: #172b4d;
            white-space: nowrap;
        }

        .table td { vertical-align: middle; }

        .gallery-image {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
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

<aside class="sidebar">
    <div class="sidebar-title text-center">
    <img src="{{ asset('images/Logo msu.png') }}"
         alt="Logo PT Muara Sakti Utama"
         style="width: 150px; height: 90px; object-fit: contain;">
    </div>
    <small class="text-white-50">ADMINISTRATOR MENU</small>

    <div class="mt-4">
        <a href="{{ route('admin.dashboard') }}" class="menu-link">▦ Dashboard</a>
        <a href="{{ route('admin.produk-alkes.index') }}" class="menu-link">▣ Produk Alkes</a>
        <a href="{{ route('admin.artikel.index') }}" class="menu-link">▤ Artikel / Berita</a>
        <a href="{{ route('admin.profil-perusahaan.index') }}" class="menu-link">▣ Profil Perusahaan</a>
        <a href="{{ route('admin.galeri.index') }}" class="menu-link active">▧ Galeri</a>
    </div>

    <hr class="border-secondary">

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100">Logout</button>
    </form>
</aside>

<main class="main-content">

    <div class="mb-4">
        <h2 class="page-title">Kelola Galeri</h2>
        <p class="text-muted">Kelola foto dokumentasi dan kegiatan PT Muara Sakti Utama.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card content-card">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Foto Galeri</h5>
                    <p class="text-muted mb-0">
                        Total foto: <strong>{{ $galeri->total() }}</strong>
                    </p>
                </div>

                <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
                    + Tambah Foto
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="text-center">Gambar</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($galeri as $item)
                            <tr>
                                <td>{{ $galeri->firstItem() + $loop->index }}</td>

                                <td class="text-center">
                                    <img src="{{ asset('storage/' . $item->gambar) }}"
                                         class="gallery-image"
                                         alt="{{ $item->judul }}">
                                </td>

                                <td class="fw-semibold">{{ $item->judul }}</td>

                                <td>{{ $item->deskripsi ?? '-' }}</td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.galeri.edit', $item->id) }}"
                                           class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('admin.galeri.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada foto galeri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted">
                    Menampilkan {{ $galeri->firstItem() ?? 0 }}
                    sampai {{ $galeri->lastItem() ?? 0 }}
                    dari {{ $galeri->total() }} foto
                </small>

                {{ $galeri->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    <p class="text-muted small mt-4">MSU Company Admin Panel &copy; {{ date('Y') }}</p>

</main>

<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
