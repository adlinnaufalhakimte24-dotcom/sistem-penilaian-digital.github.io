<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Penilaian Siswa - Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="main-header">
        <div class="header-brand">
            <h2>Sistem Penilaian <span>SMKN 12 Cibinong</span></h2>
        </div>
        <nav class="menu">
            <a href="/home" class="{{ Request::is('home') ? 'active' : '' }}">BERANDA</a>
            @if (session('role') == 'admin')
                <a href="/guru/index" class="{{ Request::is('guru*') ? 'active' : '' }}">GURU</a>
                <a href="/kelas/index" class="{{ Request::is('kelas*') ? 'active' : '' }}">KELAS</a>
                <a href="/siswa/index" class="{{ Request::is('siswa*') ? 'active' : '' }}">SISWA</a>
                <a href="/mapel/index" class="{{ Request::is('mapel*') ? 'active' : '' }}">MAPEL</a>
                <a href="/mengajar/index" class="{{ Request::is('mengajar*') ? 'active' : '' }}">SESI</a>
            @else
                <a href="/nilai/index" class="{{ Request::is('nilai*') ? 'active' : '' }}">NILAI</a>
            @endif
            <a href="/logout" class="btn-logout">LOGOUT</a>
        </nav>
    </header>

    <main class="content-wrapper">
        <div class="content-card">
            @if(Request::is('home'))
                <div class="welcome-section">
                    <h1>Selamat Datang kembali, <span class="user-highlight">{{ session('nama') ?? 'Admin' }}</span></h1>
                    <p>Anda login sebagai <strong>{{ ucfirst(session('role') ?? 'admin') }}</strong>. Gunakan menu di atas untuk mengelola data penilaian sekolah.</p>
                    
                    <div class="dashboard-grid">
                        <div class="stat-card">
                            <h3>Menu Utama</h3>
                            <p>Akses cepat pengelolaan data akademik sekolah.</p>
                        </div>
                    </div>
                </div>
            @else
                @yield('content')
            @endif
        </main>

    <footer class="main-footer">
        <p>&copy; {{ date('Y') }} - Adlin Naufal Hakim & Muhammad Hisyam Dzakhwan | SMKN 12 Cibinong</p>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>