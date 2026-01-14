@extends('layouts.app')

@section('title', $album->NamaAlbum)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>{{ $album->NamaAlbum }}</h2>
        @if($album->Deskripsi)
        <p class="text-muted">{{ $album->Deskripsi }}</p>
        @endif
        <small class="text-muted">
            Dibuat: {{ \Carbon\Carbon::parse($album->TanggalDibuat)->format('d M Y') }}
        </small>
    </div>
    <div>
        <a href="/albums/{{ $album->AlbumID }}/edit" class="btn btn-warning">Edit Album</a>
        <a href="/gallery/create?album_id={{ $album->AlbumID }}" class="btn btn-primary">Tambah Foto</a>
    </div>
</div>

@if($album->fotos->count() > 0)
<div class="row">
    @foreach($album->fotos as $foto)
    <div class="col-md-3 mb-4">
        <div class="card photo-card shadow-sm">
            <a href="/gallery/{{ $foto->FotoID }}">
                <img src="{{ asset($foto->LokasiFile) }}" class="card-img-top" alt="{{ $foto->JudulFoto }}">
            </a>
            <div class="card-body">
                <h6 class="card-title">{{ Str::limit($foto->JudulFoto, 25) }}</h6>
                <small class="text-muted">
                    {{ \Carbon\Carbon::parse($foto->TanggalUnggah)->format('d M Y') }}
                </small>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="alert alert-info text-center">
    <h4>Album masih kosong</h4>
    <p>Mulai dengan menambahkan foto ke album ini!</p>
    <a href="/gallery/create?album_id={{ $album->AlbumID }}" class="btn btn-primary">Tambah Foto</a>
</div>
@endif
@endsection
