      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          @if(auth()->user()->role == 'admin')
          <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">
              <i class="mdi mdi-grid-large menu-icon text-primary"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          
          <li class="nav-item nav-category">Master Data</li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('kategori.index') }}">
              <i class="menu-icon mdi mdi-format-list-bulleted text-warning"></i>
              <span class="menu-title">Kategori Barang</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('barang.index') }}">
              <i class="menu-icon mdi mdi-package-variant-closed text-info"></i>
              <span class="menu-title">Data Barang</span>
            </a>
          </li>

          <li class="nav-item nav-category">Transaksi & Laporan</li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('laporan.index') }}">
              <i class="menu-icon mdi mdi-file-document-outline text-success"></i>
              <span class="menu-title">Laporan Penjualan</span>
            </a>
          </li>

          <li class="nav-item nav-category">Manajemen Sistem</li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('user.index') }}">
              <i class="menu-icon mdi mdi-account-multiple-outline text-primary"></i>
              <span class="menu-title">Kelola Pengguna</span>
            </a>
          </li>
          @endif

          @if(auth()->user()->role == 'kasir')
          <li class="nav-item nav-category">Menu Kasir</li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="menu-icon mdi mdi-home-outline text-success"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="menu-icon mdi mdi-cash-register text-warning"></i>
              <span class="menu-title">Point of Sale (POS)</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="menu-icon mdi mdi-history text-info"></i>
              <span class="menu-title">Riwayat Penjualan</span>
            </a>
          </li>
          @endif

          <li class="nav-item nav-category">Sesi</li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="menu-icon mdi mdi-logout text-danger"></i>
              <span class="menu-title">Logout</span>
            </a>
            <form id="logout-form" action="/logout" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </nav>
