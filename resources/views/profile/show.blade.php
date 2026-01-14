@extends('layouts.app')

@php($igShell = true)

@section('title', $user->Username . ' | Profil')

@section('ig_content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mb-4 p-4">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <img src="{{ $user->Avatar ? asset($user->Avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->NamaLengkap) }}" class="avatar-md" alt="avatar">
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h4 class="mb-0">{{ $user->Username }}</h4>
                        @if($isOwner)
                        <a href="/settings/profile" class="btn btn-sm btn-outline-secondary">Edit Profil</a>
                        @endif
                    </div>
                    <div class="d-flex gap-4 mt-2 text-muted">
                        <span><strong>{{ $fotos->total() }}</strong> postingan</span>
                        <span><strong>{{ $totalLikes }}</strong> likes</span>
                    </div>
                    <div class="mt-2">
                        <strong>{{ $user->NamaLengkap }}</strong>
                        @if($user->Bio)
                        <div class="text-muted" style="white-space: pre-line;">{{ $user->Bio }}</div>
                        @endif
                        @if($user->Alamat)
                        <div class="small text-muted">📍 {{ $user->Alamat }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if($fotos->count())
        <div class="row g-3">
            @foreach($fotos as $foto)
            <div class="col-4">
                <a href="/gallery/{{ $foto->FotoID }}" class="d-block position-relative">
                    <div class="ratio ratio-1x1 bg-light border">
                        <img src="{{ asset($foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}" class="w-100 h-100" style="object-fit: cover;">
                    </div>
                    <div class="position-absolute top-0 start-0 end-0 bottom-0 d-flex justify-content-center align-items-center text-white fw-semibold" style="background: rgba(0,0,0,0.35); opacity:0; transition: opacity 0.2s;">
                        ❤️ {{ $foto->likes_count }} &nbsp; 💬 {{ $foto->komentars_count }}
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $fotos->links() }}
        </div>
        @else
        <div class="alert alert-info text-center">
            Belum ada foto yang diunggah.
        </div>
        @endif
    </div>
</div>
@endsection
