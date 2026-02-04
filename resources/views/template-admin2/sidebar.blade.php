<!-- App Brand -->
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

    <a href="javascript:void(0);"
       class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
        <i class="bx bx-chevron-left align-middle"></i>
    </a>
</div>

<div class="menu-divider mt-0"></div>
<div class="menu-inner-shadow"></div>

<!-- Menu -->
<ul class="menu-inner py-1">

    <!-- Dashboard -->
    <li class="menu-item {{ ($menu ?? '') === 'dashboard' ? 'active open' : '' }}">
        <a href="{{ route('admin.dashboard') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-smile"></i>
            <div class="text-truncate">Dashboard</div>
        </a>
    </li>

    <!-- Roles -->
    <li class="menu-item {{ ($menu ?? '') === 'role' ? 'active open' : '' }}">
        <a href="{{ route('roles.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-shield-quarter"></i>
            <div class="text-truncate">Roles</div>
        </a>
    </li>

    <!-- Users -->
    <li class="menu-item {{ ($menu ?? '') === 'users' ? 'active open' : '' }}">
        <a href="{{ route('user.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div class="text-truncate">Users</div>
        </a>
    </li>

    <!-- Barang -->
    <li class="menu-item {{ ($menu ?? '') === 'barang' ? 'active open' : '' }}">
        <a href="{{ route('barang.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-box"></i>
            <div class="text-truncate">Barang</div>
        </a>
    </li>

    <!-- Barang Masuk -->
    <li class="menu-item {{ ($menu ?? '') === 'barang-masuk' ? 'active open' : '' }}">
        <a href="{{ route('barang-masuk.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-log-in"></i>
            <div class="text-truncate">Barang Masuk</div>
        </a>
    </li>

    <!-- Barang Keluar -->
    <li class="menu-item {{ ($menu ?? '') === 'barang-keluar' ? 'active open' : '' }}">
        <a href="{{ route('barang-keluar.index') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-log-out"></i>
            <div class="text-truncate">Barang Keluar</div>
        </a>
    </li>

</ul>
