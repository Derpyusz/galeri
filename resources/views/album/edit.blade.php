@extends('layouts.app')

@section('title', 'Edit Album')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Edit Album</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="/albums/{{ $album->AlbumID }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nama_album" class="form-label">Nama Album <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_album') is-invalid @enderror" 
                               id="nama_album" name="nama_album" value="{{ old('nama_album', $album->NamaAlbum) }}" required>
                        @error('nama_album')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $album->Deskripsi) }}</textarea>
                        @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/albums" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning">Perbarui Album</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
