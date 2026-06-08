@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Tambah Data Kelas</h2>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                {{ session('error') }}
            </div>
        @endif

        <form action="/kelas/store" method="post">
            @csrf
            
            <div class="form-group">
                <label for="kelas">Kelas</label>
                <select name="kelas" id="kelas" required>
                    <option value="" disabled selected>-- Pilih Tingkat Kelas --</option>
                    @foreach ($tingkat_kelas as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <select name="jurusan" id="jurusan" required>
                    <option value="" disabled selected>-- Pilih Jurusan --</option>
                    @foreach ($jurusan as $j)
                        <option value="{{ $j }}">{{ $j }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="rombel">Rombel</label>
                <input type="number" name="rombel" max="4" min="1" id="rombel" required placeholder="Contoh: 1">
            </div>

            <button class="button-submit" type="submit">Simpan</button>
        </form>
    </div>
@endsection