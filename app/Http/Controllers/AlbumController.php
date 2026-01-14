<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $albums = Album::where('UserID', Auth::id())
            ->withCount('fotos')
            ->orderBy('TanggalDibuat', 'desc')
            ->get();
        
        return view('album.index', compact('albums'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('album.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_album' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        
        Album::create([
            'NamaAlbum' => $request->nama_album,
            'Deskripsi' => $request->deskripsi,
            'TanggalDibuat' => now(),
            'UserID' => Auth::id(),
        ]);
        
        return redirect('/albums')->with('success', 'Album berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $album = Album::with(['fotos.user'])
            ->where('UserID', Auth::id())
            ->findOrFail($id);
        
        return view('album.show', compact('album'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $album = Album::where('UserID', Auth::id())->findOrFail($id);
        
        return view('album.edit', compact('album'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $album = Album::where('UserID', Auth::id())->findOrFail($id);
        
        $request->validate([
            'nama_album' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        
        $album->update([
            'NamaAlbum' => $request->nama_album,
            'Deskripsi' => $request->deskripsi,
        ]);
        
        return redirect('/albums')->with('success', 'Album berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $album = Album::where('UserID', Auth::id())->findOrFail($id);
        
        $album->delete();
        
        return redirect('/albums')->with('success', 'Album berhasil dihapus!');
    }
}
