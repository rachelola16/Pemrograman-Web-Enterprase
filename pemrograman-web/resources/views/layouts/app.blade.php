<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inaklug - Konsultan Pendidikan Internasional')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Ubuntu:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        .navbar {
            background: linear-gradient(to right, #46074E, #197BD0);
            padding: 1rem 2rem;
            opacity: 90%;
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

        /* Tombol daftar online */
        .btn-daftar {
            background: #197BD0;
            color: #fff;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
            margin-left: 15px;
        }

        .btn-daftar:hover {
            background: #105ea3;
        }

        footer {
            background: linear-gradient(to right, #46074E, #197BD0);
            color: #fff;
            padding: 15px 0;
            text-align: center;
            font-size: 0.9rem;
            margin-top: 40px;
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

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navmenu">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="{{ url('/tentangkami') }}" class="nav-link">Tentang Kami</a></li>
                    <li class="nav-item"><a href="{{ url('/layanankami') }}" class="nav-link">Layanan Kami</a></li>
                    <li class="nav-item"><a href="{{ url('/artikel') }}" class="nav-link">Artikel</a></li>
                    <li class="nav-item"><a href="{{ url('/hubungikami') }}" class="nav-link">Hubungi Kami</a></li>

                    <!-- Search bar sebelum tombol daftar -->
                    <form class="search-bar" action="{{ url('/search') }}" method="GET">
                        <button type="submit"><i class="fa fa-search"></i></button>
                        <input type="text" name="query" placeholder="Ketik pencarian..." required>
                    </form>

                    <!-- Tombol daftar -->
                    <button class="btn-daftar">DAFTAR ON-LINE</button>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Konten Halaman --}}
    <main style="margin-top: 100px;">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer>
        <div class="container">
            Copyright © 2025 - Inaklug Indonesia | Hak cipta dilindungi undang-undang
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
