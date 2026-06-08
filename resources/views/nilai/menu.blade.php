@extends('layout.main')

@section('content')
    <div class="page-header">
        <h2>Penilaian Kelas</h2>
    </div>
    
    <p style="color: var(--text-muted); margin-bottom: 25px;">
        Pilih kelas di bawah ini untuk mengelola rekapitulasi nilai siswa:
    </p>

    <div class="classes-grid">
        @forelse ($kelas as $k)
            <div class="class-card">
                <div class="class-icon">🏫</div>
                <a href="/nilai/kelas/{{ $k->id }}" class="class-name">
                    {{ $k->kelas }} {{ $k->jurusan }} {{ $k->rombel }}
                </a>
                <a href="/nilai/kelas/{{ $k->id }}" class="btn-view-grade">Kelola Nilai</a>
            </div>
        @empty
            <div class="class-card" style="grid-column: 1 / -1; height: auto; padding: 40px; border-style: dashed;">
                <div class="class-icon" style="font-size: 2.5rem;">⚠️</div>
                <h3 style="color: var(--text-dark); margin-bottom: 8px;">Belum Ada Tugas Mengajar</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem;">
                    Anda belum mendapatkan plotting kelas dan mata pelajaran dari Admin.
                </p>
            </div>
        @endforelse
    </div>
@endsection