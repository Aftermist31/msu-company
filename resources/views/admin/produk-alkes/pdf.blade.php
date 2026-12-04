<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk Alat Kesehatan</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 35px 40px 65px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #263238;
        }

        .kop {
            width: 100%;
            border-bottom: 3px solid #17365D;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .logo {
            width: 100px;
        }

        .company {
            text-align: center;
        }

        .company h1 {
            font-size: 19px;
            color: #17365D;
            margin: 0 0 5px;
        }

        .company p {
            font-size: 9px;
            margin: 2px 0;
            color: #555;
        }

        .judul {
            text-align: center;
            margin: 20px 0;
        }

        .judul h2 {
            font-size: 15px;
            color: #17365D;
            margin-bottom: 5px;
        }

        .judul p {
            font-size: 9px;
            margin: 0;
            color: #666;
        }

        .info {
            width: 100%;
            margin-bottom: 15px;
            font-size: 9px;
        }

        .info td {
            padding: 3px 0;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        .data th {
            background-color: #17365D;
            color: white;
            padding: 9px 6px;
            border: 1px solid #17365D;
            text-align: center;
            font-size: 9px;
        }

        .data td {
            border: 1px solid #cbd5e1;
            padding: 7px 6px;
            font-size: 8px;
            vertical-align: top;
        }

        .data tr:nth-child(even) {
            background-color: #f1f5f9;
        }

        .center {
            text-align: center;
        }

        .signature {
            width: 100%;
            margin-top: 35px;
            page-break-inside: avoid;
        }

        .signature td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 10px;
        }

        .space {
            height: 65px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }

        .footer {
            position: fixed;
            bottom: -45px;
            left: 0;
            right: 0;
            border-top: 1px solid #17365D;
            padding-top: 7px;
            font-size: 8px;
            color: #666;
            text-align: center;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

    {{-- KOP PERUSAHAAN --}}
    <table class="kop">
        <tr>
            <td width="20%" align="center">
                <img src="{{ public_path('images/Logo msu.png') }}"
                     class="logo">
            </td>

            <td width="80%" class="company">
                <h1>PT MUARA SAKTI UTAMA</h1>
                <p>PERUSAHAAN ALAT KESEHATAN</p>
                <p>LAPORAN ADMINISTRASI DATA PRODUK</p>
            </td>
        </tr>
    </table>

    {{-- JUDUL --}}
    <div class="judul">
        <h2>LAPORAN DATA PRODUK ALAT KESEHATAN</h2>
        <p>Daftar produk yang tercatat dalam sistem administrasi perusahaan</p>
    </div>

    {{-- INFORMASI LAPORAN --}}
    <table class="info">
        <tr>
            <td width="15%">Nomor Laporan</td>
            <td width="35%">: MSU/LAP/PROD/{{ date('Ymd') }}</td>
            <td width="15%">Tanggal Cetak</td>
            <td width="35%">: {{ date('d-m-Y') }}</td>
        </tr>
        <tr>
            <td>Jumlah Produk</td>
            <td>: {{ $produk->count() }} produk</td>
            <td>Dicetak Oleh</td>
            <td>: Administrator</td>
        </tr>
    </table>

    {{-- TABEL PRODUK --}}
    <table class="data">
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="17%">Nama Produk</th>
                <th width="12%">Kategori</th>
                <th width="12%">Kode Produk</th>
                <th width="25%">Deskripsi</th>
                <th width="12%">Ukuran</th>
                <th width="10%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($produk as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td class="center">{{ $item->kode_produk ?? '-' }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td class="center">{{ $item->ukuran ?? '-' }}</td>
                    <td class="center">{{ $item->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        Belum terdapat data produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <table class="signature">
        <tr>
            <td>
                Disusun oleh,
                <br>Admin Produksi
                <div class="space"></div>
                <div class="signature-name">
                    (................................)
                </div>
            </td>

            <td>
                Mengetahui,
                <br>Manager
                <div class="space"></div>
                <div class="signature-name">
                    (................................)
                </div>
            </td>
        </tr>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        PT MUARA SAKTI UTAMA | Dokumen Laporan Data Produk Alat Kesehatan
    </div>

</body>
</html>
