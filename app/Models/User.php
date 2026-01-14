<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $primaryKey = 'UserID';
    
    protected $fillable = [
        'Username',
        'Email',
        'Password',
        'NamaLengkap',
        'Alamat',
        'Avatar',
        'Bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'Password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'Password' => 'hashed',
        ];
    }
    
    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'UserID';
    }
    
    /**
     * Get the password for authentication.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }
    
    /**
     * Get albums created by this user.
     */
    public function albums()
    {
        return $this->hasMany(Album::class, 'UserID', 'UserID');
    }
    
    /**
     * Get photos uploaded by this user.
     */
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'UserID', 'UserID');
    }
    
    /**
     * Get comments made by this user.
     */
    public function komentars()
    {
        return $this->hasMany(KomentarFoto::class, 'UserID', 'UserID');
    }
    
    /**
     * Get likes made by this user.
     */
    public function likes()
    {
        return $this->hasMany(LikeFoto::class, 'UserID', 'UserID');
    }
}
