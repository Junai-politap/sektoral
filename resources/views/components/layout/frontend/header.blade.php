        <!-- Topbar Start -->
        <div class="container-fluid bg-primary px-5 d-none d-lg-block">
            <div class="row gx-0 align-items-center">
                <div class="col-lg-6 text-center text-lg-start mb-lg-0">
                    <div class="d-flex">
                        <a href="https://satudata.ketapangkab.go.id" target="_blank" class="text-muted me-4">
                            <i class="fas fa-globe text-secondary me-2"></i>Portal Satu Data Kabupaten Ketapang
                        </a>
                        <span class="text-muted"><i class="fas fa-chart-pie text-secondary me-2"></i>Analisis Statistik &amp; Tren Multi-Sektoral</span>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a href="{{ route('frontend.statistics') }}" class="text-muted me-3">Metodologi</a>
                        <a href="{{ route('backend.login') }}" class="text-muted"><i class="fas fa-user-shield me-1"></i> Login Admin</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar & Hero Start -->
        <div class="container-fluid nav-bar p-0">
            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 px-lg-5 py-3 py-lg-0">
                <a href="{{ route('frontend.dashboard') }}" class="navbar-brand p-0">
                    <h1 class="display-6 text-secondary m-0">
                        <img src="{{ url('public/frontend') }}/img/brand-logo.png" class="img-fluid me-2" alt="Logo">Sektoral
                    </h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="{{ route('frontend.dashboard') }}" class="nav-item nav-link {{ request()->routeIs('frontend.dashboard') ? 'active' : '' }}">Dashboard</a>
                        <a href="{{ route('frontend.datasets.index') }}" class="nav-item nav-link {{ request()->routeIs('frontend.datasets.*') ? 'active' : '' }}">Data Sektoral</a>
                        <a href="{{ route('frontend.statistics') }}" class="nav-item nav-link {{ request()->routeIs('frontend.statistics') ? 'active' : '' }}">Analisis Statistik</a>
                        <a href="{{ route('frontend.trends') }}" class="nav-item nav-link {{ request()->routeIs('frontend.trends') ? 'active' : '' }}">Analisis Tren</a>
                        <a href="{{ route('frontend.berita') }}" class="nav-item nav-link {{ request()->routeIs('frontend.berita') ? 'active' : '' }}">Berita</a>
                        <a href="{{ route('frontend.kontak') }}" class="nav-item nav-link {{ request()->routeIs('frontend.kontak') ? 'active' : '' }}">Kontak</a>
                        <a href="{{ route('frontend.notifikasi') }}" class="nav-item nav-link {{ request()->routeIs('frontend.notifikasi') ? 'active' : '' }}">
                            <i class="fas fa-bell me-1"></i>Notifikasi
                        </a>
                    </div>
                    <button class="btn btn-primary btn-md-square border-secondary mb-3 mb-md-3 mb-lg-0 me-3" data-bs-toggle="modal" data-bs-target="#searchModal" title="Cari Dataset"><i class="fas fa-search"></i></button>
                    <a href="{{ route('frontend.datasets.index') }}" class="btn btn-primary border-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0">Jelajahi Data</a>
                </div>
            </nav>
        </div>
        <!-- Navbar & Hero End -->

        <!-- Modal Search Start -->
        <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content rounded-0">
                    <div class="modal-header">
                        <h4 class="modal-title text-secondary mb-0" id="searchModalLabel">Cari Indikator / Dataset Sektoral</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center">
                        <form action="{{ route('frontend.datasets.index') }}" method="GET" class="input-group w-75 mx-auto d-flex">
                            <input type="search" name="search" class="form-control p-3" placeholder="Masukkan kata kunci judul atau definisi indikator...">
                            <button type="submit" class="input-group-text btn btn-primary p-3"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Search End -->
