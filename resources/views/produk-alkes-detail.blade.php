
@extends('layouts.app')

@section('title', $produk->nama_produk)

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('produk-alkes.index') }}"
           class="btn btn-outline-primary">
            &larr; Kembali ke Produk
        </a>
    </div>

    <div class="row g-5 align-items-center">
        <div class="col-md-6">
            <div class="bg-light rounded-4 p-4 text-center">
                <img
                    src="{{ asset($produk->gambar) }}"
                    alt="{{ $produk->nama_produk }}"
                    class="img-fluid"
                    style="max-height: 400px; object-fit: contain;"
                >
            </div>
        </div>

        <div class="col-md-6">
            <span class="badge text-bg-primary mb-3">
                {{ $produk->kategori }}
            </span>

            <h1 class="fw-bold mb-3">
                {{ $produk->nama_produk }}
            </h1>

            <p class="text-secondary">
                {{ $produk->deskripsi }}
            </p>

            <hr>

            <p>
                <strong>Kode Produk:</strong>
                {{ $produk->kode_produk ?? '-' }}
            </p>

            <p>
                <strong>Ukuran/Kapasitas:</strong>
                {{ $produk->ukuran ?? '-' }}
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge text-bg-success">
                    {{ $produk->status }}
                </span>
            </p>

            <a href="{{ route('produk-alkes.index') }}"
               class="btn btn-primary mt-3">
                Lihat Produk Lainnya
            </a>
        </div>
    </div>
</div>
@endsection
