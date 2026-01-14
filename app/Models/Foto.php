<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Foto extends Model
{
    protected $table = 'gallery_foto';
    protected $primaryKey = 'FotoID';
    
    protected $fillable = [
        'JudulFoto',
        'DeskripsiFoto',
        'TanggalUnggah',
        'LokasiFile',
        'AlbumID',
        'UserID',
    ];
    
    protected $casts = [
        'TanggalUnggah' => 'date',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
    
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class, 'AlbumID', 'AlbumID');
    }
    
    public function komentars(): HasMany
    {
        return $this->hasMany(KomentarFoto::class, 'FotoID', 'FotoID');
    }
    
    public function likes(): HasMany
    {
        return $this->hasMany(LikeFoto::class, 'FotoID', 'FotoID');
    }
    
    public function isLikedBy($userId): bool
    {
        return $this->likes()->where('UserID', $userId)->exists();
    }
}
