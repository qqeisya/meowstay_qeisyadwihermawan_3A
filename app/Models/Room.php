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

       public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

       public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('assetsUser/img/kamar-default.png');   // gambar bawaan
        }

        return asset('storage/' . $this->image);                // hasil upload
    }
}
