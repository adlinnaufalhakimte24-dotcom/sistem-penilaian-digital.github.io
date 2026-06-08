@extends('layout.main')
@section('content')
    <div class="container-form">
        <div class="page-header">
            <h2>Edit Data Mapel</h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" style="display: block; width: 100%; max-width: 100%; transform: none; left: 0;">
                @foreach ($errors->all() as $error)
                    <p class="text-danger" style="margin: 4px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/mapel/update/{{ $mapel->id }}" method="post">
            @csrf
            
            <div class="form-group">
                <label for="nama_mapel">Mata Pelajaran</label>
                <input type="text" name="nama_mapel" id="nama_mapel" value="{{ $mapel->nama_mapel }}" required>
            </div>

            <button class="button-submit" type="submit">Ubah</button>
        </form>
    </div>
@endsection