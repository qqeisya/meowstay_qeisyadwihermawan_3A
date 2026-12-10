<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::when($request->q, fn ($query, $cari) => $query->where('name', 'like', "%{$cari}%"))
            ->orderBy('name')
            ->get();

        return view('admin.layanan.index', compact('services'));
    }

    public function create()
    {
        $service = new Service();

        return view('admin.layanan.create', compact('service'));
    }

    public function store(Request $request)
    {
        Service::create($this->validasi($request));

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.layanan.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validasi($request));

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        // Layanan yang sudah dipakai reservasi tidak boleh dihapus
        if ($service->reservations()->exists()) {
            return redirect()->route('admin.layanan.index')
                ->with('error', 'Layanan "' . $service->name . '" sudah dipakai reservasi sehingga tidak bisa dihapus.');
        }

        $service->delete();

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan "' . $service->name . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'name'  => 'required|string|max:100',
            'price' => 'required|integer|min:0',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
        ], [
            'name'  => 'Nama layanan',
            'price' => 'Harga',
        ]);
    }
}
