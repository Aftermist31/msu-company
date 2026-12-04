
@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<section class="bg-primary text-white py-5">
    <div class="container py-3 text-center">
        <h1 class="display-5 fw-bold">Tentang Kami</h1>
        <p class="lead mb-0">
            Mengenal PT Muara Sakti Utama
        </p>
    </div>
</section>

<section class="container py-5">
    <div class="row align-items-center g-4">

        <div class="col-lg-4 text-center">
            <img
                src="{{ asset('images/pt.jpg') }}"
                alt="Logo PT Muara Sakti Utama"
                class="img-fluid"
                style="max-width: 250px;"
            >
        </div>

        <div class="col-lg-8">
            <h2 class="fw-bold text-primary mb-3">
                Profil Perusahaan
            </h2>

            <p class="text-secondary" style="line-height: 1.9;">
                Kami (MSU) adalah salah satu perusahaan produsen alat
                kesehatan Indonesia yang berlokasi di Bogor, Jawa Barat,
                berdiri sejak tahun 2020 menjadi pelopor penyedia
                produk-produk berkualitas tinggi, layanan terbaik dan
                nilai bisnis yang besar.
            </p>

            <p class="text-secondary" style="line-height: 1.9;">
                Berdasarkan INPRES No. 6 Tahun 2016 tentang
                “Percepatan Pengembangan Industri Farmasi dan Alat
                Kesehatan”, MSU berkomitmen membantu Pemerintah terkait
                kebijakan terhadap produksi alat kesehatan dalam negeri
                dan upaya meningkatkan penggunaan alat kesehatan dalam
                negeri dengan tujuan membangun kemandirian produksi
                alat kesehatan.
            </p>
        </div>

    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">

                        <div class="display-4 text-primary mb-3">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <h2 class="fw-bold text-primary mb-3">
                            Kami Mengandalkan SDM Unggul dan Berpengalaman
                        </h2>

                        <p class="text-secondary mb-0"
                           style="line-height: 1.9;">
                            Untuk menghasilkan Produk TKDN yang berkualitas
                            tinggi, SDM merupakan hal yang penting bagi Kami.
                            Dengan SDM unggul dan berpengalaman, Kami
                            berkomitmen menciptakan produk yang berkualitas
                            tinggi.
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="container py-5 text-center">
    <h3 class="fw-bold mb-3">Kenali Produk Kami</h3>

    <p class="text-secondary">
        Lihat berbagai produk alat kesehatan dari PT Muara Sakti Utama.
    </p>

    <a href="/produk-alkes" class="btn btn-primary btn-lg">
        Lihat Produk
    </a>
</section>

@endsection
