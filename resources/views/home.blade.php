
@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section class="bg-primary text-white py-5">
    <div class="container py-5">
        <div class="row align-items-center g-4">

            <div class="col-lg-7">
                <span class="badge text-bg-light text-primary mb-3">
                    Solusi Alat Kesehatan
                </span>

                <h1 class="display-5 fw-bold mb-3">
                    Selamat Datang di
                    PT Muara Sakti Utama
                </h1>

                <p class="lead mb-4">
                    Kami bergerak di bidang alat kesehatan,
                    menyediakan berbagai produk untuk mendukung
                    kebutuhan pelayanan kesehatan.
                </p>

                <a href="/produk-alkes" class="btn btn-light btn-lg fw-semibold">
                    Lihat Produk
                </a>

                <a href="/about" class="btn btn-outline-light btn-lg ms-2">
                    Tentang Kami
                </a>
            </div>

            <div class="col-lg-5">
                <div class="bg-white text-primary rounded-4 shadow p-4 text-center">
                    <img 
                    src="{{ asset('images/logo.png') }}"
                    alt="Timbangan bayi MSU"
                    class="img-fluid rounded-3 mb-3"
                    style="max-height: 250px;">
                    <h3 class="fw-bold">PT Muara Sakti Utama</h3>
                    <p class="text-secondary mb-0">
                        Mendukung kebutuhan alat kesehatan
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">Produk Kami</h2>
        <p class="text-secondary">
            Beragam alat kesehatan untuk mendukung pelayanan kesehatan.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="display-4 text-primary mb-3">⚖</div>
                    <h5 class="fw-bold">Alat Antropometri</h5>
                    <p class="text-secondary mb-0">
                        Produk untuk membantu pengukuran berat dan tinggi badan.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="display-4 text-primary mb-3">❄</div>
                    <h5 class="fw-bold">Vaccine Carrier</h5>
                    <p class="text-secondary mb-0">
                        Wadah pembawa vaksin dalam berbagai pilihan kapasitas.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="display-4 text-primary mb-3">＋</div>
                    <h5 class="fw-bold">Peralatan Kesehatan</h5>
                    <p class="text-secondary mb-0">
                        Berbagai produk untuk menunjang kebutuhan kesehatan.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-5">
        <a href="/produk-alkes" class="btn btn-primary btn-lg">
            Jelajahi Semua Produk
        </a>
    </div>

</section>

@endsection
