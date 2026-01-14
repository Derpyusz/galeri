@extends('layouts.app')

@section('title', 'Edit Foto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Edit Foto</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="/gallery/{{ $foto->FotoID }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="judul_foto" class="form-label">Judul Foto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('judul_foto') is-invalid @enderror" 
                               id="judul_foto" name="judul_foto" value="{{ old('judul_foto', $foto->JudulFoto) }}" required>
                        @error('judul_foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi_foto" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi_foto') is-invalid @enderror" 
                                  id="deskripsi_foto" name="deskripsi_foto" rows="4">{{ old('deskripsi_foto', $foto->DeskripsiFoto) }}</textarea>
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
                                    {{ old('album_id', $foto->AlbumID) == $album->AlbumID ? 'selected' : '' }}>
                                {{ $album->NamaAlbum }}
                            </option>
                            @endforeach
                        </select>
                        @error('album_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Baru (Opsional)</label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                               id="foto" name="foto" accept="image/*">
                        @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Kosongkan jika tidak ingin mengganti foto. Format: JPEG, PNG, JPG, GIF (Maksimal 2MB)
                        </small>
                        @if($foto->LokasiFile)
                        <div class="mt-2">
                            <img src="{{ asset($foto->LokasiFile) }}" alt="Current photo" class="img-thumbnail" style="max-height: 200px;">
                        </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/gallery/{{ $foto->FotoID }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning">Perbarui Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
