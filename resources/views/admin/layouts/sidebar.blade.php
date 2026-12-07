  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/" class="brand-link">
      @auth
        @if(auth()->user()->role === 'admin')
          <span class="brand-text font-weight-light">Admin</span>
        @else
          <span class="brand-text font-weight-light">Kasir</span>
        @endif
      @endauth
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
     

     

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

          <li class="nav-item">
            <a href="/" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>
                dashboard
              </p>
            </a>
          </li>

          @auth
          @if(auth()->user()->role === 'admin')
          <li class="nav-item">
            <a href="/admin/user" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>
                user
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/kategori" class="nav-link">
              <i class="nav-icon fas fa-tags"></i>
              <p>
                kategori
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/produk" class="nav-link">
              <i class="nav-icon fas fa-box"></i>
              <p>
                produk
              </p>
            </a>
          </li>
          @endif
          <li class="nav-item">
            <a href="/admin/transaksi" class="nav-link">
              <i class="nav-icon fas fa-money-bill-wave"></i>
              <p>
                transaksi
              </p>
            </a>
          </li>
          @endauth

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <div class="content-wrapper">