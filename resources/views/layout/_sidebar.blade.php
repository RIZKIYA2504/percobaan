<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="" class="brand-link">
    <img src="{{ asset('dist/img/central.jpg') }}" alt="central" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">{{config('app.name')}}</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">{{ auth()->check() ? auth()->user()->name : '' }}</a>

      </div>
    </div>

    <!-- SidebarSearch Form -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="/dashboard" class="nav-link {{(request()->is('dashboard')) ? 'active' : ''}}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>
        @if (auth()->check() && auth()->user()->role == 'admin')
        <li class="nav-item">
          <a href="/user" class="nav-link {{(request()->is('user')) ? 'active' : ''}}">
            <i class="nav-icon fas fa-user"></i>
            <p>Kelola Akun</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="/suplier" class="nav-link {{(request()->is('suplier')) ? 'active' : ''}}">
              <i class="nav-icon fas fa-truck"></i>
              <p>Data Supplier</p>
            </a>
        </li>
        @endif
        <li class="nav-item">
          <a href="/databarang" class="nav-link {{(request()->is('databarang')) ? 'active' : ''}}">
            <i class="nav-icon fas fa-boxes"></i>
            <p>Data Barang</p>
          </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-dolly"></i>
              <p>
                Kelola Data Barang
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/barangmasuk" class="nav-link {{(request()->is('barangmasuk')) ? 'active' : ''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Barang Masuk</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/barangkeluar" class="nav-link {{(request()->is('barangkeluar')) ? 'active' : ''}}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Barang Keluar</p>
                </a>
              </li>
            </ul>
        </li>
        <li class="nav-item">
          <a href="/pembeli" class="nav-link {{(request()->is('pembeli')) ? 'active' : ''}}">
              <i class="nav-icon fas fa-tools"></i>
              <p>Data Servis</p>
            </a>
        </li>
        <li class="nav-item">
          <a href="/logout" class="nav-link {{(request()->is('logout')) ? 'active' : ''}}">
            <i class="nav-icon fas fa-power-off"></i>
            <p>Logout</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
