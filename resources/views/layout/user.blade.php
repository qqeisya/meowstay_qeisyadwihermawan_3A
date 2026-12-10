<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'MeowStay - Penitipan Kucing')</title>

  <!-- Bootstrap 5.3 (https://getbootstrap.com/docs/5.3/getting-started/introduction/) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Gaya tambahan MeowStay (palet violet) -->
  <link rel="stylesheet" href="{{ asset('assetsUser/css/meowstay.css') }}">
  @stack('styles')
</head>

<body>

  <!-- START NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-meow sticky-top">
    <div class="container">
      <a class="brand-meow" href="{{ route('user.beranda') }}">
        <span class="brand-logo">M</span> MeowStay
      </a>

      <!-- Tombol menu (hamburger) untuk layar HP -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
        aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuUtama">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}"
              href="{{ route('user.beranda') }}">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('user.beranda') }}#kamar">Kamar</a>
          </li>

          {{-- Menu pengunjung: tamu dan user biasa. Admin memakai menu Dashboard. --}}
          @if (! Auth::check() || ! Auth::user()->isAdmin())
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('user.kucing.*') ? 'active' : '' }}"
                href="{{ route('user.kucing.index') }}">Kucing Saya</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('user.riwayat') ? 'active' : '' }}"
                href="{{ route('user.riwayat') }}">Riwayat</a>
            </li>
          @endif

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
              href="{{ route('profile.edit') }}">Profil</a>
          </li>
        </ul>

        <div class="d-flex gap-2 pb-2 pb-lg-0">
          {{-- Tampil hanya untuk tamu (belum login) --}}
          @guest
            <a href="{{ route('login') }}" class="btn btn-outline-primary">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
          @endguest

          {{-- Tampil hanya untuk yang sudah login --}}
          @auth
            @if (Auth::user()->isAdmin())
              <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
            @endif

            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-outline-primary">Keluar</button>
            </form>
          @endauth
        </div>
      </div>
    </div>
  </nav>
  <!-- END NAVBAR -->

  <!-- START MAIN CONTENT -->
  <main class="container py-4 py-lg-5">
    @include('partials.alert')

    @yield('content')
  </main>
  <!-- END MAIN CONTENT -->

  <footer class="container footer-meow pb-4 text-center">
    &copy; 2026 MeowStay - Penitipan Kucing.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>

</html>
