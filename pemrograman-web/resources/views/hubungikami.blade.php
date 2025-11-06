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
        text-shadow: 2px 2px 6px rgba(137, 137, 137, 0.5);
    }

    /* === CONTACT FORM SECTION STYLES === */
    #contact-form {
        padding: 80px 0;
        background-color: #fff;
    }

    .form-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .form-title {
        font-size: 24   px;
        font-weight: 600;
        color: #535252ff;
        margin-bottom: 40px;
        text-transform: uppercase;
    }

    .form-row {
        display: flex;
        gap: 40px;
        margin-bottom: 25px;
    }

    .form-group {
        flex: 1;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #353535ff;
        margin-bottom: 5px;
    }

    .form-control {
        width: 100%;
        padding: 10px 0;
        border: none;
        border-bottom: 1px solid #ccc;
        font-size: 16px;
        outline: none;

    }


    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .captcha-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 50px;
    }

    /* Captcha Placeholder Style */
    .recaptcha-placeholder {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 4px;
        font-size: 14px;
        color: #575757ff;
        width: 250px;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.05);
    }

    .recaptcha-placeholder input[type="checkbox"] {
        margin: 0;
    }

    /* Submit Button Style (Sesuai dengan gambar) */
    .submit-btn {
        padding: 10px 30px;
        font-size: 14px;
        font-weight: 500;
        color: #46074e; /* Warna ungu */
        background-color: transparent;
        border: 1px solid #46074e; 
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .submit-btn:hover {
        color: #fff;
        background-color: #46074e;
    }

    /* === LOCATION SECTION STYLES === */
    #location-section {
        padding: 80px 0;
        background-color: #f9f9f9;
        border-top: 1px solid #eee;
    }
    
    .location-title {
        font-size: 24px;
        font-weight: 600;
        color: #333;
        margin-bottom: 40px;
        text-transform: uppercase;
    }

    .location-card {
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .location-card:last-child {
        border-bottom: none;
    }

    .location-card h3 {
        font-size: 18px;
        font-weight: 600;
        color: #46074e;
        margin-bottom: 15px;
    }

    .location-card p {
        font-size: 16px;
        line-height: 1.6;
        color: #555;
        margin: 5px 0;
    }
    
    .location-card p strong {
        font-weight: 600;
        color: #333;
    }


    /* Responsive Adjustments */
    @media (max-width: 768px) {
        #hero-image {
            height: 350px;
            padding: 20px;
            align-items: center;
        }
        .hero-text-overlay {
            font-size: 30px;
        }
        .form-row {
            flex-direction: column;
            gap: 20px;
        }
        .captcha-row {
            flex-direction: column;
            gap: 20px;
            align-items: flex-start;
        }
        .recaptcha-placeholder {
            width: 100%;
            justify-content: space-between;
        }
        .submit-btn {
            width: 100%;
        }
        #contact-form, #location-section {
            padding: 40px 0;
        }
    }

</style>

<!-- ====== HERO IMAGE ====== -->
<section id="hero-image">
    <img src="{{ asset('image/images/hubungikami.png') }}" alt="Tentang Kami Inaklug" class="hero-background-img">
    <div class="hero-text-overlay">hubungi Kami</div>
</section>

<!-- ====== CONTACT FORM SECTION ====== -->
<section id="contact-form">
    <div class="form-container">
        <h2 class="form-title">KIRIM PESAN</h2>
        
        <form action="#" method="POST">
            <!-- First Row: Nama* and E-Mail* -->
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Nama*</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Nama lengkap Anda" required>
                </div>
                <div class="form-group">
                    <label for="email">E-Mail*</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Alamat E-mail Anda" required>
                </div>
            </div>

            <!-- Second Row: Perusahaan / Organisasi and Telepon -->
            <div class="form-row">
                <div class="form-group">
                    <label for="company">Perusahaan / Organisasi</label>
                    <input type="text" id="company" name="company" class="form-control" placeholder="Nama Perusahaan / Organisasi">
                </div>
                <div class="form-group">
                    <label for="phone">Telepon</label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Nomor telepon Anda">
                </div>
            </div>

            <!-- Third Row: Isi Pesan* (Full Width) -->
            <div class="form-row">
                <div class="form-group" style="flex: 100%;">
                    <label for="message">Isi Pesan*</label>
                    <textarea id="message" name="message" class="form-control" placeholder="Isi pesan Anda ..." required></textarea>
                </div>
            </div>

            <!-- Captcha and Submit Button Row -->
            <div class="captcha-row">
                <!-- Placeholder for ReCAPTCHA. In a real application, you would replace this div with the actual reCAPTCHA implementation. -->
                <div class="recaptcha-placeholder">
                    <input type="checkbox" id="robot-check"> 
                    <label for="robot-check" style="margin:0;">I'm not a robot</label>
                    <a href="#" style="color:#666; font-size:10px; margin-left: 10px;">Privacy - Terms</a>
                </div>
                
                <button type="submit" class="submit-btn">KIRIM PESAN</button>
            </div>
        </form>
    </div>
</section>

<!-- ====== LOCATION SECTION ====== -->
<section id="location-section">
    <div class="form-container">
        <h2 class="location-title">LOKASI KAMI</h2>

        <div class="location-card">
            <h3>KANTOR PUSAT</h3>
            <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
            <p><strong>Phone</strong> : (+62 21) 398 38706 - <strong>Fax</strong>: (+62 21) 316 1701</p>
            <p><strong>Hotline</strong>: +6281519040071 / +62811998167</p>
        </div>

        <div class="location-card">
            <h3>KANTOR CABANG</h3>
            <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
            <p><strong>Phone</strong> : (+62 21) 398 38706 - <strong>Fax</strong>: (+62 21) 316 1701</p>
            <p><strong>Hotline</strong>: +6281519040071 / +62811998167</p>
        </div>
        
    </div>
</section>


@endsection
