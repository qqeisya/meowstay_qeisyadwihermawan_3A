<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'price_per_day',
        'stock',
        'image',
    ];

    // Satu kamar dipesan dalam banyak reservasi
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Alamat foto kamar: dipanggil sebagai $room->image_url
    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('assetsUser/img/kamar-default.png');   // gambar bawaan
        }

        return asset('storage/' . $this->image);                // hasil upload
    }
}
