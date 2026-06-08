@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Edit Data Siswa</h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" style="display: block; width: 100%; max-width: 100%; transform: none; left: 0;">
                @foreach ($errors->all() as $error)
                    <p class="text-danger" style="margin: 4px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/siswa/update/{{ $siswa->id }}" method="post">
            @csrf
            
            <div class="form-group">
                <label for="nis">NIS</label>
                <input type="text" name="nis" value="{{ $siswa->nis }}" id="nis" required>
            </div>

            <div class="form-group">
                <label for="nama_siswa">Nama Siswa</label>
                <input type="text" name="nama_siswa" value="{{ $siswa->nama_siswa }}" id="nama_siswa" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="jk" value="L" @checked($siswa->jk == 'L') required> Laki-laki
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="jk" value="P" @checked($siswa->jk == 'P') required> Perempuan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" rows="3" id="alamat" required>{{ $siswa->alamat }}</textarea>
            </div>

            <div class="form-group">
                <label for="kelas_id">Kelas</label>
                <select name="kelas_id" id="kelas_id" required>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}" @selected($siswa->kelas_id == $k->id)> 
                            {{ $k->kelas }} {{ $k->jurusan }} {{ $k->rombel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" value="{{ $siswa->password }}" id="password" required>
            </div>

            <button class="button-submit" type="submit">Ubah</button>
        </form>
    </div>
@endsection