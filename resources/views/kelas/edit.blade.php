@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Edit Data Kelas</h2>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                {{ session('error') }}
            </div>
        @endif

        <form action="/kelas/update/{{ $kelas->id }}" method="post">
            @csrf
            
            <div class="form-group">
                <label for="kelas">Kelas</label>
                <select name="kelas" id="kelas" required>
                    @foreach ($tingkat_kelas as $k)
                        <option value="{{ $k }}" @selected($kelas->kelas == $k)>
                            {{ $k }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <select name="jurusan" id="jurusan" required>
                    @foreach ($jurusan as $j)
                        <option value="{{ $j }}" @selected($kelas->jurusan == $j)>
                            {{ $j }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="rombel">Rombel</label>
                <input type="number" name="rombel" max="4" min="1" value="{{ $kelas->rombel }}" id="rombel" required>
            </div>

            <button class="button-submit" type="submit">Ubah</button>
        </form>
    </div>
@endsection