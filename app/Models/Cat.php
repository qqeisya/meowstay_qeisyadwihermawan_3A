<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cat extends Model
{
    protected $fillable = ['user_id', 'name', 'breed', 'age', 'notes'];

    // stiap kucing dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Satu kucing bisa muncul pada banyak reservasi
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
