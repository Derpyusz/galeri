@extends('layouts.app')

@section('title', $foto->JudulFoto)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <img src="{{ asset($foto->LokasiFile) }}" class="card-img-top" alt="{{ $foto->JudulFoto }}">
            <div class="card-body">
                <h2 class="card-title">{{ $foto->JudulFoto }}</h2>
                @if($foto->DeskripsiFoto)
                <p class="card-text">{{ $foto->DeskripsiFoto }}</p>
                @endif
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <p class="mb-0">
                            <strong>Oleh:</strong> {{ $foto->user->NamaLengkap }}<br>
                            <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($foto->TanggalUnggah)->format('d M Y') }}
                            @if($foto->album)
                            <br><strong>Album:</strong> {{ $foto->album->NamaAlbum }}
                            @endif
                        </p>
                    </div>
                    @auth
                    @if($foto->UserID == Auth::id())
                    <div>
                        <a href="/gallery/{{ $foto->FotoID }}/edit" class="btn btn-sm btn-warning">Edit</a>
                        <form action="/gallery/{{ $foto->FotoID }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                    @endif
                    @endauth
                </div>
                
                <div class="d-flex gap-3 mb-3">
                    <form action="/like" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="foto_id" value="{{ $foto->FotoID }}">
                        <button type="submit" class="btn {{ $isLiked ? 'btn-danger' : 'btn-outline-danger' }}">
                            ❤️ {{ $foto->likes->count() }}
                        </button>
                    </form>
                    <span class="btn btn-outline-secondary">
                        💬 {{ $foto->komentars->count() }} Komentar
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Komentar ({{ $foto->komentars->count() }})</h5>
            </div>
            <div class="card-body">
                @auth
                <form action="/komentar" method="POST" class="mb-4">
                    @csrf
                    <input type="hidden" name="foto_id" value="{{ $foto->FotoID }}">
                    <div class="mb-2">
                        <textarea class="form-control" name="isi_komentar" rows="3" 
                                  placeholder="Tulis komentar..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Kirim Komentar</button>
                </form>
                @else
                <div class="alert alert-info">
                    <a href="/login">Login</a> untuk menambahkan komentar.
                </div>
                @endauth

                <div class="comments">
                    @forelse($foto->komentars->sortByDesc('TanggalKomentar') as $komentar)
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $komentar->user->NamaLengkap }}</strong>
                                    <small class="text-muted ms-2">
                                        {{ \Carbon\Carbon::parse($komentar->TanggalKomentar)->format('d M Y H:i') }}
                                    </small>
                                </div>
                                @auth
                                @if($komentar->UserID == Auth::id())
                                <form action="/komentar/{{ $komentar->KomentarID }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger" 
                                            onclick="return confirm('Hapus komentar?');">Hapus</button>
                                </form>
                                @endif
                                @endauth
                            </div>
                            <p class="mb-0 mt-2">{{ $komentar->IsiKomentar }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center">Belum ada komentar.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Informasi</h5>
            </div>
            <div class="card-body">
                <p><strong>Total Like:</strong> {{ $foto->likes->count() }}</p>
                <p><strong>Total Komentar:</strong> {{ $foto->komentars->count() }}</p>
                @if($foto->album)
                <p><strong>Album:</strong> <a href="/albums/{{ $foto->album->AlbumID }}">{{ $foto->album->NamaAlbum }}</a></p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
