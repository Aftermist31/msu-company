<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk - MSU</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
            MSU Admin
        </a>
    </div>
</nav>

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-4">Tambah Produk Alkes</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali input kamu:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.produk-alkes.store') }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk"
                           class="form-control"
                           value="{{ old('nama_produk') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori"
                           class="form-control"
                           value="{{ old('kategori') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" name="kode_produk"
                           class="form-control"
                           value="{{ old('kode_produk') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="4" required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ukuran</label>
                    <input type="text" name="ukuran"
                           class="form-control"
                           value="{{ old('ukuran') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    <input type="file" name="gambar"
                           class="form-control"
                           accept="image/*" required>
                    <small class="text-muted">Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Tersedia"
                            {{ old('status') == 'Tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="Tidak Tersedia"
                            {{ old('status') == 'Tidak Tersedia' ? 'selected' : '' }}>
                            Tidak Tersedia
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Produk
                </button>

                <a href="{{ route('admin.produk-alkes.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
