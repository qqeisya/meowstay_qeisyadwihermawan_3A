<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda(Request $request)
    {
        // Pencarian kamar: cocokkan nama atau kategori dengan kata kunci
        $rooms = Room::when($request->q, function ($query, $cari) {
                $query->where('name', 'like', "%{$cari}%")
                      ->orWhere('category', 'like', "%{$cari}%");
            })
            ->orderBy('price_per_day')
            ->get();

        return view('user.home', compact('rooms'));
    }
}
