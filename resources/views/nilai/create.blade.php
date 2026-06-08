@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Tambah Data Nilai</h2>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                {{ session('error') }}
            </div>
        @endif

        <form action="/nilai/store/{{ $idKelas }}" method="post">
            @csrf
            
            <div class="form-group">
                <label for="mengajar_id">Guru Mapel</label>
                <select name="mengajar_id" id="mengajar_id" required>
                    <option value="" disabled selected>-- Pilih Mata Pelajaran --</option>
                    @foreach ($mengajar as $each)
                        <option value="{{ $each->id }}">{{ $each->mapel->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="siswa_id">Siswa</label>
                <select name="siswa_id" id="siswa_id" required>
                    <option value="" disabled selected>-- Pilih Nama Siswa --</option>
                    @foreach ($siswa as $each)
                        <option value="{{ $each->id }}">{{ $each->nama_siswa }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="uh">UH</label>
                <input type="number" name="uh" id="uh" min="0" max="100" required placeholder="0 - 100">
            </div>

            <div class="form-group">
                <label for="uts">UTS</label>
                <input type="number" name="uts" id="uts" min="0" max="100" required placeholder="0 - 100">
            </div>

            <div class="form-group">
                <label for="uas">UAS</label>
                <input type="number" name="uas" id="uas" min="0" max="100" required placeholder="0 - 100">
            </div>

            <button class="button-submit" type="submit">Simpan</button>
        </form>
    </div>
@endsection