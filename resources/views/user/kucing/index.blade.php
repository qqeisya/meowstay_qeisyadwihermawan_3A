@extends('layout.user')

@section('title', 'Kucing Saya - MeowStay')

@section('content')
  <h1 class="h2">Kucing Saya</h1>
  <p class="text-secondary mb-4">Data kucing yang bisa dipilih saat reservasi.</p>

  <div class="row g-3">
    <!-- TABEL KUCING -->
    <div class="col-lg-8">
      <div class="card-meow overflow-hidden">
        <div class="table-responsive">
          <table class="table tabel-meow align-middle">
            <thead>
              <tr>
                <th class="ps-3">Nama</th>
                <th>Ras</th>
                <th>Umur</th>
                <th>Catatan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($cats as $item)
                <tr>
                  <td class="ps-3 fw-bold">{{ $item->name }}</td>
                  <td>{{ $item->breed }}</td>
                  <td>{{ $item->age }} th</td>
                  <td>{{ $item->notes ?: '-' }}</td>
                  <td>
                    <div class="d-flex gap-1">
                      <a href="{{ route('user.kucing.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                      <form action="{{ route('user.kucing.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Hapus kucing {{ $item->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-secondary py-4">Belum ada data kucing.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- FORM TAMBAH KUCING -->
    <div class="col-lg-4">
      <div class="card-meow p-4">
        <h2 class="h5" style="font-family: inherit;">Tambah Kucing</h2>

        <form action="{{ route('user.kucing.store') }}" method="POST">
          @csrf
          @include('user.kucing._form')
          <button type="submit" class="btn btn-primary w-100">Simpan</button>
        </form>
      </div>
    </div>
  </div>
@endsection
