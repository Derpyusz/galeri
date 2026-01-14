@extends('layouts.app')

@section('title', 'Album Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Album Saya</h2>
    <a href="/albums/create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Buat Album Baru
    </a>
</div>

@if($albums->count() > 0)
<div class="row">
    @foreach($albums as $album)
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $album->NamaAlbum }}</h5>
                @if($album->Deskripsi)
                <p class="card-text">{{ Str::limit($album->Deskripsi, 100) }}</p>
                @endif
                <p class="text-muted small">
                    <strong>Total Foto:</strong> {{ $album->fotos_count }}<br>
                    <strong>Dibuat:</strong> {{ \Carbon\Carbon::parse($album->TanggalDibuat)->format('d M Y') }}
                </p>
                <div class="d-flex gap-2">
                    <a href="/albums/{{ $album->AlbumID }}" class="btn btn-sm btn-primary">Lihat</a>
                    <a href="/albums/{{ $album->AlbumID }}/edit" class="btn btn-sm btn-warning">Edit</a>
                    <form action="/albums/{{ $album->AlbumID }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus album ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="alert alert-info text-center">
    <h4>Belum ada album</h4>
    <p>Buat album pertama Anda untuk mengorganisir foto-foto Anda!</p>
    <a href="/albums/create" class="btn btn-primary">Buat Album</a>
</div>
@endif
@endsection
