<?php

namespace App\Http\Controllers;

use App\Models\Cat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatController extends Controller
{
    public function index()
    {
        // Hanya kucing milik pengunjung yang sedang login
        $cats = Auth::user()->cats()->orderBy('name')->get();
        $cat = new Cat();

        return view('user.kucing.index', compact('cats', 'cat'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['user_id'] = Auth::id();

        Cat::create($data);

        return redirect()->route('user.kucing.index')
            ->with('success', 'Kucing berhasil ditambahkan.');
    }

    public function edit(Cat $cat)
    {
        abort_if($cat->user_id !== Auth::id(), 403);

        return view('user.kucing.edit', compact('cat'));
    }

    public function update(Request $request, Cat $cat)
    {
        abort_if($cat->user_id !== Auth::id(), 403);

        $cat->update($this->validasi($request));

        return redirect()->route('user.kucing.index')
            ->with('success', 'Data kucing berhasil diperbarui.');
    }

    public function destroy(Cat $cat)
    {
        abort_if($cat->user_id !== Auth::id(), 403);

        // Kucing yang sudah dipakai reservasi tidak boleh dihapus
        if ($cat->reservations()->exists()) {
            return redirect()->route('user.kucing.index')
                ->with('error', 'Kucing "' . $cat->name . '" sudah dipakai reservasi sehingga tidak bisa dihapus.');
        }

        $cat->delete();

        return redirect()->route('user.kucing.index')
            ->with('success', 'Kucing "' . $cat->name . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'name'  => 'required|string|max:100',
            'breed' => 'required|string|max:100',
            'age'   => 'required|integer|min:0|max:30',
            'notes' => 'nullable|string|max:500',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
        ], [
            'name'  => 'Nama',
            'breed' => 'Ras',
            'age'   => 'Umur',
            'notes' => 'Catatan',
        ]);
    }
}
