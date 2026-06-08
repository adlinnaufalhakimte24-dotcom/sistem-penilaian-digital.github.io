@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Tambah Data Mengajar</h2>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                {{ session('error') }}
            </div>
        @endif

        <form action="/mengajar/store" method="post">
            @csrf
            
            <div class="form-group">
                <label for="guru_id">Guru</label>
                <select name="guru_id" id="guru_id" required>
                    <option value="" disabled selected>-- Pilih Guru Pengajar --</option>
                    @foreach ($guru as $g)
                        <option value="{{ $g->id }}">{{ $g->nama_guru }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="mapel_id">Mata Pelajaran</label>
                <select name="mapel_id" id="mapel_id" required>
                    <option value="" disabled selected>-- Pilih Mata Pelajaran --</option>
                    @foreach ($mapel as $m)
                        <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="kelas_id">Kelas</label>
                <select name="kelas_id" id="kelas_id" required>
                    <option value="" disabled selected>-- Pilih Kelas Target --</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->kelas }} {{ $k->jurusan }} {{ $k->rombel }} </option>
                    @endforeach
                </select>
            </div>

            <button class="button-submit" type="submit">Simpan</button>
        </form>
    </div>
@endsection