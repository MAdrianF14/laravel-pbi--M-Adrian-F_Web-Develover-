<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kota Bekasi - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .task-content {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <header>
        <h1>Bekasi</h1>
        <p>
            Kota metropolitan yang terletak di Provinsi <strong>Jawa Barat</strong>, dan merupakan bagian dari megapolitan <strong>Jabodetabek</strong>...
        </p>
        <nav id="mainNav">
            <ul>
                <li><a href="{{ route('home') }}">Home (Bekasi)</a></li>
                <li><a href="{{ route('about') }}">About Me</a></li>
            </ul>
        </nav>
        <button id="menuToggle">☰</button>
    </header>
    
    <main>
        <div id="content">
            @yield('content')
        </div>
        <aside>
            @yield('aside')
        </aside>
    </main>

    <footer>
        <p>&copy; 2025 Kota Bekasi. Semua hak cipta dilindungi.</p>
        <p>Dibuat sebagai tugas web pemrograman Luarsekolah.</p>
        <div>
            <a href="#">Facebook</a> |
            <a href="#">Instagram</a> |
            <a href="#">Twitter</a>
        </div>
    </footer>
    
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
