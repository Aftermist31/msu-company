<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Artikel - MSU</title>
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

            <h3 class="mb-4">Edit Artikel / Berita</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data kamu:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.artikel.update', $artikel->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Artikel</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul', $artikel->judul) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Artikel</label>
                    <textarea name="isi"
                              class="form-control"
                              rows="7"
                              required>{{ old('isi', $artikel->isi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label>
                    <div class="mb-2">
                        @if ($artikel->gambar)
                            <img src="{{ asset('storage/' . $artikel->gambar) }}"
                                 alt="Gambar artikel"
                                 style="max-width: 200px; max-height: 150px;"
                                 class="rounded">
                        @else
                            <p class="text-muted">Belum ada gambar.</p>
                        @endif
                    </div>

                    <label class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status Artikel</label>
                    <select name="status" class="form-select" required>
                        <option value="Draft"
                            {{ old('status', $artikel->status) == 'Draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="Terbit"
                            {{ old('status', $artikel->status) == 'Terbit' ? 'selected' : '' }}>
                            Terbit
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.artikel.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
