<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    protected $table = 'gallery_album';
    protected $primaryKey = 'AlbumID';
    
    protected $fillable = [
        'NamaAlbum',
        'Deskripsi',
        'TanggalDibuat',
        'UserID',
    ];
    
    protected $casts = [
        'TanggalDibuat' => 'date',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
    
    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class, 'AlbumID', 'AlbumID');
    }
}
