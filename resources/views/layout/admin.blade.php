<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin MeowStay</title>

  <!-- Bootstrap 5.3 dan Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- Font Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Tampilan admin (struktur kelas AdminKit + palet violet MeowStay) -->
  <link rel="stylesheet" href="{{ asset('assetsAdmin/css/admin.css') }}">
  @stack('styles')
</head>

<body>
  <div class="wrapper">

    @include('layout.sidebar-admin')

    <div class="main">

      <!-- START NAVBAR ATAS -->
      <nav class="navbar navbar-expand navbar-bg">
        <div class="container-fluid">
          <span class="navbar-text d-none d-md-inline">Panel Admin MeowStay</span>

          <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="menuAkun"
                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ Auth::user()->photo_url }}" alt="Foto" class="navbar-foto">
                <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="menuAkun">
                <li class="dropdown-header">Halo, {{ Auth::user()->name }}</li>
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Profil Saya</a></li>
                <li><a class="dropdown-item" href="{{ route('user.beranda') }}"><i class="bi bi-house"></i> Lihat Website</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                      <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                  </form>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
      <!-- END NAVBAR ATAS -->

      <!-- START ISI HALAMAN -->
      <main class="content">
        <div class="container-fluid p-0">
          <h1 class="judul-halaman">@yield('title')</h1>
          <p class="subjudul-halaman">@yield('subtitle')</p>

          @include('partials.alert')

          @yield('content')
        </div>
      </main>
      <!-- END ISI HALAMAN -->

      <footer class="footer">
        &copy; 2026 MeowStay.
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>

</html>
