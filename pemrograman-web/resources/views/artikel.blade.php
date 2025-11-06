@extends('layouts.app')

@section('title', 'Daftar Artikel')

@section('content')

{{-- STYLE KHUSUS HALAMAN INI: Menggabungkan semua CSS --}}
<style>
/* === STYLE KHUSUS HALAMAN INI === */

/* HERO SECTION */
#hero-image {
    position: relative;
    top: 0;
    left: 0;
    width: 100%;
    height: 650px;
    display: flex;
    align-items: center;
    padding-left: 80px;
    background-color: #000;
    overflow: hidden;
    z-index: 1;
    margin-top: -100px; 
}

.hero-background-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.7);
    z-index: -1;
}

/* Efek gradasi ungu transparan */
#hero-image::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(70, 7, 78, 0.95), rgba(25, 123, 208, 0.5), transparent);
    opacity: 0.8;
    z-index: 0;
}

/* TEKS UTAMA HERO */
.hero-text-overlay {
    position: relative;
    z-index: 1;
    color: #fff;
    max-width: 1000px;
    margin-top: 150px; 
    margin-left: 100px; 
}

/* Label TIPS */
.hero-text-overlay h1:first-child {
    font-size: 2.0rem;
    font-weight: 500;
    letter-spacing: 1px;
    margin-bottom: 25px;
    text-transform: uppercase; 
    opacity: 1; 
}

/* Judul Artikel */
.hero-text-overlay h1:last-child {
    font-size: 2.5rem;
    font-weight: 200; 
    line-height: 1.2;
}

.artikel-link {
    color: white;
    text-decoration: none;
}

/* === FEATURED ARTICLES === */
#daftar-artikel {
    background-color: #fff;
    color: #000;
}

.featured-article {
    border: none;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05); 
}

.featured-article img {
    width: 100%;
    height: 230px;
    object-fit: cover;
}

.featured-article:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

/* === ARTIKEL TERBARU LIST STYLE === */
.latest-article-item {
    width: 100%; 
    margin: 0 auto 30px auto; 
    display: flex;
    align-items: center;
    text-decoration: none;
    color: inherit;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
    transition: background-color 0.3s ease;
}

.latest-article-item:hover {
    background-color: #fcfcfc;
}

.latest-article-item:hover h6 {
    color: #46074e;
}

.latest-article-item img {
    width: 320px; 
    height: 200px;
    object-fit: cover;
    border-radius: 4px;
    flex-shrink: 0;
}

.latest-article-item h6 {
    font-weight: 600;
    font-size: 1rem;
    color: #000;
    margin-bottom: 5px;
    line-height: 1.4;
}

.latest-article-item p {
    color: #777;
    font-size: 0.8rem;
    margin-bottom: 0;
}

.latest-article-item > div {
    padding-left: 20px;
    flex-grow: 1;
}

/* === PAGINATION STYLE === */
.pagination .page-item {
    margin: 0 5px;
}

.pagination .page-link {
    border-radius: 50% !important;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #555;
    border: 1px solid #ccc;
    background-color: #fff;
    transition: all 0.3s;
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #46074E, #197BD0); 
    color: #fff;
    border: none;
}

/* === HUBUNGI KAMI STYLES (NEW) === */
#contact {
    padding: 80px 0;
    text-align: center;
    background-color: #f8f9fa; /* Warna background baru */
}

#contact h2 {
    /* Asumsi font tersedia di layout utama */
    font-family: 'Ubuntu', sans-serif; 
    font-weight: 700;
    color: #333;
    margin-bottom: 5px;
    font-size: 2.5rem;
    text-transform: uppercase;
}

#contact h3 {
    /* Asumsi font tersedia di layout utama */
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

/* Common Button Style */
.btn-gradient-border, .btn-gradient-filled {
    padding: 15px 40px;
    font-size: 1rem;
    font-weight: 500;
    border-radius: 40px;
    text-transform: uppercase;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    margin: 5px 10px;
}

/* Filled Gradient (LOKASI KAMI) */
.btn-gradient-filled {
    background: linear-gradient(to right, #46074E, #197BD0);
    color: #fff;
    border: 2px solid transparent;
}
.btn-gradient-filled:hover {
    opacity: 0.9;
}

/* Bordered Gradient (ARTIKEL LAINNYA & KIRIM PESAN) */
.btn-gradient-border {
    background-color: #fff;
    color: #46074E;
    border: 2px solid #46074E; 
}
.btn-gradient-border:hover {
    background-color: #f0f0f0;
}

.contact-buttons-wrapper {
    margin-top: 40px;
    display: flex;
    justify-content: center;
    gap: 20px;
}


/* === RESPONSIVE ADJUSTMENTS === */
@media (max-width: 992px) {
    /* Hero */
    #hero-image {
        height: 420px;
        padding: 50px 40px;
        align-items: flex-end; 
    }
    .hero-text-overlay {
        margin-left: 0;
        margin-top: 0;
    }
    .hero-text-overlay h1:last-child {
        font-size: 26px;
    }

    /* Articles */
    .latest-article-item {
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
        padding-bottom: 30px;
    }
    .latest-article-item img {
        width: 100%;
        height: 180px;
        margin-bottom: 15px;
    }
    .latest-article-item > div {
        padding-left: 0;
    }

    /* Contact Buttons */
    .contact-buttons-wrapper {
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }
    .btn-gradient-filled, .btn-gradient-border {
        width: 80%;
        max-width: 300px;
        text-align: center;
    }
}

@media (max-width: 576px) {
    #hero-image {
        height: 360px;
        padding: 30px 25px;
    }
    .hero-text-overlay h1:last-child {
        font-size: 20px;
    }
}
</style>


<section id="hero-image">
    <img src="{{ asset('image/images/artikel.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/1000x580/5e007d/ffffff?text=Hero+Image';" alt="Artikel Utama" class="hero-background-img">
    <div class="hero-text-overlay">
        <h1 class="label">TIPS</h1> 
        <h1>
            <a href="{{ url('/artikel/beasiswa') }}" class="artikel-link">
                Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa
            </a>
        </h1>
    </div>
</section>


<section id="daftar-artikel" class="py-5">
    <div class="container" style="max-width: 1100px;">
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                {{-- Card 1 (Tupai) --}}
                <a href="#" class="text-decoration-none text-dark">
                    <div class="card featured-article h-100">
                        <img src="{{ asset('image/images/tupai.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/405x230/F39C12/ffffff?text=Artikel+Tupai';" class="card-img-top" alt="Artikel Featured 1">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-0">
                                Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa
                            </h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6">
                {{-- Card 2 (Becak) --}}
                <a href="#" class="text-decoration-none text-dark">
                    <div class="card featured-article h-100">
                        <img src="{{ asset('image/images/becak.png') }}" onerror="this.onerror=null; this.src='https://placehold.co/405x230/3498DB/ffffff?text=Artikel+Becak';" class="card-img-top" alt="Artikel Featured 2">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-0">
                                5 Langkah Persiapan Penting Sebelum Mendaftar Beasiswa Luar Negeri
                            </h6>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <hr class="mb-4" style="border-top: 1px solid #ddd;">
        <h6 class="fw-bold mb-4 text-uppercase" style="letter-spacing: 1px; color: #444;">Artikel Terbaru</h6>

        <div class="row justify-content-center">
            <div class="col-12">
                @for ($i = 1; $i <= 5; $i++)
                    <a href="#" class="latest-article-item"> 
                        <img src="{{ asset('image/images/terbaru' . $i . '.png') }}" 
                            onerror="this.onerror=null; this.src='https://placehold.co/320x200/5e007d/ffffff?text=Artikel+' + {{ $i }};"
                            alt="Artikel {{ $i }}">
                        <div>
                            <h6 class="fw-bold mb-1">
                                Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa
                            </h6>
                            <p class="text-muted mb-0">
                                Selasa, 18 Feb 2020 12:01 WIB
                            </p>
                        </div>
                    </a>
                @endfor
                <div class="latest-article-item" style="border-bottom:none;"></div>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-5">
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <li class="page-item disabled"><a class="page-link" href="#">&larr;</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                    <li class="page-item"><a class="page-link" href="#">5</a></li>
                    <li class="page-item"><a class="page-link" href="#">&rarr;</a></li>
                </ul>
            </nav>
        </div>
    </div>
</section>

{{-- === HUBUNGI KAMI SECTION (UPDATED) === --}}
<section id="contact">
    <div class="container">
        {{-- Tombol ARTIKEL LAINNYA (menggunakan class btn-gradient-border) --}}
        <a href="{{ url('/artikel') }}" class="btn-gradient-border mb-5">ARTIKEL LAINNYA <i class="fas fa-arrow-right"></i></a>

        <h2 class="mt-5">HUBUNGI KAMI</h2>
        <h3>KANTOR PUSAT</h3>
        
        <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
        <p>Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>
        <p>Hotline: +6281519040071 / +628111998167</p>


        <div class="contact-buttons-wrapper mt-5">
            {{-- Tombol LOKASI KAMI (Filled Gradient) --}}
            <a href="#" target="_blank" class="btn-gradient-filled">LOKASI KAMI</a>

            {{-- Tombol KIRIM PESAN (Bordered Gradient) --}}
            <a href="#" class="btn-gradient-border">KIRIM PESAN</a>
        </div>
    </div>
</section>


@endsection