<!-- START SIDEBAR -->
<nav id="sidebar" class="sidebar">
  <div class="sidebar-content">
    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}">MeowStay</a>

    <ul class="sidebar-nav">
      <li class="sidebar-header">Menu</li>

      <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="sidebar-link" href="{{ route('admin.dashboard') }}">
          <i class="bi bi-grid-fill"></i><span>Dashboard</span>
        </a>
      </li>

      <li class="sidebar-item {{ request()->routeIs('admin.kamar.*') ? 'active' : '' }}">
        <a class="sidebar-link" href="{{ route('admin.kamar.index') }}">
          <i class="bi bi-house-heart"></i><span>Kamar</span>
        </a>
      </li>

      <li class="sidebar-item {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
        <a class="sidebar-link" href="{{ route('admin.layanan.index') }}">
          <i class="bi bi-stars"></i><span>Layanan</span>
        </a>
      </li>

      <li class="sidebar-item {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">
        <a class="sidebar-link" href="{{ route('admin.reservasi.index') }}">
          <i class="bi bi-journal-text"></i><span>Reservasi</span>
        </a>
      </li>

      <li class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <a class="sidebar-link" href="{{ route('profile.edit') }}">
          <i class="bi bi-person"></i><span>Profil</span>
        </a>
      </li>
    </ul>
  </div>
</nav>
<!-- END SIDEBAR -->
