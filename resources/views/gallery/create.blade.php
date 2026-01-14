@extends('layouts.app')

@section('title', 'Tambah Foto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Tambah Foto Baru</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="/gallery" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="judul_foto" class="form-label">Judul Foto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('judul_foto') is-invalid @enderror" 
                               id="judul_foto" name="judul_foto" value="{{ old('judul_foto') }}" required>
                        @error('judul_foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi_foto" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi_foto') is-invalid @enderror" 
                                  id="deskripsi_foto" name="deskripsi_foto" rows="4">{{ old('deskripsi_foto') }}</textarea>
                        @error('deskripsi_foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="album_id" class="form-label">Album (Opsional)</label>
                        <select class="form-select @error('album_id') is-invalid @enderror" 
                                id="album_id" name="album_id">
                            <option value="">Pilih Album</option>
                            @foreach($albums as $album)
                            <option value="{{ $album->AlbumID }}" 
                                    {{ old('album_id', $selectedAlbumId ?? '') == $album->AlbumID ? 'selected' : '' }}>
                                {{ $album->NamaAlbum }}
                            </option>
                            @endforeach
                        </select>
                        @error('album_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            <a href="/albums/create">Buat album baru</a>
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                               id="foto" name="foto" accept="image/*" required>
                        @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Format: JPEG, PNG, JPG, GIF (Maksimal 2MB)
                        </small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/gallery" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Unggah Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
