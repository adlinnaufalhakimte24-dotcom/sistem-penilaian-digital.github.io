@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Tambah Data Guru</h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" style="display: block; width: 100%; max-width: 100%; transform: none; left: 0;">
                @foreach ($errors->all() as $error)
                    <p class="text-danger" style="margin: 4px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/guru/store" method="post">
            @csrf

            <div class="form-group">
                <label for="nip">NIP</label>
                <input type="text" id="nip" name="nip" required placeholder="Masukkan NIP guru">
            </div>

            <div class="form-group">
                <label for="nama_guru">Nama Guru</label>
                <input type="text" id="nama_guru" name="nama_guru" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="jk" value="L" required> Laki-laki
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="jk" value="P" required> Perempuan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" required placeholder="Masukkan alamat tinggal"></textarea>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Masukkan password akun">
            </div>

            <button type="submit" class="button-submit" name="button">Simpan</button>
        </form>
    </div>
@endsection