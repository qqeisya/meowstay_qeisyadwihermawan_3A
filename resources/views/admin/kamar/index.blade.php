@extends('layout.admin')

@section('title', 'Data Kamar')
@section('subtitle', 'Kelola kamar, harga, dan stok kandang.')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    {{-- Pencarian memakai method GET sehingga tidak butuh @csrf --}}
    <form action="{{ route('admin.kamar.index') }}" method="GET" class="d-flex gap-2">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama kamar">
      <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <a href="{{ route('admin.kamar.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kamar</a>
  </div>

  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3">Foto</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga / hari</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($rooms as $item)
            <tr>
              <td class="ps-3"><img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="foto-kecil"></td>
              <td class="fw-bold">{{ $item->name }}</td>
              <td>{{ $item->category }}</td>
              <td>Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
              <td>{{ $item->stock }}</td>
              <td>
                <div class="d-flex gap-1">
                  <a href="{{ route('admin.kamar.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                  <form action="{{ route('admin.kamar.destroy', $item) }}" method="POST"
                    onsubmit="return confirm('Hapus kamar {{ $item->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-secondary py-4">Belum ada data kamar.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3 d-flex justify-content-center">
    {{ $rooms->links() }}
  </div>
@endsection
