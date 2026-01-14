<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LikeFoto extends Model
{
    protected $table = 'gallery_likefoto';
    protected $primaryKey = 'LikeID';
    
    protected $fillable = [
        'FotoID',
        'UserID',
        'TanggalLike',
    ];
    
    protected $casts = [
        'TanggalLike' => 'date',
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
