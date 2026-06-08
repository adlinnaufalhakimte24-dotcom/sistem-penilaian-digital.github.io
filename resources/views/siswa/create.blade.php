@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Tambah Data Siswa</h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" style="display: block; width: 100%; max-width: 100%; transform: none; left: 0;">
                @foreach ($errors->all() as $error)
                    <p class="text-danger" style="margin: 4px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/siswa/store" method="post">
            @csrf
            
            <div class="form-group">
                <label for="nis">NIS</label>
                <input type="text" name="nis" id="nis" required placeholder="Masukkan NIS siswa">
            </div>

            <div class="form-group">
                <label for="nama_siswa">Nama Siswa</label>
                <input type="text" name="nama_siswa" id="nama_siswa" required placeholder="Masukkan nama lengkap">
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
                <textarea name="alamat" rows="3" id="alamat" required placeholder="Masukkan alamat lengkap siswa"></textarea>
            </div>

            <div class="form-group">
                <label for="kelas_id">Kelas</label>
                <select name="kelas_id" id="kelas_id" required>
                    <option value="" disabled selected>-- Pilih Kelas & Jurusan --</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->kelas }} {{ $k->jurusan }} {{ $k->rombel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required placeholder="Masukkan password akun siswa">
            </div>

            <button class="button-submit" type="submit">Simpan</button>
        </form>
    </div>
@endsection