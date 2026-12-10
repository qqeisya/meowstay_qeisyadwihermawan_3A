<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;

class DashboardController extends Controller
{
    public function index()
    {
        $totalReservasi = Reservation::count();
        $sedangDititipkan = Reservation::where('status', 'dititipkan')->count();
        $kandangTersedia = Room::sum('stock');
        
        $pendapatan = Reservation::where('status', 'selesai')->sum('total_price');

        $terbaru = Reservation::with(['user', 'cat'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalReservasi', 'sedangDititipkan', 'kandangTersedia', 'pendapatan', 'terbaru'
        ));
    }
}
