@extends('layout.user')

@section('title', 'Riwayat Reservasi - MeowStay')

@section('content')
  <h1 class="h2">Riwayat Reservasi</h1>
  <p class="text-secondary mb-4">Pantau status penitipan, batalkan selama masih Menunggu.</p>

  <div class="card-meow overflow-hidden">
    <div class="table-responsive">
      <table class="table tabel-meow align-middle">
        <thead>
          <tr>
            <th class="ps-3">Kode</th>
            <th>Kucing</th>
            <th>Kamar</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($reservations as $item)
            <tr>
              <td class="ps-3 fw-bold">{{ $item->code }}</td>
              <td>{{ $item->cat->name }}</td>
              <td>{{ $item->room->category }}</td>
              <td>{{ $item->tanggal }}</td>
              <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
              <td>@include('partials.status', ['status' => $item->status])</td>
              <td>
                @if ($item->status === 'menunggu')
                  <form action="{{ route('user.reservasi.batal', $item) }}" method="POST"
                    onsubmit="return confirm('Batalkan reservasi {{ $item->code }}?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
                  </form>
                @else
                  -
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
@endsection
