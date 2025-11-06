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
        background-color: #000;
        margin-top: -100px; /* biar auto mulai dari paling atas */
        z-index: 1;
    }

    .hero-background-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.7);
    z-index: -1; /* geser ke belakang overlay */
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

    /* PROFIL SECTION */
    #profil {
        padding: 100px 150px 10px;
        background-color: #fff;
        text-align: left;
    }

    #profil h3 {
        font-size: 2.4rem;
        font-weight: 800;
        color: #46074E;
        margin-bottom: 40px;
    }

    #profil p {
        font-size: 1.1rem;
        color: #555;
        line-height: 1.9;
        max-width: 900px;
    }

    /* VISI MISI SECTION */
    #visi-misi {
        padding: 100px 150px;
        background-color: #fff;
    }

    .visi-misi-container {
        display: flex;
        justify-content: space-between;
        gap: 60px;
        flex-wrap: wrap;
        text-align: left;
    }

    .visi-misi-item {
        flex: 1 1 45%;
        display: flex;
        flex-direction: column;
        align-items: flex-start; /* biar semua isi rata kiri */
        padding-left: 10px;
    }

    .visi-misi-item img {
        width: 100%;
        max-width: 500px;
        height: auto;
        border-radius: 12px;
        margin-bottom: 40px;
    }

    .visi-misi-item h3 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #46074E;
        margin-bottom: 20px;
        text-align: left;
        width: 100%;
    }

    .visi-misi-item p {
        font-size: 1.05rem;
        color: #555;
        line-height: 1.8;
        text-align: left;
        width: 100%;
    }

    /* BUTTON */
    .layanan-button-wrapper {
        text-align: left; /* pindahin tombol ke kiri */
        margin-top: 40px;
        padding-left: 0px; /* sejajar sama isi konten */
    }

    .btn-layanan {
        display: inline-block;
        padding: 14px 40px;
        font-size: 1rem;
        font-weight: 500;
        border: 2px solid #46074E;
        border-radius: 40px;
        text-transform: uppercase;
        color: #46074E;
        background-color: #fff;
        transition: all 0.3s ease;
    }

    .btn-layanan:hover {
        background-color: #46074E;
        color: #fff;
    }
    
    /* HUBUNGI KAMI SECTION */
    #hubungi-kami {
        padding: 100px 0;
        text-align: center;
    }

    #hubungi-kami h2 {
        font-size: 2rem;
        font-weight: 500;
        color: #333;
        margin-bottom: 10px;
    }

    #hubungi-kami h3 {
        font-size: 1.2rem;
        font-weight: 400;
        color: #555;
        margin-bottom: 40px;
    }

    #hubungi-kami p {
        font-size: 1.05rem;
        color: #555;
        line-height: 1.8;
        margin: 5px 0;
    }

    .contact-buttons-wrapper {
        margin-top: 40px;
        display: flex;
        justify-content: center;
        gap: 20px;
    }

    .btn-lokasi, .btn-pesan {
        padding: 15px 40px;
        font-size: 1rem;
        font-weight: 500;
        border-radius: 40px;
        text-transform: uppercase;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-lokasi {
        background: linear-gradient(to right, #46074E, #197BD0);
        color: #fff;
        border: 2px solid transparent;
    }

    .btn-lokasi:hover {
        opacity: 0.9;
    }

    .btn-pesan {
        background-color: #fff;
        color: #46074E;
        border: 2px solid #46074E; /* Border sesuai warna ungu */
    }
    
    .btn-pesan:hover {
        background-color: #f0f0f0;
    }
    

    @media (max-width: 992px) {
        #profil, #visi-misi {
            padding: 60px 30px;
        }
        .visi-misi-container {
            flex-direction: column;
            align-items: center;
        }
        .visi-misi-item {
            flex: 1 1 100%;
            align-items: center;
            text-align: center;
            padding-left: 0;
        }
        .layanan-button-wrapper {
            text-align: center;
            padding-left: 0;
        }
        #hubungi-kami {
            padding: 60px 20px;
        }
        .contact-buttons-wrapper {
            flex-direction: column;
            align-items: center;
        }
        .btn-lokasi, .btn-pesan {
            width: 80%;
            max-width: 300px;
            text-align: center;
        }
    }
</style>

<section id="hero-image">
    <img src="{{ asset('image/images/tentangkami.png') }}" alt="Tentang Kami Inaklug" class="hero-background-img">
    <div class="hero-text-overlay">TENTANG KAMI</div>
</section>

<section id="profil" class="container my-5">
    <h3>PROFIL</h3>
    <p>
        Didirikan pada tahun 2018, ini membuktikan bahwa INAKLUG merupakan konsultan pendidikan internasional 
        yang berpengalaman, terbesar, terpercaya dan juga memiliki jam terbang tinggi untuk melayani para anak-anak 
        muda Indonesia untuk menuntut ilmu di berbagai negara maju dunia.
    </p>
</section>

<section id="visi-misi" class="container">
    <div class="visi-misi-container">
        <div class="visi-misi-item">
            <img src="{{ asset('image/images/visi.png') }}" alt="Kegiatan Visi Inaklug">
            <h3>VISI</h3>
            <p>
                Membangun Sumber Daya Indonesia yang mempunyai daya saing tinggi, tangguh secara internasional untuk menghadapi 
                persaingan di era globalisasi serta membangun karakter pemimpin Indonesia masa depan yang tangguh, mandiri, 
                dan profesional.
            </p>
        </div>

        <div class="visi-misi-item">
            <img src="{{ asset('image/images/misi.png') }}" alt="Kegiatan Misi Inaklug">
            <h3>MISI</h3>
            <p>
                Memfasilitasi siswa Indonesia untuk mengenyam pendidikan di berbagai perguruan tinggi di lebih dari 25 negara 
                maju di dunia dengan layanan yang profesional.
            </p>
            <p>
                Memberikan bantuan konsultasi terhadap siswa/i Indonesia dalam mempersiapkan studinya dari berbagai aspek, baik 
                aspek sosial, budaya, maupun pendidikan.
            </p>
        </div>
    </div>

    <div class="layanan-button-wrapper">
        <a href="{{ url('/layanankami') }}" class="btn-layanan">LAYANAN KAMI</a>
    </div>
</section>

<section id="hubungi-kami">
    <h2>HUBUNGI KAMI</h2>
    <h3>KANTOR PUSAT</h3>
    <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
    <p>Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>
    <p>Hotline: +6281519040071 / +62811998167</p>
    
    <div class="contact-buttons-wrapper">
        {{-- Ganti '#' dengan URL lokasi atau link Google Maps yang sesuai --}}
        <a href="#" class="btn-lokasi">LOKASI KAMI</a>
        
        {{-- Ganti '#' dengan URL untuk halaman kontak/kirim pesan yang sesuai --}}
        <a href="#" class="btn-pesan">KIRIM PESAN</a>
    </div>
</section>

@endsection