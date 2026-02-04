  <div class="app-brand demo">
   <a class="app-brand-link d-flex align-items-center">
        <span class="app-brand-logo demo me-2">
            <img
                src="{{ asset('img/icon.png') }}"
                alt="Storage Logo"
                class="w-px-40 h-auto rounded-circle"
            />
        </span>
        <span class="app-brand-text demo menu-text fw-bold">
            Storage
        </span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
    </a>
  </div>

  <div class="menu-divider mt-0"></div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboards -->
    <li class="menu-item {{ ($menu ?? '') === 'dashboardUser' ? 'active open' : '' }}">
      <a href="{{ route('user.dashboard') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-smile"></i>
        <div class="text-truncate">Dashboard</div>
      </a>
    </li>

    <!-- Barang Masuk -->
    <li class="menu-item {{ ($menu ?? '') === 'barang-masuk' ? 'active open' : '' }}">
      <a href="{{ route('user.barang-masuk.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-log-in-circle"></i>
        <div data-i18n="Barang Masuk">Barang Masuk</div>
      </a>
    </li>

    <!-- Barang Keluar -->
    <li class="menu-item {{ ($menu ?? '') === 'barang-keluar' ? 'active open' : '' }}">
      <a href="{{ route('user.barang-keluar.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-log-out-circle"></i>
        <div data-i18n="Barang Keluar">Barang Keluar</div>
      </a>
  </ul>