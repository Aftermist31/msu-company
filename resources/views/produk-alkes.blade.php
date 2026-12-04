
@extends('layouts.app')

@section('title', 'Produk Alat Kesehatan')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">Produk Alat Kesehatan</h1>
        <p class="text-secondary">
            Mengenal produk alat kesehatan PT Muara Sakti Utama.
        </p>
    </div>

    <div class="row g-4">

        @forelse ($produk as $item)
            <div class="col-12 col-md-6 col-lg-4">

                <div class="card h-100 shadow-sm border-0">

                    <img
                        src="{{ asset($item->gambar) }}"
                        class="card-img-top p-3"
                        alt="{{ $item->nama_produk }}"
                        style="height: 220px; object-fit: contain; background-color: #f8f9fa;"
                    >

                    <div class="card-body d-flex flex-column">

                        <span class="badge text-bg-primary align-self-start mb-2">
                            {{ $item->kategori }}
                        </span>
                        <h5 class="card-title fw-bold">
                        <a href="{{ route('produk-alkes.show', $item->id) }}"
                        class="text-decoration-none text-dark">
                        {{ $item->nama_produk }}
                        </a>
                        </h5>

                        <p class="card-text text-secondary">
                            {{ $item->deskripsi }}
                        </p>

                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item px-0">
                                <strong>Kode:</strong>
                                {{ $item->kode_produk ?? '-' }}
                            </li>

                            <li class="list-group-item px-0">
                                <strong>Ukuran:</strong>
                                {{ $item->ukuran ?? '-' }}
                            </li>
                        </ul>

                        <span class="badge text-bg-success align-self-start mt-auto">
                            {{ $item->status }}
                        </span>
                        <a href="{{ route('produk-alkes.show', $item->id) }}"
                        class="btn btn-outline-primary mt-3">
                        Lihat Detail</a>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada data produk.
                </div>
            </div>
        @endforelse

    </div>
</div>

@endsection
