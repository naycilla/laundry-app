  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="" class="brand-link text-center">
      {{-- <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
      <span class="brand-text font-weight-light">Web Laundry</span>
    </a>

      <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
                 with font-awesome or any other icon font library -->
            <li class="nav-item">
              <a href="/dashboard" class="nav-link {{ Request::is('dashboard*') ? "active" : "" }}">
                <i class="nav-icon fas fa-home"></i>
                <p>
                  Dashboard
                </p>
              </a>
            </li>
            @can('admin')
            <li class="nav-item">
              <a href="/jenis" class="nav-link {{ Request::is('jenis*') ? "active" : "" }}">
                <i class="nav-icon fas fa-tag"></i>
                <p>
                  Data Jenis
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="/user" class="nav-link {{ Request::is('user*') ? "active" : "" }}">
                <i class="nav-icon fas fa-user"></i>
                <p>Kelola User</p>
              </a>
            </li>    
            @endcan
            <li class="nav-item">
              <a href="/transaksi" class="nav-link {{ Request::is('transaksi*') ? "active" : "" }}">
                <i class="nav-icon fas fa-shopping-bag"></i>
                <p>Transaksi</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="/riwayat" class="nav-link {{ Request::is('riwayat*') ? "active" : "" }}">
                <i class="nav-icon fa-solid fa-clock-rotate-left"></i>
                <p>Riwayat</p>
              </a>
            </li>
          </ul>
        </nav>
        <!-- /.sidebar-menu -->
      </div>

      {{-- @endif --}}

  </aside>
