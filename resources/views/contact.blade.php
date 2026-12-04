@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<section class="bg-primary text-white py-5">
    <div class="container text-center py-3">
        <h1 class="display-5 fw-bold">Hubungi Kami</h1>
        <p class="lead mb-0">
            Silakan hubungi PT Muara Sakti Utama untuk informasi produk alat kesehatan.
        </p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">

        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="text-primary mb-3">
                        <h4 class="fw-bold">Head Office</h4>
                    </div>

                    <p class="text-secondary mb-0">
                        Kawasan Industri Sentul<br>
                        Jalan Cahaya Raya, Kavling H-8 No. 5<br>
                        Leuwinutug, Citereup, Kabupaten Bogor
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="text-primary mb-3">
                        <h4 class="fw-bold">Factory</h4>
                    </div>

                    <p class="text-secondary mb-0">
                        Pergudangan Indo Sentul Blok B4, A3-A4<br>
                        Sentul, Babakan Madang, Kabupaten Bogor
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-primary mb-4">
                        Informasi Kontak
                    </h4>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Telepon</p>
                            <p class="fw-semibold mb-0">(021) 39720210</p>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">HP</p>
                            <p class="fw-semibold mb-0">087814000790</p>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Email</p>
                            <p class="fw-semibold mb-0">
                                <a href="mailto:msu@msutama.co.id"
                                   class="text-primary text-decoration-none">
                                    msu@msutama.co.id
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection