@extends('layouts.app')

@php($igShell = true)

@section('title', 'Edit Profil')

@section('ig_content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white border-0">
                <h4 class="mb-0">Edit Profil</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3 d-flex align-items-center gap-3">
                        <img src="{{ $user->Avatar ? asset($user->Avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->NamaLengkap) }}" class="avatar-md" alt="avatar">
                        <div>
                            <label class="form-label">Foto Profil</label>
                            <input type="file" name="Avatar" class="form-control @error('Avatar') is-invalid @enderror" accept="image/*">
                            @error('Avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">PNG/JPG/GIF maksimal 2MB.</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="NamaLengkap" class="form-control @error('NamaLengkap') is-invalid @enderror" value="{{ old('NamaLengkap', $user->NamaLengkap) }}" required>
                        @error('NamaLengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bio</label>
                        <textarea name="Bio" rows="3" class="form-control @error('Bio') is-invalid @enderror" placeholder="Ceritakan tentang diri Anda...">{{ old('Bio', $user->Bio) }}</textarea>
                        @error('Bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="Alamat" rows="2" class="form-control @error('Alamat') is-invalid @enderror" placeholder="Kota, negara">{{ old('Alamat', $user->Alamat) }}</textarea>
                        @error('Alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('profile.show', ['username' => $user->Username]) }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
