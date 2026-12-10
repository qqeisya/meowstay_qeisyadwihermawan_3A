@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan penitipan hari ini.')

@section('content')
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <div class="angka-stat">{{ $totalReservasi }}</div>
            <div class="text-secondary">Total reservasi</div>
          </div>
          <div class="stat"><i class="bi bi-journal-text"></i></div>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-xl-3">
      <div class="card h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <div class="angka-stat">{{ $sedangDititipkan }}</div>
            <div class="text-secondary">Sedang dititipkan</div>
          </div>
          <div class="stat"><i class="bi bi-heart-fill"></i></div>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-xl-3">
      <div class="card h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <div class="angka-stat">{{ $kandangTersedia }}</div>
            <div class="text-secondary">Kandang tersedia</div>
          </div>
          <div class="stat"><i class="bi bi-house-heart"></i></div>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-xl-3">
      <div class="card h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <div class="angka-stat">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
            <div class="text-secondary">Pendapatan</div>
          </div>
          <div class="stat"><i class="bi bi-cash-stack"></i></div>
        </div>
      </div>
    </div>
  </div>

  <h2 class="h5 mb-3" style="font-family: inherit;">Reservasi terbaru</h2>

  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th class="ps-3">Kode</th>
            <th>Pemilik</th>
            <th>Kucing</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($terbaru as $item)
            <tr>
              <td class="ps-3 fw-bold">{{ $item->code }}</td>
              <td>{{ $item->user->name }}</td>
              <td>{{ $item->cat->name }}</td>
              <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
              <td>@include('partials.status', ['status' => $item->status])</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-secondary py-4">Belum ada reservasi.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
