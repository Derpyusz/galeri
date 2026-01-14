<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Album;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fotos = Foto::with(['user'])
            ->withCount(['likes', 'komentars'])
            ->orderBy('TanggalUnggah', 'desc')
            ->paginate(10);

        $likedIds = [];
        if (Auth::check()) {
            $likedIds = Auth::user()->likes()->pluck('FotoID')->toArray();
        }

        $suggestedUsers = User::query()
            ->when(Auth::check(), fn ($q) => $q->where('UserID', '!=', Auth::id()))
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();
        
        return view('gallery.index', compact('fotos', 'likedIds', 'suggestedUsers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $albums = Album::where('UserID', Auth::id())->get();
        $selectedAlbumId = $request->query('album_id');
        return view('gallery.create', compact('albums', 'selectedAlbumId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul_foto' => 'required|string|max:255',
            'deskripsi_foto' => 'nullable|string',
            'album_id' => 'nullable|exists:gallery_album,AlbumID',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $file = $request->file('foto');
        $filename = time() . '_' . $file->getClientOriginalName();
        // IMPORTANT: simpan ke disk 'public' supaya bisa diakses via /storage/...
        Storage::disk('public')->putFileAs('fotos', $file, $filename);
        
        Foto::create([
            'JudulFoto' => $request->judul_foto,
            'DeskripsiFoto' => $request->deskripsi_foto,
            'TanggalUnggah' => now(),
            'LokasiFile' => 'storage/fotos/' . $filename,
            'AlbumID' => $request->album_id,
            'UserID' => Auth::id(),
        ]);
        
        return redirect('/gallery')->with('success', 'Foto berhasil diunggah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $foto = Foto::with(['user', 'album', 'komentars.user', 'likes.user'])
            ->findOrFail($id);
        
        $isLiked = Auth::check() ? $foto->isLikedBy(Auth::id()) : false;
        
        return view('gallery.show', compact('foto', 'isLiked'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $foto = Foto::findOrFail($id);
        
        if ($foto->UserID != Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        $albums = Album::where('UserID', Auth::id())->get();
        
        return view('gallery.edit', compact('foto', 'albums'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $foto = Foto::findOrFail($id);
        
        if ($foto->UserID != Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        $request->validate([
            'judul_foto' => 'required|string|max:255',
            'deskripsi_foto' => 'nullable|string',
            'album_id' => 'nullable|exists:gallery_album,AlbumID',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $data = [
            'JudulFoto' => $request->judul_foto,
            'DeskripsiFoto' => $request->deskripsi_foto,
            'AlbumID' => $request->album_id,
        ];
        
        if ($request->hasFile('foto')) {
            // Delete old file
            if ($foto->LokasiFile) {
                $old = str_replace('storage/', '', $foto->LokasiFile); // fotos/xxx.jpg
                if (Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
            }
            
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            Storage::disk('public')->putFileAs('fotos', $file, $filename);
            $data['LokasiFile'] = 'storage/fotos/' . $filename;
        }
        
        $foto->update($data);
        
        return redirect('/gallery/' . $id)->with('success', 'Foto berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $foto = Foto::findOrFail($id);
        
        if ($foto->UserID != Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        // Delete file
        if ($foto->LokasiFile) {
            $old = str_replace('storage/', '', $foto->LokasiFile);
            if (Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
        
        $foto->delete();
        
        return redirect('/gallery')->with('success', 'Foto berhasil dihapus!');
    }
}
