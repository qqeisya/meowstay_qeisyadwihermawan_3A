<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',      // agar Seeder dapat mengisi role
        'phone',
        'address',
        'photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Mengecek apakah pengguna ini seorang admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Satu user memiliki banyak kucing
    public function cats()
    {
        return $this->hasMany(Cat::class);
    }

    // Satu user memiliki banyak reservasi
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Alamat foto profil: dipanggil sebagai $user->photo_url
    public function getPhotoUrlAttribute(): string
    {
        if (! $this->photo) {
            return asset('assetsUser/img/avatar-default.png');   // gambar bawaan
        }

        return asset('storage/' . $this->photo);                 // hasil upload
    }
}
