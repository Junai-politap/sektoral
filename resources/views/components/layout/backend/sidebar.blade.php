  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('backend.dashboard') }}" class="brand-link">
      <img src="{{ url('public/backend') }}/dist/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Sektoral Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ url('public/backend') }}/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="{{ route('backend.profile.edit') }}" class="d-block">{{ auth()->user()->name ?? 'Administrator' }}</a>
          <small class="text-muted text-uppercase">{{ str_replace('_', ' ', auth()->user()->role ?? '') }}</small>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="{{ route('backend.dashboard') }}" class="nav-link {{ request()->routeIs('backend.dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard Monitoring</p>
            </a>
          </li>

          <li class="nav-header">DATA &amp; ETL</li>
          <li class="nav-item">
            <a href="{{ route('backend.datasets.index') }}" class="nav-link {{ request()->routeIs('backend.datasets.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-database"></i>
              <p>Dataset &amp; Series</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('backend.sync.index') }}" class="nav-link {{ request()->routeIs('backend.sync.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-sync-alt"></i>
              <p>Sinkronisasi API</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('backend.import.index') }}" class="nav-link {{ request()->routeIs('backend.import.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-file-import"></i>
              <p>Import CSV / Excel</p>
            </a>
          </li>

          <li class="nav-header">ANALISIS &amp; PUBLIKASI</li>
          <li class="nav-item">
            <a href="{{ route('backend.analysis.index') }}" class="nav-link {{ request()->routeIs('backend.analysis.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-chart-line"></i>
              <p>Analisis Statistik &amp; Tren</p>
            </a>
          </li>

          <li class="nav-header">MASTER DATA</li>
          <li class="nav-item">
            <a href="{{ route('backend.sectors.index') }}" class="nav-link {{ request()->routeIs('backend.sectors.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>Sektor</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('backend.opds.index') }}" class="nav-link {{ request()->routeIs('backend.opds.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-building"></i>
              <p>OPD Produsen</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('backend.regions.index') }}" class="nav-link {{ request()->routeIs('backend.regions.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-map-marked-alt"></i>
              <p>Wilayah</p>
            </a>
          </li>

          <li class="nav-header">SISTEM</li>
          @if ((auth()->user()->role ?? '') === 'super_admin')
            <li class="nav-item">
              <a href="{{ route('backend.users.index') }}" class="nav-link {{ request()->routeIs('backend.users.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-users-cog"></i>
                <p>Manajemen Akun</p>
              </a>
            </li>
          @endif
          <li class="nav-item">
            <a href="{{ route('backend.activity-logs.index') }}" class="nav-link {{ request()->routeIs('backend.activity-logs.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-history"></i>
              <p>Log Aktivitas</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('backend.profile.edit') }}" class="nav-link {{ request()->routeIs('backend.profile.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user-edit"></i>
              <p>Profil Saya</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
