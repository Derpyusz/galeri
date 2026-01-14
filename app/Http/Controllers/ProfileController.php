<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(string $username)
    {
        $user = User::where('Username', $username)->firstOrFail();

        $fotos = Foto::withCount(['likes', 'komentars'])
            ->where('UserID', $user->UserID)
            ->orderBy('TanggalUnggah', 'desc')
            ->paginate(12);

        $totalLikes = $fotos->sum('likes_count');
        $isOwner = Auth::check() && Auth::id() === $user->UserID;

        return view('profile.show', compact('user', 'fotos', 'totalLikes', 'isOwner'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'NamaLengkap' => 'required|string|max:255',
            'Bio' => 'nullable|string|max:500',
            'Alamat' => 'nullable|string|max:500',
            'Avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $data = $request->only(['NamaLengkap', 'Bio', 'Alamat']);

        if ($request->hasFile('Avatar')) {
            // delete old
            if ($user->Avatar) {
                $old = str_replace('storage/', '', $user->Avatar); // avatars/xxx.jpg
                if (Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
            }
            $file = $request->file('Avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            Storage::disk('public')->putFileAs('avatars', $file, $filename);
            $data['Avatar'] = 'storage/avatars/' . $filename;
        }

        $user->update($data);

        return redirect()->route('profile.show', ['username' => $user->Username])
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
