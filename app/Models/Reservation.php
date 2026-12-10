<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    // Layanan tambahan yang dipilih (tabel pivot reservation_service)
    public function services()
    {
        return $this->belongsToMany(Service::class, 'reservation_service')->withPivot('price');
    }

    // Tulisan tanggal, dipanggil sebagai $reservation->tanggal  (contoh: 10 Des - 14 Des 2026)
    public function getTanggalAttribute(): string
    {
        return $this->check_in->translatedFormat('j M') . ' - ' . $this->check_out->translatedFormat('j M Y');
    }
}
