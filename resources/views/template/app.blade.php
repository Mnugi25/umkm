<!DOCTYPE html>
<html lang="en">

<head>
  @include('template.header')
  <script>
    // Anti-flash script for persistent theme loading
    (function() {
      const theme = localStorage.getItem('theme');
      if (theme === 'dark') {
        document.documentElement.classList.add('dark-mode-init');
        const style = document.createElement('style');
        style.id = 'temp-dark-mode';
        style.innerHTML = `
          body, .content-wrapper, .navbar, .navbar-brand-wrapper, .card, .card-body, .footer { 
            background-color: #000000 !important; 
            color: #e2e8f0 !important; 
          }
          .welcome-text, h1, h2, h3, h4, h5, h6, .card-title {
            color: #ffffff !important;
          }
        `;
        document.head.appendChild(style);
      }
    })();
  </script>
  <style>
    /* Default Light Mode Styles */
    .navbar, .navbar .navbar-menu-wrapper {
      background-color: #ffffff !important;
    }
    .navbar .navbar-brand-wrapper {
      background-color: #111111 !important;
    }

    /* Dark Mode styles override */
    body.dark-mode {
      background-color: #000000 !important;
      color: #e2e8f0 !important;
    }
    body.dark-mode .content-wrapper {
      background-color: #000000 !important;
      color: #e2e8f0 !important;
    }
    body.dark-mode .navbar, body.dark-mode .navbar .navbar-menu-wrapper {
      background-color: #121212 !important;
      background: #121212 !important;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
      border-bottom: 1px solid #292929 !important;
    }
    body.dark-mode .navbar .navbar-brand-wrapper {
      background-color: #121212 !important;
    }
    body.dark-mode .navbar .welcome-text {
      color: #ffffff !important;
    }
    body.dark-mode .navbar .welcome-text span {
      color: #38bdf8 !important;
    }
    body.dark-mode .navbar .welcome-sub-text {
      color: #a0aec0 !important;
    }
    body.dark-mode .card {
      background-color: #121212 !important;
      border-color: #292929 !important;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3) !important;
    }
    body.dark-mode .card-header {
      background-color: #121212 !important;
      border-bottom-color: #292929 !important;
    }
    body.dark-mode .card-body {
      background-color: #121212 !important;
    }
    body.dark-mode .card-title {
      color: #ffffff !important;
    }
    body.dark-mode .text-dark,
    body.dark-mode h1,
    body.dark-mode h2,
    body.dark-mode h3,
    body.dark-mode h4,
    body.dark-mode h5,
    body.dark-mode h6 {
      color: #f8fafc !important;
    }
    body.dark-mode p,
    body.dark-mode span:not(.badge),
    body.dark-mode label {
      color: #cbd5e1 !important;
    }
    body.dark-mode .table,
    body.dark-mode .table tr,
    body.dark-mode .table th,
    body.dark-mode .table td {
      background-color: #121212 !important;
      color: #cbd5e1 !important;
      border-color: #292929 !important;
      box-shadow: none !important;
    }
    body.dark-mode .table thead,
    body.dark-mode .table thead th {
      background-color: #292929 !important;
      color: #f8fafc !important;
      border-bottom-color: #475569 !important;
      box-shadow: none !important;
    }
    body.dark-mode .table-striped tbody tr:nth-of-type(odd) td,
    body.dark-mode .table-striped tbody tr:nth-of-type(odd) th {
      background-color: #181818 !important;
      box-shadow: none !important;
    }
    html body.dark-mode table.table-hover tbody tr:hover td,
    html body.dark-mode table.table-hover tbody tr:hover th,
    html body.dark-mode table.table-hover tbody tr:hover {
      background-color: #262626 !important;
      background: #262626 !important;
      color: #ffffff !important;
      box-shadow: none !important;
    }
    body.dark-mode .dropdown-menu {
      background-color: #121212 !important;
      border-color: #292929 !important;
      box-shadow: 0 10px 25px rgba(0,0,0,0.5) !important;
    }
    body.dark-mode .dropdown-item {
      color: #cbd5e1 !important;
    }
    body.dark-mode .dropdown-item:hover {
      background-color: #292929 !important;
      color: #ffffff !important;
    }
    body.dark-mode .dropdown-header {
      border-bottom-color: #292929 !important;
    }
    body.dark-mode .dropdown-header p {
      color: #ffffff !important;
    }
    body.dark-mode .footer {
      background-color: #121212 !important;
      color: #a0aec0 !important;
      border-top-color: #292929 !important;
    }
    body.dark-mode input.form-control,
    body.dark-mode select.form-control,
    body.dark-mode textarea.form-control {
      background-color: #000000 !important;
      border-color: #292929 !important;
      color: #ffffff !important;
    }
    body.dark-mode input.form-control:focus,
    body.dark-mode select.form-control:focus {
      border-color: #1F3BB3 !important;
    }
    body.dark-mode .badge-info {
      background-color: rgba(56, 189, 248, 0.15) !important;
      color: #38bdf8 !important;
      border: 1px solid rgba(56, 189, 248, 0.3) !important;
    }
    body.dark-mode .badge-dark {
      background-color: rgba(248, 250, 252, 0.1) !important;
      color: #f8fafc !important;
      border: 1px solid rgba(248, 250, 252, 0.2) !important;
    }
    body.dark-mode .badge-primary {
      background-color: rgba(31, 59, 179, 0.2) !important;
      color: #38bdf8 !important;
      border: 1px solid rgba(31, 59, 179, 0.4) !important;
    }
    body.dark-mode #liveClock {
      background-color: #121212 !important;
      color: #ffffff !important;
      border-color: #292929 !important;
    }
    body.dark-mode .modal-content {
      background-color: #121212 !important;
      border: 1px solid #292929 !important;
      color: #e2e8f0 !important;
    }
    body.dark-mode .modal-header .modal-title {
      color: #ffffff !important;
    }
    body.dark-mode .btn-close {
      filter: invert(1);
    }
    .theme-setting-wrapper {
      display: none !important;
    }
  </style>
</head>
<body class="sidebar-dark">
  <div class="container-scroller"> 
    @include('template.navbar')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      @include('template.settings')
      <!-- partial -->
      @include('template.sidebar')
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          @yield('content')
        </div>
        <!-- content-wrapper ends -->
        @include('template.footer')
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  @include('template.scripts')
  @stack('scripts')
  
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Remove temporary styles once DOM finishes loading
      const tempStyle = document.getElementById('temp-dark-mode');
      if (tempStyle) tempStyle.remove();
      
      const themeToggle = document.getElementById('themeToggle');
      const themeToggleMoon = document.getElementById('themeToggleMoon');
      const themeToggleSun = document.getElementById('themeToggleSun');
      const body = document.body;

      function applyTheme(theme) {
        if (theme === 'dark') {
          body.classList.add('dark-mode');
          themeToggleMoon.classList.add('d-none');
          themeToggleSun.classList.remove('d-none');
        } else {
          body.classList.remove('dark-mode');
          themeToggleMoon.classList.remove('d-none');
          themeToggleSun.classList.add('d-none');
        }
      }

      // Read preference on load
      const currentTheme = localStorage.getItem('theme') || 'light';
      applyTheme(currentTheme);

      // Event listener for click interaction
      themeToggle.addEventListener('click', function(e) {
        e.preventDefault();
        const newTheme = body.classList.contains('dark-mode') ? 'light' : 'dark';
        localStorage.setItem('theme', newTheme);
        applyTheme(newTheme);
        
        // Refresh Chart.js text colors if present
        if (window.salesChart) {
          const isDark = newTheme === 'dark';
          const gridColor = isDark ? 'rgba(255, 255, 255, 0.05)' : '#f3f3f3';
          const textColor = isDark ? '#94a3b8' : '#6c757d';
          
          if (window.salesChart.options.scales) {
            window.salesChart.options.scales.xAxes[0].ticks.fontColor = textColor;
            window.salesChart.options.scales.yAxes[0].ticks.fontColor = textColor;
            window.salesChart.options.scales.yAxes[0].gridLines.color = gridColor;
            window.salesChart.update();
          }
        }
      });

      // Live Dynamic Clock Update Logic
      function updateClock() {
        const clockElement = document.getElementById('clockDateTime');
        if (!clockElement) return;
        
        const now = new Date();
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        
        const dayName = days[now.getDay()];
        const day = String(now.getDate()).padStart(2, '0');
        const monthName = months[now.getMonth()];
        const year = now.getFullYear();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        clockElement.textContent = `${dayName}, ${day} ${monthName} ${year} - ${hours}:${minutes}:${seconds}`;
      }
      
      setInterval(updateClock, 1000);
      updateClock();
    });
  </script>
</body>

</html>
