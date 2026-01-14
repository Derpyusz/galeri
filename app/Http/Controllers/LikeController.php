<?php

namespace App\Http\Controllers;

use App\Models\LikeFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function toggle(Request $request)
    {
        $request->validate([
            'foto_id' => 'required|exists:gallery_foto,FotoID',
        ]);
        
        $like = LikeFoto::where('FotoID', $request->foto_id)
            ->where('UserID', Auth::id())
            ->first();
        
        if ($like) {
            $like->delete();
            return back()->with('success', 'Like dihapus!');
        } else {
            LikeFoto::create([
                'FotoID' => $request->foto_id,
                'UserID' => Auth::id(),
                'TanggalLike' => now(),
            ]);
            return back()->with('success', 'Foto dilike!');
        }
    }
}
