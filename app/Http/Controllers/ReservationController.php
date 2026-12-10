<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    // Form reservasi
    public function create(Request $request)
    {
        $cats = Auth::user()->cats()->orderBy('name')->get();

        // Pengunjung harus punya data kucing dahulu
        if ($cats->isEmpty()) {
            return redirect()->route('user.kucing.index')
                ->with('error', 'Tambahkan data kucing dahulu sebelum membuat reservasi.');
        }

        $rooms = Room::orderBy('price_per_day')->get();
        $services = Service::orderBy('name')->get();
        $roomDipilih = $request->room;

        return view('user.reservasi.create', compact('cats', 'rooms', 'services', 'roomDipilih'));
    }

    // Simpan reservasi lslu kurangi stok kamar
    public function store(Request $request)
    {
        $data = $request->validate([
            'cat_id'     => 'required|exists:cats,id',
            'room_id'    => 'required|exists:rooms,id',
            'check_in'   => 'required|date|after_or_equal:today',
            'check_out'  => 'required|date|after:check_in',
            'services'   => 'nullable|array',
            'services.*' => 'exists:services,id',
            'notes'      => 'nullable|string|max:500',
        ], [
            'required'       => ':attribute wajib diisi.',
            'date'           => ':attribute harus berupa tanggal.',
            'after_or_equal' => ':attribute tidak boleh sebelum hari ini.',
            'after'          => ':attribute harus setelah tanggal masuk.',
            'exists'         => ':attribute yang dipilih tidak valid.',
            'max'            => ':attribute melebihi batas yang diizinkan.',
        ], [
            'cat_id'    => 'Kucing',
            'room_id'   => 'Kamar',
            'check_in'  => 'Tanggal masuk',
            'check_out' => 'Tanggal keluar',
            'notes'     => 'Catatan',
        ]);

        // Kucing harus milik pengunjung yang sedang login
        $kucingSaya = Auth::user()->cats()->where('id', $data['cat_id'])->exists();
        abort_if(! $kucingSaya, 403);

        $pesanGagal = null;

        // smua langkah di dalam satu transaksi: jika ada yang gagal, semuanya dibatalkan
        DB::transaction(function () use ($data, &$pesanGagal) {
            // kunci baris kamar supaya stok tidak dipesan dua kali bersamaan
            $room = Room::lockForUpdate()->findOrFail($data['room_id']);

            if ($room->stock < 1) {
                $pesanGagal = 'Kamar penuh, silakan pilih kamar lain.';
                return;
            }

            // Hitung total di server (minimal 1 hari)
            $masuk = Carbon::parse($data['check_in']);
            $keluar = Carbon::parse($data['check_out']);
            $lama = max(1, (int) $masuk->diffInDays($keluar));

            $layanan = Service::whereIn('id', $data['services'] ?? [])->get();
            $total = ($lama * $room->price_per_day) + $layanan->sum('price');

            $reservasi = Reservation::create([
                'code'        => 'TMP' . uniqid(),     // diganti setelah id diketahui
                'user_id'     => Auth::id(),
                'cat_id'      => $data['cat_id'],
                'room_id'     => $room->id,
                'check_in'    => $data['check_in'],
                'check_out'   => $data['check_out'],
                'total_days'  => $lama,
                'total_price' => $total,
                'notes'       => $data['notes'] ?? null,
                'status'      => 'menunggu',
            ]);

            $reservasi->update(['code' => 'MS-' . str_pad($reservasi->id, 3, '0', STR_PAD_LEFT)]);

            // Simpan layanan terpilih beserta harganya saat dipesan
            foreach ($layanan as $item) {
                $reservasi->services()->attach($item->id, ['price' => $item->price]);
            }

            // Kurangi stok kamar sebanyak 1
            $room->decrement('stock');
        });

        if ($pesanGagal) {
            return back()->withInput()->with('error', $pesanGagal);
        }

        return redirect()->route('user.riwayat')
            ->with('success', 'Reservasi berhasil dibuat dan menunggu konfirmasi.');
    }

    // Riwayat reservasi milik pengunjung
    public function riwayat()
    {
        $reservations = Auth::user()->reservations()
            ->with(['cat', 'room'])
            ->latest()
            ->get();

        return view('user.reservasi.riwayat', compact('reservations'));
    }

    // Batalkan reservasi (hanya saat status masih Menunggu)
    public function batal(Reservation $reservation)
    {
        abort_if($reservation->user_id !== Auth::id(), 403);

        if ($reservation->status !== 'menunggu') {
            return redirect()->route('user.riwayat')
                ->with('error', 'Reservasi yang sudah diproses tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($reservation) {
            $reservation->update(['status' => 'dibatalkan']);
            $reservation->room->increment('stock');   // stok kamar bertambah 1 kembali
        });

        return redirect()->route('user.riwayat')
            ->with('success', 'Reservasi ' . $reservation->code . ' berhasil dibatalkan.');
    }
}
