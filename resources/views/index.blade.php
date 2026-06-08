<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Penilaian Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>
<body>

    <div class="login-wrapper">
        <div class="login-sidebar">
            <div class="sidebar-content">
                <img src="{{ asset('img/logo-smk.png') }}" alt="Logo" class="school-logo" style="display:none; /* Munculkan jika ada logo */">
                <h1>Sistem Penilaian Digital</h1>
                <h3>SMK Negeri 12 Cibinong</h3>
                <p>Kompeten - Adaptif - Mandiri - Inovatif</p>
                {{-- <p>Pusat Inovasi & Vokasi</p> --}}
            </div>
            <div class="sidebar-footer">
                &copy; {{ date('Y') }} - Adlin Naufal Hakim & Muhammad Hisyam Dzakhwan | SMKN 12 Cibinong
            </div>
        </div>

        <div class="login-main">
            <div class="login-card">
                <h2>Selamat Datang</h2>
                <p class="subtitle">Silakan pilih posisi Anda untuk melanjutkan akses</p>

                <div class="role-selector">
                    <button onclick="tampilkan_login_admin()" class="btn-role active">Admin</button>
                    <button onclick="tampilkan_login_guru()" class="btn-role">Guru</button>
                    <button onclick="tampilkan_login_siswa()" class="btn-role">Siswa</button>
                </div>

                <div id="login_admin" class="container-login">
                    <div class="form-header">
                        <h3>Login sebagai <span>Admin</span></h3>
                        @if(session('error'))
                            <p class="text-danger">{{ session('error') }}</p>
                        @endif
                    </div>
                    <form action="/login_admin" method="post">
                        @csrf
                        <div class="form-group">
                            <label>Kode Admin</label>
                            <input type="text" name="kode_admin" placeholder="Masukkan kode admin" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn-submit">Masuk Aplikasi</button>
                    </form>
                </div>

                <div id="login_guru" class="container-login" style="display: none">
                    <div class="form-header">
                        <h3>Login sebagai <span>Guru</span></h3>
                        @if(session('error'))
                            <p class="text-danger">{{ session('error') }}</p>
                        @endif
                    </div>
                    <form action="/login_guru" method="post">
                        @csrf
                        <div class="form-group">
                            <label>NIP</label>
                            <input type="text" name="nip" placeholder="Masukkan NIP Anda" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn-submit">Masuk Aplikasi</button>
                    </form>
                </div>

                <div id="login_siswa" class="container-login" style="display: none">
                    <div class="form-header">
                        <h3>Login sebagai <span>Siswa</span></h3>
                        @if(session('error'))
                            <p class="text-danger">{{ session('error') }}</p>
                        @endif
                    </div>
                    <form action="/login_siswa" method="post">
                        @csrf
                        <div class="form-group">
                            <label>NIS</label>
                            <input type="text" name="nis" placeholder="Masukkan NIS Anda" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn-submit">Masuk Aplikasi</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        const buttons = document.querySelectorAll('.btn-role');
        buttons.forEach(btn => {
            btn.addEventListener('click', function() {
                buttons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>