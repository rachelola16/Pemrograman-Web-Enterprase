<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inaklug - Konsultan Pendidikan Internasional</title>



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Ubuntu:wght@100;400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">



    <style>

        /* BASE STYLES */

        body {

            font-family: "Poppins", sans-serif;

            margin: 0;

            padding: 0;

            background-color: #f8f9fa;

        }



        /* NAVBAR STYLES */

        .navbar {

            background: linear-gradient(to right, #46074E, #197BD0);

            padding: 1rem 3rem;

            opacity: 0.9;

            box-shadow: 0 2px 4px rgba(0,0,0,0.1);

        }



        .navbar-brand img {

            height: 45px;

        }



        .nav-link {

            color: #fff !important;

            font-weight: 500;

            margin: 0 12px;

            transition: color 0.3s;

        }



        .nav-link:hover {

            color: #ffd700 !important;

        }



        .btn-daftar {

            background: #197BD0;

            color: #fff;

            border-radius: 50px;

            padding: 8px 25px;

            font-weight: 600;

            border: none;

            transition: background 0.3s;

            margin-left: 15px;

        }



        .btn-daftar:hover {

            background: #105ea3;

        }



        /* Search bar */

        .search-bar {

            display: flex;

            align-items: center;

            background: transparent;

            border-bottom: 1px solid rgba(255, 255, 255, 0.6);

            padding: 3px 10px;

            width: 200px;

            color: #fff;

            margin-left: 20px;

        }



        .search-bar input {

            background: transparent;

            border: none;

            outline: none;

            color: #fff;

            flex: 1;

            padding-left: 5px;

            font-size: 0.9rem;

        }



        .search-bar input::placeholder {

            color: rgba(255, 255, 255, 0.7);

        }



        .search-bar button {

            background: transparent;

            border: none;

            color: rgba(255, 255, 255, 0.8);

            font-size: 1rem;

            cursor: pointer;

        }



        /* HERO SECTION STYLES */

        #home {

            position: relative;

            height: 100vh;

            /* Pastikan path asset benar di Laravel */

            background: url("{{ asset('image/picgedung.jpg') }}") center/cover no-repeat;

            display: flex;

            align-items: flex-end;

            color: #fff;

        }



        .hero-box {

            position: absolute;

            bottom: 10%;

            left: 33%;

            transform: translateX(-50%);

            background: linear-gradient(90deg, #46074E, rgba(25,123,208,0.8));

            width: 50%;

            max-width: 900px;

            height: 120px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            box-shadow: 10px 10px 4px rgba(0,0,0,0.2);

            padding: 0 40px;

        }



        .hero-box h1 {

            font-family: 'Ubuntu', sans-serif;

            font-size: 1.5rem;

            font-weight: 700;

            margin: 0;

        }



        .btn-outline-light {

            border: 2px solid #fff;

            border-radius: 50px;

            padding: 0 35px;

            height: 50px;

            color: #fff;

            font-weight: 600;

            text-decoration: none;

            display: flex;

            align-items: center;

            gap: 8px;

            transition: background 0.3s, color 0.3s;

        }



        .btn-outline-light:hover {

            background: #fff;

            color: #197BD0;

        }



        /* TENTANG KAMI STYLES */

        #about {

            padding: 80px 0;

            text-align: center;

            background-color: #fff;

        }



        #about h2 {

            font-family: 'Ubuntu', sans-serif;

            /* DIUBAH: Dibuat normal karena font-weight: 10 tidak valid dan 100 terlalu tipis */

            font-weight: 400;

            color: #3a3a3aff;

            margin-bottom: 30px;

            text-transform: uppercase;

        }



        #about p {

            max-width: 900px;

            margin: 0 auto;

            font-size: 1.2rem;

            color: #5b5a5aba;

            line-height: 1.6;

            padding: 0 15px;

        }

       

        /* LAYANAN KAMI STYLES */

        #services {

            padding: 80px 0;

            text-align: center;

            background-color: #f8f9fa;

        }



        #services h2 {

            font-family: 'Ubuntu', sans-serif;

            /* DIUBAH: Dibuat lebih tipis agar sesuai gambar */

            font-weight: 100;

            color: #333;

            margin-bottom: 50px;

            font-size: 1.8rem;

            text-transform: uppercase;

        }



        /* CARD STYLE */

        .service-card {

            position: relative;

            overflow: hidden;

            border-radius: 10px;

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);

            margin-bottom: 10px;

            height: 300px;

            transition: transform 0.3s, box-shadow 0.3s;

        }



        .service-card:hover {

            transform: translateY(-5px);

            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);

        }



        /* GAMBAR CARD */

        .service-card img {

            width: 100%;

            height: 100%;

            object-fit: cover;

            filter: brightness(0.9);

            transition: transform 0.3s ease-in-out, filter 0.3s;

        }



        .service-card:hover img {

            transform: scale(1.05);

            filter: brightness(0.75);

        }



        /* GRADASI OVERLAY (KIRI SAJA) */

        .service-card::before {

            content: "";

            position: absolute;

            inset: 0;

            background: linear-gradient(

                to right,

                rgba(55, 9, 103, 0.85) 0%,

                rgba(63, 10, 109, 0.6) 25%,

                rgba(0, 0, 0, 0) 50%

            );

            z-index: 1;

            transition: opacity 0.3s ease;

        }



        .service-card:hover::before {

            opacity: 0.95;

        }



        /* TEKS OVERLAY */

        .service-card-overlay {

            position: absolute;

            bottom: 20px;

            left: 25px;

            z-index: 2;

            color: #fff;

            text-align: left;

        }



        .service-card-overlay h3 {

            font-family: 'Poppins', sans-serif;

            font-size: 1.2rem;

            font-weight: 600;

            margin: 0;

        }



        /* MITRA KAMI STYLES */

        #partners {

            padding: 10px 0 50px 0; /* Padding atas-bawah disesuaikan */

            text-align: center;

            background-color: #fff;

        }



        #partners h2 {

            font-family: 'Ubuntu', sans-serif;

            font-weight: 100;

            color: #333;

            margin-bottom: 30px;

            font-size: 1.8rem;

            text-transform: uppercase;

        }



        /* Penyesuaian untuk Membuat Jarak Horizontal Lebih Rapat */

        #partners .row {

            --bs-gutter-x: 0.25rem; /* Mengurangi jarak horizontal antar kolom */

        }



        .partner-logo {

            height: 125px;

            width: 100%;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 5px;

            margin: 0 0 10px 0; /* Menambahkan margin bawah */

            border: 1px solid #d0d0d0; /* Batas lebih jelas */

            border-radius: 4px; /* Sudut sedikit lebih tajam */

            background-color: #fff;

            box-shadow: 0 1px 3px rgba(0,0,0,0.1);

            transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;

        }



        .partner-logo:hover {

            transform: scale(1.02);

            border-color: #197BD0;

            box-shadow: 0 0 10px rgba(25,123,208,0.3);

        }



        .partner-logo img {

            max-height: 122px;

            max-width: 70%;

            object-fit: contain;

            filter: none;

            opacity: 0.85;

            transition: opacity 0.3s;

        }

       

        .partner-logo:hover img {

            opacity: 1;

        }



        /* KONSULTASI GRATIS STYLES */

        #consultation {

            padding: 50px 0;

            text-align: center;

            background-color: #f8f9fa;

        }



        .consultation-box {

            background: linear-gradient(90deg, #46074E, #197BD0);

            color: #fff;

            padding: 30px 40px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            border-radius: 5px;

            max-width: 1100px;

            margin: 0 auto;

        }



        .consultation-content {

            text-align: left;

        }



        .consultation-content h2 {

            font-family: 'Ubuntu', sans-serif;

            font-size: 1.75rem;

            font-weight: 700;

            margin-bottom: 5px;

        }



        .consultation-content p {

            font-size: 1rem;

            margin: 0;

        }



        .btn-consultation {

            background-color: transparent;

            border: 2px solid #fff;

            color: #fff;

            border-radius: 50px;

            padding: 10px 30px;

            font-weight: 600;

            text-decoration: none;

            transition: background-color 0.3s, color 0.3s;

            display: flex;

            align-items: center;

            gap: 5px;

        }



        .btn-consultation:hover {

            background-color: #fff;

            color: #080808ff;

        }

       

        /* ARTIKEL TERBARU STYLES */

/* ARTIKEL TERBARU STYLES */
        #articles {
            padding: 80px 0;
            text-align: center; /* Pastikan bagian ini rata tengah untuk judul H2 */
            background-color: #fff;
        }

        #articles h2 {
            font-family: 'Ubuntu', sans-serif;
            font-weight: 100;
            color: #333;
            margin-bottom: 50px;
            font-size: 1.8rem;
            text-transform: uppercase;
        }

        .article-card {
            cursor: pointer;
            text-align: center; /* DIUBAH: Pastikan seluruh konten di dalam kartu rata tengah */
            margin-bottom: 25px; /* DIUBAH: Jarak antar kartu lebih besar untuk tampilan 2 baris */
            transition: transform 0.3s ease-in-out, box-shadow 0.3s;
            overflow: hidden;
            background-color: #fff; /* TETAP: Biarkan background putih */
            border-radius: 8px; /* TETAP: Biarkan border-radius */
            height: auto; /* Pastikan tinggi kartu menyesuaikan konten */
            display: block; /* Agar link mengambil seluruh lebar */
        }

        .article-card img {
            width: 80%; /* TETAP: Ukuran gambar 80% */
            height: 200px; /* TETAP: Tinggi gambar 200px */
            border-radius: 8px 8px 0 0; /* TETAP: Biarkan border-radius */
            transition: filter 0.3s;
            display: block; /* Penting untuk menghilangkan spasi bawah gambar */
            margin: 0 auto; /* Tengah gambar */
        }
        
        .article-card:hover img {
            filter: brightness(0.9); /* TETAP: Efek hover pada gambar */
        }
        
        .article-card h4 {
            padding: 15px 15px; /* DIUBAH: Padding untuk teks, agar ada ruang di atas dan samping */
            font-size: 1.1rem; /* DIUBAH: Ukuran font sedikit lebih besar dari sebelumnya */
            font-weight: 500; /* DIUBAH: Dibuat lebih tipis agar sesuai gambar contoh */
            color: #444; /* DIUBAH: Warna teks lebih gelap */
            text-align: center; /* PENTING: Teks judul rata tengah */
            line-height: 1.4; /* Menambah sedikit jarak antar baris teks */
            margin-bottom: 0; /* Hapus margin-bottom default h4 */
            min-height: 60px; /* Opsional: Memastikan tinggi minimum untuk konsistensi kartu */
            display: flex; /* Menggunakan flexbox untuk vertikal tengah jika min-height digunakan */
            align-items: center; /* Vertikal tengah */
            justify-content: center; /* Horizontal tengah */
        }



        /* HUBUNGI KAMI STYLES */

        #contact {

            padding: 80px 0;

            text-align: center;

            background-color: #f8f9fa;

        }



        #contact h2 {

            font-family: 'Ubuntu', sans-serif;

            font-weight: 700;

            color: #333;

            margin-bottom: 5px;

            font-size: 2.5rem;

            text-transform: uppercase;

        }



        #contact h3 {

            font-family: 'Poppins', sans-serif;

            font-weight: 600;

            color: #555;

            font-size: 1.25rem;

            margin-bottom: 30px;

        }



        #contact p {

            color: #666;

            margin-bottom: 8px;

            font-size: 1rem;

        }



        /* Gradient Button Styles */

        .btn-gradient-filled, .btn-gradient-border {

            border-radius: 50px;

            padding: 10px 40px;

            font-weight: 600;

            text-decoration: none;

            transition: opacity 0.3s, background 0.3s, color 0.3s;

            margin: 0 10px;

            display: inline-block;

            min-width: 150px;

            text-align: center;

        }



        .btn-gradient-filled {

            background: linear-gradient(to right, #46074E, #197BD0);

            color: #fff;

            border: none;

        }



        .btn-gradient-filled:hover {

            opacity: 0.9;

            color: #fff;

        }



        .btn-gradient-border {

            background: #fff;

            border: 2px solid;

            /* Creates the gradient border effect */

            border-image: linear-gradient(to right, #46074E, #197BD0) 1;

            color: #46074E; /* Color of the text */

        }



        .btn-gradient-border:hover {

            background: linear-gradient(to right, #46074E, #197BD0);

            color: #fff;

            border-image: none;

            border-color: #46074E; /* fallback for hover */

        }



        /* FOOTER */

        footer {

            background: linear-gradient(to right, #46074E, #197BD0);

            color: #fff;

            padding: 15px 0;

            text-align: center;

            font-size: 0.9rem;

        }



        /* Media Queries */

        @media (max-width: 1200px) {

            .hero-box {

                width: 90%;

                max-width: none;

            }

        }



        @media (max-width: 992px) {

            .hero-box {

                bottom: 5%;

                left: 50%; /* DIUBAH: Pindah ke tengah */

                transform: translateX(-50%); /* DIUBAH: Pindah ke tengah */

                flex-direction: column;

                height: auto;

                padding: 20px;

                text-align: center;

            }

            .hero-box h1 {

                font-size: 1.2rem;

                padding: 0;

                margin-bottom: 15px;

            }

            .btn-outline-light {

                margin: 0 auto;

                height: 45px;

            }



            .search-bar {

                width: 100%;

                margin: 10px 0;

            }

           

            #services h2, #partners h2, #articles h2, #contact h2 {

                font-size: 2rem;

            }

           

            #partners .row {

                --bs-gutter-x: 0.5rem; /* Menjaga jarak di layar kecil */

            }



            /* Responsif untuk kotak konsultasi */

            .consultation-box {

                flex-direction: column;

                align-items: center;

                padding: 20px 20px;

                margin: 0 15px;

            }



            .consultation-content {

                text-align: center;

                margin-bottom: 20px;

            }



            .btn-consultation {

                width: 100%;

                justify-content: center;

            }

           

            .btn-gradient-filled, .btn-gradient-border {

                width: 100%;

                margin: 10px 0;

            }

           

            .article-card h4 {

                min-height: 50px; /* Memastikan tinggi minimum judul */

            }

        }

       

        @media (max-width: 768px) {

            .service-card {

                height: 200px;

            }

            .service-card-overlay h3 {

                font-size: 1.1rem;

            }

            .navbar {

                padding: 1rem 1rem;

            }

            .navbar-brand img {

                height: 40px;

            }

            .article-card img {

                height: 150px;

            }

            .article-card h4 {

                font-size: 1rem;

                min-height: 45px;

            }

           

            #contact h2 {

                font-size: 2rem;

            }

            #contact h3 {

                font-size: 1.1rem;

            }

        }

    </style>

</head>

<body>



    {{-- Navbar --}}

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">

        <div class="container-fluid">

            <a class="navbar-brand" href="{{ url('/') }}">

                <img src="{{ asset('image/images/inaklug.png') }}" alt="KLUG Logo">

            </a>

           

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu" aria-controls="navmenu" aria-expanded="false" aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>



            <div class="collapse navbar-collapse justify-content-end" id="navmenu">

                <ul class="navbar-nav align-items-center">

                    <li class="nav-item"><a href="{{ url('/') }}" class="nav-link active">Home</a></li>

                    <li class="nav-item"><a href="{{ url('/tentangkami') }}" class="nav-link">Tentang Kami</a></li>

                    <li class="nav-item"><a href="{{ url('/layanankami') }}" class="nav-link">Layanan Kami</a></li>

                    <li class="nav-item"><a href="{{ url('/artikel') }}" class="nav-link">Artikel</a></li>

                    <li class="nav-item"><a href="{{ url('/hubungikami') }}" class="nav-link">Hubungi Kami</a></li>



                    <form class="search-bar d-none d-lg-flex" action="{{ url('/search') }}" method="GET">

                        <button type="submit" aria-label="Cari"><i class="fa fa-search"></i></button>

                        <input type="text" name="query" placeholder="Ketik pencarian..." required>

                    </form>



                    <button class="btn-daftar" type="button">DAFTAR ON-LINE</button>

                </ul>

            </div>

        </div>

    </nav>



    {{-- Hero Section --}}

    <section id="home">

        <div class="hero-box">

            <h1>INGIN KULIAH DAN BERKARIR<br>DI LUAR NEGERI ?</h1>

            <a href="{{ url('/tentangkami') }}" class="btn-outline-light">SELENGKAPNYA <i class="fas fa-chevron-down"></i></a>

        </div>

    </section>



    {{-- Tentang Kami Section --}}

    <section id="about">

        <div class="container">

            <h2>TENTANG KAMI</h2>

            <p>INAKLUG adalah Konsultan Pendidikan Internasional di Indonesia yang sudah<br>memberangkatkan lebih dari **3000 mahasiswa Indonesia** yang ingin kuliah, perjalanan<br>wisata dan berkarir di negara maju di dunia.</p>

        </div>

    </section>



    {{-- Layanan Kami Section --}}

    <section id="services">

        <div class="container">

            <h2>LAYANAN KAMI</h2>

            <div class="row justify-content-center">

               

                {{-- Kartu Layanan 1: Studi S1 - Bachelor --}}

                <div class="col-lg-4 col-md-6 mb-4">

                    <a href="{{ url('/layanan/s1') }}" class="text-decoration-none">

                        <div class="service-card">

                            <img src="{{ asset('image/images/cwe.jpg') }}" alt="Studi S1 - Bachelor">

                            <div class="service-card-overlay">

                                <h3>Studi S1 - Bachelor</h3>

                            </div>

                        </div>

                    </a>

                </div>



                {{-- Kartu Layanan 2: Studi S2 - Master --}}

                <div class="col-lg-4 col-md-6 mb-4">

                    <a href="{{ url('/layanan/s2') }}" class="text-decoration-none">

                        <div class="service-card">

                            <img src="{{ asset('image/images/master.jpg') }}" alt="Studi S2 - Master">

                            <div class="service-card-overlay">

                                <h3>Studi S2 - Master</h3>

                            </div>

                        </div>

                    </a>

                </div>



                {{-- Kartu Layanan 3: Studi S3 - Ph.D --}}

                <div class="col-lg-4 col-md-6 mb-4">

                    <a href="{{ url('/layanan/s3') }}" class="text-decoration-none">

                        <div class="service-card">

                           <img src="{{ asset('image/images/wisuda.jpg') }}" alt="Studi S3 - Ph.D">

                            <div class="service-card-overlay">

                                <h3>Studi S3 - Ph.D</h3>

                            </div>

                        </div>

                    </a>

                </div>



                {{-- Kartu Layanan 4: Kursus Bahasa Asing --}}

                <div class="col-lg-4 col-md-6 mb-4">

                    <a href="{{ url('/layanan/kursus') }}" class="text-decoration-none">

                        <div class="service-card">

                            <img src="{{ asset('image/images/kursus.png') }}" alt="Kursus Bahasa Asing">

                            <div class="service-card-overlay">

                                <h3>Kursus Bahasa Asing</h3>

                            </div>

                        </div>

                    </a>

                </div>



                {{-- Kartu Layanan 5: Study Tour --}}

                <div class="col-lg-4 col-md-6 mb-4">

                    <a href="{{ url('/layanan/studytour') }}" class="text-decoration-none">

                        <div class="service-card">

                           <img src="{{ asset('image/images/studytour.png') }}" alt="Study Tour">

                            <div class="service-card-overlay">

                                <h3>Study Tour</h3>

                            </div>

                        </div>

                    </a>

                </div>



                {{-- Kartu Layanan 6: Ausbildung --}}

                <div class="col-lg-4 col-md-6 mb-4">

                    <a href="{{ url('/layanan/ausbildung') }}" class="text-decoration-none">

                        <div class="service-card">

                            <img src="{{ asset('image/images/dokter.jpg') }}" alt="Ausbildung">

                            <div class="service-card-overlay">

                                <h3>Ausbildung</h3>

                            </div>

                        </div>

                    </a>

                </div>

               

            </div>

        </div>

    </section>



    {{-- Mitra Kami Section --}}

<section id="partners">

    <div class="container">

        <h2>MITRA KAMI</h2>

        <div class="row justify-content-center">

           

            {{-- Kolom 1 --}}

            <div class="col-6 col-sm-6 col-md-3 col-lg-2 mb-2">

                <div class="partner-logo">

                    {{-- Logo 424aviation --}}

                    <img src="{{ asset('image/images/aviation.jpg') }}" alt="424aviation Logo">

                </div>

            </div>



            {{-- Kolom 2 --}}

            <div class="col-6 col-sm-6 col-md-3 col-lg-2 mb-2">

                <div class="partner-logo">

                    {{-- Logo St. Andrew's College --}}

                    <img src="{{ asset('image/images/adrew.png') }}" alt="St. Andrew's College Logo">

                </div>

            </div>

           

            {{-- Kolom 3  --}}

           <div class="col-6 col-sm-6 col-md-3 col-lg-2 mb-2">

                <div class="partner-logo">

                    <img src="{{ asset('image/images/htw.png') }}" alt="HTW Berlin Logo">

                </div>

            </div>

           

            {{-- Kolom 4 --}}

            <div class="col-6 col-sm-6 col-md-3 col-lg-2 mb-2">

                <div class="partner-logo">

                    <img src="{{ asset('image/images/studygroup.png') }}" alt="StudyGroup Logo">

                </div>

            </div>

             {{-- Tambahkan lebih banyak kolom jika diperlukan di sini, mengikuti struktur 2, 2, 2, 2 atau kelipatannya --}}

           

        </div>

    </div>

</section>



    {{-- Konsultasi Gratis Section --}}

    <section id="consultation">

        <div class="container">

            <div class="consultation-box">

                <div class="consultation-content">

                    <h2>GRATIS KONSELING STUDI DI LUAR NEGERI !!!</h2>

                    <p>Konsultasi seputar kuliah / bekerja di Luar Negeri</p>

                </div>

                <a href="{{ url('/hubungikami') }}" class="btn-consultation">

                    MULAI KONSULTASI <i class="fas fa-chevron-right"></i> {{-- Mengganti chevron-down menjadi chevron-right agar lebih masuk akal untuk tombol --}}

                </a>

            </div>

        </div>

    </section>



    {{-- ARTIKEL TERBARU Section --}}

   <section id="articles">
    <div class="container">
        <h2>ARTIKEL TERBARU</h2>
        <div class="row justify-content-center">

            {{-- Artikel 1 --}}
            {{-- DIUBAH: Menggunakan col-lg-6 col-md-6 agar 2 kartu per baris --}}
            {{-- Hapus col-lg-4 dan ganti dengan col-lg-6, dan ganti col-md-0 menjadi col-md-6 --}}
            <div class="col-lg-5 col-md-4 mb-4">
                <a href="{{ url('/artikel/artikel1') }}" class="text-decoration-none article-card">
                    <img src="{{ asset('image/images/studijerman.png') }}" alt="5 Fakta yang Harus Kamu Ketahui Sebelum Studi ke Jerman">
                    <h4>5 Fakta yang Harus Kamu Ketahui Sebelum Studi ke Jerman</h4>
                </a>
            </div>

            {{-- Artikel 2 --}}
            {{-- DIUBAH: Menggunakan col-lg-6 col-md-6 agar 2 kartu per baris --}}
            <div class="col-lg-5 col-md-4 mb-4">
                <a href="{{ url('/artikel/artikel2') }}" class="text-decoration-none article-card">
                    <img src="{{ asset('image/images/korona.png') }}" alt="Uni Eropa Menghadapi Virus Korona">
                    <h4>Uni Eropa Menghadapi Virus Korona</h4>
                </a>
            </div>

            {{-- Artikel 3 --}}
            {{-- DIUBAH: Menggunakan col-lg-6 col-md-6 agar 2 kartu per baris --}}
            <div class="col-lg-5 col-md-4 mb-4">
                <a href="{{ url('/artikel/artikel3') }}" class="text-decoration-none article-card">
                    <img src="{{ asset('image/images/bahasajerman.png') }}" alt="Belajar Bahasa Jerman Bersama Goethe Insistut">
                    <h4>Belajar Bahasa Jerman Bersama Goethe Insistut</h4>
                </a>
            </div>

            {{-- Artikel 4 --}}
            {{-- DIUBAH: Menggunakan col-lg-6 col-md-6 agar 2 kartu per baris --}}
            <div class="col-lg-5 col-md-4 mb-4">
                <a href="{{ url('/artikel/artikel4') }}" class="text-decoration-none article-card">
                    <img src="{{ asset('image/images/gatescambride.png') }}" alt="Gates Cambridge Scholarship">
                    <h4>Gates Cambridge Scholarship: Panduan Lengkap Beasiswa Impian</h4>
                </a>
            </div>

        </div>
    </div>
</section>


    {{-- HUBUNGI KAMI Section --}}

    <section id="contact">

        <div class="container">

            {{-- Tombol ARTIKEL LAINNYA --}}

            <a href="{{ url('/artikel') }}" class="btn-gradient-border mb-5">ARTIKEL LAINNYA <i class="fas fa-arrow-right"></i></a>

            <h2 class="mt-5">HUBUNGI KAMI</h2>

            <h3>KANTOR PUSAT</h3>

           
            <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>

            <p>Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>

            <p>**Hotline**: +6281519040071 / +628111998167</p>


            <div class="mt-5">

                {{-- Tombol LOKASI KAMI (Filled Gradient) --}}

                <a target="_blank" class="btn-gradient-filled">LOKASI KAMI </i></a>

                {{-- Tombol KIRIM PESAN (Bordered Gradient) --}}

                <a  class="btn-gradient-border">KIRIM PESAN </i></a>

            </div>
        </div>
    </section>

    {{-- Footer --}}

    <footer>
        <div class="container">
            Copyright © 2025 - Inaklug Indonesia | Hak cipta dilindungi undang-undang
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>