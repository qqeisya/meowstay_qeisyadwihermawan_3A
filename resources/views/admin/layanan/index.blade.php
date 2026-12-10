@extends('layout.admin')

@section('title', 'Layanan Tambahan')
@section('subtitle', 'Grooming, vaksin, dan layanan lain.')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form action="{{ route('admin.layanan.index') }}" method="GET" class="d-flex gap-2">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari layanan">
      <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <a href="{{ route('admin.layanan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Layanan</a>
  </div>

  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3">Layanan</th>
            <th>Harga</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($services as $item)
            <tr>
              <td class="ps-3 fw-bold">{{ $item->name }}</td>
              <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
              <td>
                <div class="d-flex gap-1">
                  <a href="{{ route('admin.layanan.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                  <form action="{{ route('admin.layanan.destroy', $item) }}" method="POST"
                    onsubmit="return confirm('Hapus layanan {{ $item->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="text-center text-secondary py-4">Belum ada layanan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
