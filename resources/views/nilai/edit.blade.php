@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Edit Data Nilai</h2>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                {{ session('error') }}
            </div>
        @endif

        <form action="/nilai/update/{{ $idKelas }}/{{ $nilai->id }}" method="post">
            @csrf
            
            <div class="form-group">
                <label for="mengajar_id">Guru Mapel</label>
                <select name="mengajar_id" id="mengajar_id" required>
                    @foreach ($mengajar as $each)
                        <option value="{{ $each->id }}" @selected($each->id == $nilai->mengajar_id)>
                            {{ $each->mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="siswa_id">Siswa</label>
                <select name="siswa_id" id="siswa_id" required>
                    @foreach ($siswa as $each)
                        <option value="{{ $each->id }}" @selected($each->id == $nilai->siswa_id)>
                            {{ $each->nama_siswa }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="uh">UH</label>
                <input type="number" name="uh" id="uh" min="0" max="100" value="{{ $nilai->uh }}" required>
            </div>

            <div class="form-group">
                <label for="uts">UTS</label>
                <input type="number" name="uts" id="uts" min="0" max="100" value="{{ $nilai->uts }}" required>
            </div>

            <div class="form-group">
                <label for="uas">UAS</label>
                <input type="number" name="uas" id="uas" min="0" max="100" value="{{ $nilai->uas }}" required>
            </div>

            <button class="button-submit" type="submit">Ubah</button>
        </form>
    </div>
@endsection