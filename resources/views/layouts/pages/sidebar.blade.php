<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="sidebar-brand-text mx-2">E-GUDANG </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ $menuDashboard ?? '' }}">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            @if (auth()->user()->jabatan == 'SuperAdmin')
                    <!-- Heading -->
                <div class="sidebar-heading">
                    Menu Super Admin
                </div>

                <!-- Nav Item - Charts -->
                <li class="nav-item {{ $menuSuperAdminUser ?? '' }}">
                    <a class="nav-link" href="{{ route('user') }}">
                        <i class="fas fa-fw fa-chart-area"></i>
                        <span>Data User</span></a>
                </li>

                <!-- Nav Item - Tables -->
                <li class="nav-item {{ $menuSuperAdminKategori ?? '' }}">
                    <a class="nav-link" href="{{ route('kategori') }}">
                        <i class="fas fa-fw fa-table"></i>
                        <span>Data Kategori</span></a>
                </li>

                <!-- Nav Item - Tables -->
                <li class="nav-item {{ $menuSuperAdminBarang ?? '' }}">
                    <a class="nav-link" href="{{ route('barang') }}">
                        <i class="fas fa-fw fa-warehouse"></i>
                        <span>Data Barang</span></a>
                </li>

            @elseif (auth()->user()->jabatan == 'Admin')
                    <!-- Heading -->
                <div class="sidebar-heading">
                    Menu Admin
                </div>

                <!-- Nav Item - Tables -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kategori') }}">
                        <i class="fas fa-fw fa-table"></i>
                        <span>Data Kategori</span></a>
                </li>

                <!-- Nav Item - Tables -->
                <li class="nav-item" {{ $menuAdminBarang ?? '' }}>
                    <a class="nav-link" href="{{ route('barang') }}">
                        <i class="fas fa-fw fa-warehouse"></i>
                        <span>Data Barang</span></a>
                </li>

            @else
                    <!-- Heading -->
                <div class="sidebar-heading">
                    Menu Karyawan
                </div>

                <!-- Nav Item - Tables -->
                <li class="nav-item" {{ $menuKaryawanBarang ?? '' }}>
                    <a class="nav-link" href="{{ route('barang') }}">
                        <i class="fas fa-fw fa-warehouse"></i>
                        <span>Data Barang</span></a>
                </li>
            @endif



            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->
