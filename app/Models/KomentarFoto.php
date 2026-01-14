<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KomentarFoto extends Model
{
    protected $table = 'gallery_komentarfoto';
    protected $primaryKey = 'KomentarID';
    
    protected $fillable = [
        'FotoID',
        'UserID',
        'IsiKomentar',
        'TanggalKomentar',
    ];
    
    protected $casts = [
        'TanggalKomentar' => 'date',
    ];
    
    public function foto(): BelongsTo
    {
        return $this->belongsTo(Foto::class, 'FotoID', 'FotoID');
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
}
