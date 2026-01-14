@extends('layouts.app')

@php($igShell = true)

@section('title', 'Beranda')

@section('ig_right')
@auth
<div class="d-flex align-items-center gap-3 mb-4">
    <img src="{{ Auth::user()->Avatar ? asset(Auth::user()->Avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->NamaLengkap) }}" class="avatar-sm" alt="avatar">
    <div class="flex-grow-1">
        <div class="fw-semibold">{{ Auth::user()->Username }}</div>
        <div class="text-muted small">{{ Auth::user()->NamaLengkap }}</div>
    </div>
    <a class="small text-decoration-none" href="{{ route('profile.show', ['username' => Auth::user()->Username]) }}">Profil</a>
</div>
@endauth

<div class="d-flex justify-content-between align-items-center mb-2">
    <div class="text-muted small fw-semibold">Disarankan untuk Anda</div>
    <a class="small text-decoration-none text-muted" href="#">Lihat semua</a>
</div>

<div class="d-flex flex-column gap-3">
    @foreach(($suggestedUsers ?? collect()) as $u)
    <div class="d-flex align-items-center gap-2">
        <img src="{{ $u->Avatar ? asset($u->Avatar) : 'https://ui-avatars.com/api/?name='.urlencode($u->NamaLengkap) }}" class="avatar-sm" alt="avatar">
        <div class="flex-grow-1">
            <a class="fw-semibold small text-decoration-none text-dark" href="{{ route('profile.show', ['username' => $u->Username]) }}">{{ $u->Username }}</a>
            <div class="text-muted small">Pengguna baru</div>
        </div>
        <a class="small text-decoration-none" href="{{ route('profile.show', ['username' => $u->Username]) }}">Lihat</a>
    </div>
    @endforeach
</div>

<div class="text-muted small mt-4">
    Tentang · Bantuan · Privasi · Ketentuan<br>
    © {{ date('Y') }} InstaFoto
</div>
@endsection

@section('ig_content')
<div class="d-flex flex-column gap-4">
    <div class="d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">Beranda</h5>
        @auth
        <a href="/gallery/create" class="btn btn-sm btn-primary">Buat</a>
        @endauth
    </div>

@if($fotos->count() > 0)
    @foreach($fotos as $foto)
    <div class="card photo-card">
        <div class="card-body pb-0">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ $foto->user->Avatar ? asset($foto->user->Avatar) : 'https://ui-avatars.com/api/?name='.urlencode($foto->user->NamaLengkap) }}" class="avatar-sm" alt="avatar">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('profile.show', ['username' => $foto->user->Username]) }}" class="fw-semibold text-dark text-decoration-none">{{ $foto->user->Username }}</a>
                            <span class="text-muted small">•</span>
                            <span class="text-muted small">{{ \Carbon\Carbon::parse($foto->TanggalUnggah)->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                @auth
                @if($foto->UserID == Auth::id())
                <div class="dropdown">
                    <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">•••</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/gallery/{{ $foto->FotoID }}/edit">Edit</a></li>
                        <li>
                            <form action="/gallery/{{ $foto->FotoID }}" method="POST" onsubmit="return confirm('Hapus foto ini?');">
                                @csrf @method('DELETE')
                                <button class="dropdown-item text-danger" type="submit">Hapus</button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endif
                @endauth
            </div>
        </div>
        <a href="/gallery/{{ $foto->FotoID }}">
            <img src="{{ asset($foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}" class="w-100" style="max-height: 550px; object-fit: cover;">
        </a>
        <div class="card-body pt-3">
            <div class="d-flex align-items-center gap-3 mb-2">
                @auth
                <form action="/like" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="foto_id" value="{{ $foto->FotoID }}">
                    <button class="btn btn-sm {{ in_array($foto->FotoID, $likedIds ?? []) ? 'btn-danger' : 'btn-outline-danger' }}" type="submit">
                        ❤️
                    </button>
                </form>
                @endauth
                <span class="fw-semibold">{{ $foto->likes_count }} likes</span>
                <span class="text-muted small">💬 {{ $foto->komentars_count }} komentar</span>
            </div>
            <div class="mb-2">
                <span class="fw-semibold">{{ $foto->user->Username }}</span>
                <span>{{ $foto->JudulFoto }}</span>
            </div>
            <a href="/gallery/{{ $foto->FotoID }}" class="text-muted small text-decoration-none">Lihat detail & komentar</a>
        </div>
    </div>
    @endforeach
<div class="d-flex justify-content-center mt-4">
    {{ $fotos->links() }}
</div>
@else
<div class="alert alert-info text-center">
    <h4>Belum ada foto</h4>
    <p>Mulai dengan mengunggah foto pertama Anda!</p>
    @auth
    <a href="/gallery/create" class="btn btn-primary">Tambah Foto</a>
    @else
    <a href="/register" class="btn btn-primary">Daftar Sekarang</a>
    @endauth
</div>
@endif
@endsection
