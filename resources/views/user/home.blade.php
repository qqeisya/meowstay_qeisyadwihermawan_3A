@extends('layout.user')

@section('title', 'MeowStay - Penitipan Kucing')

@section('content')
  <!-- START HERO -->
  <section class="hero row align-items-center g-4 mb-5">
    <div class="col-lg-6">
      <h1 class="mb-3">Titip si meong, tenang di perjalanan</h1>
      <p class="mb-4 text-secondary">Pilih kamar, daftarkan kucing Anda, dan reservasi dalam beberapa langkah.</p>

      {{-- Pencarian memakai method GET sehingga tidak butuh @csrf --}}
      <form action="{{ route('user.beranda') }}#kamar" method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
          placeholder="Cari kamar, misal Deluxe">
        <button type="submit" class="btn btn-primary px-4">Cari</button>
      </form>
    </div>

    <div class="col-lg-6">
      <img src="{{ asset('assetsUser/img/hero-kucing.png') }}" alt="Foto kucing" class="hero-foto">
    </div>
  </section>
  <!-- END HERO -->

  <!-- START PILIHAN KAMAR -->
  <section id="kamar">
    <h2 class="h4 mb-3">Pilihan kamar</h2>

    <div class="row g-3">
      @forelse ($rooms as $room)
        <div class="col-12 col-md-4">
          <div class="card-meow p-3 h-100 d-flex flex-column">
            <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="kamar-foto mb-3">
            <div class="kamar-kategori">{{ $room->category }}</div>
            <h3 class="h6 fw-bold mb-1" style="font-family: inherit; color: var(--teks);">{{ $room->name }}</h3>
            <p class="text-secondary small mb-3">{{ $room->description }}</p>

            <div class="mt-auto d-flex justify-content-between align-items-end">
              <div>
                <span class="kamar-harga">Rp {{ number_format($room->price_per_day, 0, ',', '.') }}</span>
                <small class="text-secondary">/ hari</small>
                <div class="kamar-stok">
                  @if ($room->stock > 0)
                    Tersisa {{ $room->stock }} kandang
                  @else
                    Kandang penuh
                  @endif
                </div>
              </div>

              @if ($room->stock > 0)
                <a href="{{ route('user.reservasi.create', ['room' => $room->id]) }}" class="btn btn-primary">Pesan</a>
              @else
                <button type="button" class="btn btn-secondary" disabled>Penuh</button>
              @endif
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">
          <div class="card-meow p-4 text-center text-secondary">Kamar tidak ditemukan.</div>
        </div>
      @endforelse
    </div>
  </section>
  <!-- END PILIHAN KAMAR -->
@endsection
