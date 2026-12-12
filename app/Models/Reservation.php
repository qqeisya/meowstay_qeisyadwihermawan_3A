<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Reservation extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'cat_id',
        'room_id',
        'check_in',
        'check_out',
        'total_days',
        'total_price',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cat()
    {
        return $this->belongsTo(Cat::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

   public function getTanggalAttribute(): string
{
    return Carbon::parse($this->check_in)->translatedFormat('j M')
        . ' - ' .
        Carbon::parse($this->check_out)->translatedFormat('j M Y');
}
}
