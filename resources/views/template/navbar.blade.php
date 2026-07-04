    <!-- partial:partials/_navbar.html -->
    <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row" style="box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
        <div class="me-3">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
            <span class="icon-menu"></span>
          </button>
        </div>
        <div>
          <a class="navbar-brand brand-logo" href="/" style="color: #ffffff !important; font-weight: 800; font-size: 22px; text-decoration: none; letter-spacing: 0.5px;">
            UMKM<span style="font-weight: 300; color: #ffffff !important;"> Retail</span>
          </a>
          <a class="navbar-brand brand-logo-mini" href="/">
            <span style="font-weight: 800; color: #ffffff !important; font-size: 16px;">UR</span>
          </a>
        </div>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-top"> 
        <ul class="navbar-nav">
          <li class="nav-item font-weight-semibold d-none d-lg-block ms-0">
            <h1 class="welcome-text">Selamat Datang, <span class="text-black fw-bold">{{ auth()->user()->name ?? 'Pengguna' }}</span></h1>
            <h3 class="welcome-sub-text">Aplikasi Manajemen Penjualan Retail UMKM</h3>
          </li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <!-- Dynamic Date & Time -->
          <li class="nav-item d-none d-md-block me-2">
            <div id="liveClock" style="font-weight: bold; font-size: 0.825rem; padding: 6px 12px; border-radius: 4px; background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; display: flex; align-items: center; gap: 8px;">
              <i class="ti-calendar text-primary" style="font-size: 0.95rem;"></i>
              <span id="clockDateTime">Memuat...</span>
            </div>
          </li>
          
          <!-- Theme Toggle Button -->
          <li class="nav-item me-2 ms-2">
            <button id="themeToggle" class="btn btn-link nav-link p-1" style="border: none; background: transparent; display: flex; align-items: center; justify-content: center; cursor: pointer; outline: none; box-shadow: none;">
              <!-- Moon Icon (Light Mode active) -->
              <svg id="themeToggleMoon" class="d-none" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #1e293b;"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
              <!-- Sun Icon (Dark Mode active) -->
              <svg id="themeToggleSun" class="d-none" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #fbbf24;"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
            </button>
          </li>
          
          <li class="nav-item dropdown d-none d-lg-block user-dropdown">
            <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
              <div class="d-flex align-items-center">
                <div class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-weight: bold; font-size: 14px;">
                  {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
              </div>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
              <div class="dropdown-header text-center">
                <div class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px; font-weight: bold; font-size: 24px;">
                  {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <p class="mb-1 mt-3 font-weight-semibold">{{ auth()->user()->name ?? 'Pengguna' }}</p>
                <p class="fw-light text-muted mb-0">{{ auth()->user()->email ?? '' }}</p>
              </div>
              
              <a class="dropdown-item" href="{{ route('profile.edit') }}">
                <i class="dropdown-item-icon mdi mdi-account-outline text-primary me-2"></i>Edit Profil
              </a>
              
              <form action="{{ route('logout') }}" method="POST" id="logout-form-nav" style="display: none;">
                @csrf
              </form>
              <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-nav').submit();">
                <i class="dropdown-item-icon mdi mdi-power text-primary me-2"></i>Sign Out
              </a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
