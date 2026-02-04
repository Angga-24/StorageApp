<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- ...copy isi sidebar dari index.blade.php... -->
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Storage App</div>
    </a>
    <!-- Divider -->
    <!-- Dashboard -->
    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Barang -->
    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('barangs.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('barangs.index') }}">
            <i class="fas fa-box"></i>
            <span>Barang</span>
        </a>
    </li>

    <!-- Laporan -->
    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('barangs.laporan') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('barangs.laporan') }}">
            <i class="fas fa-file-alt"></i>
            <span>Laporan</span>
        </a>
    </li>

    <!-- Users -->
    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('users.index') }}">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>
    </li>


</ul>
