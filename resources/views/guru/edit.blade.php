@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Edit Data Guru</h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" style="display: block; width: 100%; max-width: 100%; transform: none; left: 0;">
                @foreach ($errors->all() as $error)
                    <p class="text-danger" style="margin: 4px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/guru/update/{{ $guru->id }}" method="post">
            @csrf
            
            <div class="form-group">
                <label for="nip">NIP</label>
                <input type="text" name="nip" value="{{ $guru->nip }}" id="nip" required>
            </div>

            <div class="form-group">
                <label for="nama_guru">Nama Guru</label>
                <input type="text" name="nama_guru" value="{{ $guru->nama_guru }}" id="nama_guru" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="jk" value="L" @checked($guru->jk == 'L') required> Laki-laki
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="jk" value="P" @checked($guru->jk == 'P') required> Perempuan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" rows="3" id="alamat" required>{{ $guru->alamat }}</textarea>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" value="{{ $guru->password }}" id="password" required>
            </div>

            <button class="button-submit" type="submit">Ubah</button>
        </form>
    </div>
@endsection