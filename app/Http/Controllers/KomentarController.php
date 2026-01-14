<?php

namespace App\Http\Controllers;

use App\Models\KomentarFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'foto_id' => 'required|exists:gallery_foto,FotoID',
            'isi_komentar' => 'required|string|max:1000',
        ]);
        
        KomentarFoto::create([
            'FotoID' => $request->foto_id,
            'UserID' => Auth::id(),
            'IsiKomentar' => $request->isi_komentar,
            'TanggalKomentar' => now(),
        ]);
        
        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }
    
    public function destroy(string $id)
    {
        $komentar = KomentarFoto::findOrFail($id);
        
        if ($komentar->UserID != Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        $komentar->delete();
        
        return back()->with('success', 'Komentar berhasil dihapus!');
    }
}
