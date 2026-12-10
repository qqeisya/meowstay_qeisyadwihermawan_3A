@extends('layout.admin')

@section('title', 'Data Reservasi')
@section('subtitle', 'Daftar transaksi penitipan semua pengunjung.')

@section('content')
  {{-- Pencarian dan filter status memakai method GET --}}
  <form action="{{ route('admin.reservasi.index') }}" method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width: 320px;"
      placeholder="Cari pemilik atau kucing">

    <select name="status" class="form-select" style="max-width: 200px;">
      <option value="">Semua status</option>
      @foreach (['menunggu', 'dititipkan', 'selesai', 'dibatalkan'] as $status)
        <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucfirst($status) }}</option>
      @endforeach
    </select>

    <button type="submit" class="btn btn-primary">Cari</button>
  </form>

  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3">Kode</th>
            <th>Pemilik</th>
            <th>Kucing</th>
            <th>Kamar / Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($reservations as $item)
            <tr>
              <td class="ps-3 fw-bold">{{ $item->code }}</td>
              <td>{{ $item->user->name }}</td>
              <td>{{ $item->cat->name }}</td>
              <td>{{ $item->room->category }}, {{ $item->tanggal }}</td>
              <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
              <td>@include('partials.status', ['status' => $item->status])</td>
              <td>
                @if ($item->status === 'menunggu' || $item->status === 'dititipkan')
                  <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown"
                      aria-expanded="false">Ubah status</button>
                    <ul class="dropdown-menu">
                      {{-- Pilihan hanya perpindahan yang diizinkan --}}
                      @if ($item->status === 'menunggu')
                        <li>
                          <form action="{{ route('admin.reservasi.status', $item) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="dititipkan">
                            <button type="submit" class="dropdown-item">Dititipkan (kucing diterima)</button>
                          </form>
                        </li>
                        <li>
                          <form action="{{ route('admin.reservasi.status', $item) }}" method="POST"
                            onsubmit="return confirm('Batalkan reservasi {{ $item->code }}?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="dibatalkan">
                            <button type="submit" class="dropdown-item text-danger">Dibatalkan</button>
                          </form>
                        </li>
                      @else
                        <li>
                          <form action="{{ route('admin.reservasi.status', $item) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit" class="dropdown-item">Selesai (kucing diambil)</button>
                          </form>
                        </li>
                      @endif
                    </ul>
                  </div>
                @else
                  <button type="button" class="btn btn-outline-secondary btn-sm" disabled>Ubah status</button>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-secondary py-4">Belum ada reservasi.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3 d-flex justify-content-center">
    {{ $reservations->links() }}
  </div>
@endsection
