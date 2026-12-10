<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::when($request->q, fn ($query, $cari) => $query->where('name', 'like', "%{$cari}%"))
            ->orderBy('price_per_day')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kamar.index', compact('rooms'));
    }

    public function create()
    {
        $room = new Room();

        return view('admin.kamar.create', compact('room'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('kamar', 'public');
        }

        Room::create($data);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('admin.kamar.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('image')) {
            $this->hapusFoto($room);   // buang file lama
            $data['image'] = $request->file('image')->store('kamar', 'public');
        }

        $room->update($data);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        // Kamar yang sudah dipakai reservasi tidak boleh dihapus
        if ($room->reservations()->exists()) {
            return redirect()->route('admin.kamar.index')
                ->with('error', 'Kamar "' . $room->name . '" sudah dipakai reservasi sehingga tidak bisa dihapus.');
        }

        $this->hapusFoto($room);
        $room->delete();

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Kamar "' . $room->name . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'category'      => 'required|in:Regular,Deluxe,VIP',
            'description'   => 'required|string|max:500',
            'price_per_day' => 'required|integer|min:0',
            'stock'         => 'required|integer|min:0',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'in'       => 'Kategori yang dipilih tidak valid.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat JPG atau PNG.',
        ], [
            'name'          => 'Nama kamar',
            'category'      => 'Kategori',
            'description'   => 'Deskripsi',
            'price_per_day' => 'Harga per hari',
            'stock'         => 'Stok kandang',
            'image'         => 'Foto kamar',
        ]);

        unset($data['image']);

        return $data;
    }

    private function hapusFoto(Room $room): void
    {
        if ($room->image) {
            Storage::disk('public')->delete($room->image);
        }
    }
}
