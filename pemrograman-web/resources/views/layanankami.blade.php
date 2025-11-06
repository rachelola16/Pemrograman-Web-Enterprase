@extends('layouts.app')

@section('title', 'Tentang Kami - Inaklug')

@section('content')
<style>
    /* === STYLE KHUSUS HALAMAN INI === */

    /* HERO SECTION */
    #hero-image {
        position: relative;
        width: 100%;
        height: 580px;
        display: flex;
        align-items: flex-end;
        padding: 50px;
        overflow: hidden;
        /* PERBAIKAN: Menggunakan background-image untuk Hero Section */
        background-image: url("{{ asset('image/images/layanankami.png') }}"); 
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        background-color: #000;
        margin-top: -100px; /* biar auto mulai dari paling atas */
        z-index: 1;
    }

    .hero-background-img {
        display: none; /* Menyembunyikan tag img yang lama */
    }


    /* Efek gradasi ungu di atas gambar hero */
    #hero-image::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(70, 7, 78, 1),rgba(25, 123, 208, 0.52) ,transparent);
        opacity: 50%;
        z-index: 0; /* di bawah tulisan */
    }


    .hero-text-overlay {
        position: relative;
        z-index: 1;
        color: #fff;
        font-size: 42px;
        font-weight: 600;
        text-transform: uppercase;
        text-shadow: 2px 2px 6px rgba(0,0,0,0.5);
    }
    /* === LAYANAN KAMI SECTION === */
    #layanan {
        padding: 60px 0 100px 0;
        background-color: #fff;
    }

    #layanan .container {
        max-width: 1100px;
    }

    .layanan-card {
        position: relative;
        height: 220px; /* 🔥 proporsional */
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        margin-bottom: 1.0rem;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .layanan-card:hover {
        transform: translateY(-4px);
    }

    .layanan-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .layanan-card:hover img {
        transform: scale(1.05);
    }

    /* Gradasi ungu halus kayak desain MarvelApp */
    .layanan-overlay {
        position: absolute;
        inset: 0;
        padding: 15px 20px;
        background: linear-gradient(to right, rgba(70, 7, 78, 0.85), rgba(25, 123, 208, 0.4), transparent 70%);
        color: #fff;
        font-weight: 600;
        font-size: 1.1rem;
        display: flex;
        align-items: flex-end;
        border-radius: 10px;
    }

    .layanan-overlay span {
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);
        padding-bottom: 10px;
        width: 100%;
    }

    /* === HUBUNGI KAMI SECTION (NEW) === */
    #contact-section {
        padding: 80px 0;
        text-align: center;
    }

    #contact-section h2 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 5px;
        color: #333;
    }

    #contact-section h3 {
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 30px;
        color: #555;
    }

    #contact-section p {
        font-size: 1.05rem;
        line-height: 1.6;
        color: #777;
    }

    .contact-info-group {
        max-width: 600px;
        margin: 0 auto 40px auto;
    }

    .contact-button-group {
        display: flex;
        justify-content: center;
        gap: 20px;
    }

    .contact-button {
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    /* Tombol LOKASI KAMI (Gradient) */
    .btn-lokasi {
        color: #fff;
        /* Gradient persis seperti gambar */
        background: linear-gradient(to right, #7D5BA6, #5B92E5); 
        box-shadow: 0 4px 15px rgba(109, 93, 219, 0.4);
    }

    .btn-lokasi:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        color: #fff;
    }

    /* Tombol KIRIM PESAN (Outline) */
    .btn-pesan {
        color: #7D5BA6; 
        background-color: #fff;
        border-color: #7D5BA6; 
        border: 2px solid;
    }

    .btn-pesan:hover {
        background-color: #f0f0f0;
        color: #5B92E5;
        border-color: #5B92E5;
        transform: translateY(-2px);
    }

</style>

<!-- ====== HERO IMAGE ====== -->
<section id="hero-image">
    {{-- Gambar utama dipanggil melalui CSS background-image --}}
    <div class="hero-text-overlay">Layanan Kami</div>
</section>

<!-- ====== layanan ====== -->
<section id="layanan">
    <div class="container">

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <div class="col">
                <div class="layanan-card">
                    <img src="{{ asset('image/images/cwe.jpg') }}" alt="Studi S1 - Bachelor">
                    <div class="layanan-overlay">
                        <span>Studi S1 - Bachelor</span>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="layanan-card">
                    <img src="{{ asset('image/images/master.jpg') }}" alt="Studi S2 - Master">
                    <div class="layanan-overlay">
                        <span>Studi S2 - Master</span>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="layanan-card">
                    <img src="{{ asset('image/images/wisuda.jpg') }}" alt="Studi S3 - Ph.D">
                    <div class="layanan-overlay">
                        <span>Studi S3 - Ph.D</span>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="layanan-card">
                    <img src="{{ asset('image/images/kursus.png') }}" alt="Kursus Bahasa Asing">
                    <div class="layanan-overlay">
                        <span>Kursus Bahasa Asing</span>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="layanan-card">
                    <img src="{{ asset('image/images/studytour.png') }}" alt="Study Tour">
                    <div class="layanan-overlay">
                        <span>Study Tour</span>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="layanan-card">
                    <img src="{{ asset('image/images/dokter.jpg') }}" alt="Ausbildung">
                    <div class="layanan-overlay">
                        <span>Ausbildung</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ====== HUBUNGI KAMI (NEW SECTION) ====== -->
<section id="contact-section">
    <div class="container">
        <h2>HUBUNGI KAMI</h2>
        <h3>KANTOR PUSAT</h3>
        
        <div class="contact-info-group">
            <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
            <p>Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>
            <p>Hotline: +6281519040071 / +62811998167</p>
        </div>

        <div class="contact-button-group">
            <a href="#" class="contact-button btn-lokasi">LOKASI KAMI</a>
            <a href="#" class="contact-button btn-pesan">KIRIM PESAN</a>
        </div>
    </div>
</section>


@endsection
