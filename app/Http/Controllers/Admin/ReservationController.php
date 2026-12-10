<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    // Daftar semua reservasi, dengan pencarian pemilik/kucing dan filter status
    public function index(Request $request)
    {
        $reservations = Reservation::with(['user', 'cat', 'room'])
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"))
                        ->orWhereHas('cat', fn ($c) => $c->where('name', 'like', "%{$cari}%"));
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservasi.index', compact('reservations'));
    }

    // Ubah status: menunggu -> dititipkan / dibatalkan, dititipkan -> selesai
    public function ubahStatus(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:dititipkan,selesai,dibatalkan',
        ]);

        // Perpindahan yang diizinkan (agar data tidak bertambah dua kali)
        $diizinkan = [
            'menunggu'   => ['dititipkan', 'dibatalkan'],
            'dititipkan' => ['selesai'],
        ];

        $statusBaru = $request->status;

        if (! in_array($statusBaru, $diizinkan[$reservation->status] ?? [])) {
            return redirect()->back()
                ->with('error', 'Perpindahan status tersebut tidak diizinkan.');
        }

        DB::transaction(function () use ($reservation, $statusBaru) {
            $reservation->update(['status' => $statusBaru]);

            // Selesai atau Dibatalkan: stok kamar bertambah 1
            if (in_array($statusBaru, ['selesai', 'dibatalkan'])) {
                $reservation->room->increment('stock');
            }
        });

        return redirect()->back()
            ->with('success', 'Status reservasi ' . $reservation->code . ' diubah menjadi ' . ucfirst($statusBaru) . '.');
    }
}
