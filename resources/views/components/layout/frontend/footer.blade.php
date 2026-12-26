        <!-- Footer Start -->
        <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-4">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="text-secondary mb-4">Portal Data Sektoral</h4>
                            <p class="text-white-50">
                                Sistem Informasi Analisis Statistik Deskriptif dan Tren Data Multi-Sektoral Kabupaten Ketapang berbasis Portal Satu Data.
                            </p>
                            <a href="https://satudata.ketapangkab.go.id" target="_blank"><i class="fas fa-globe me-2"></i> satudata.ketapangkab.go.id</a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="text-secondary mb-4">Menu Utama</h4>
                            <a href="{{ route('frontend.dashboard') }}"><i class="fas fa-angle-right me-2"></i> Dashboard Publik</a>
                            <a href="{{ route('frontend.datasets.index') }}"><i class="fas fa-angle-right me-2"></i> Katalog Data Sektoral</a>
                            <a href="{{ route('frontend.statistics') }}"><i class="fas fa-angle-right me-2"></i> Analisis Statistik Deskriptif</a>
                            <a href="{{ route('frontend.trends') }}"><i class="fas fa-angle-right me-2"></i> Analisis Tren &amp; Komparasi</a>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="text-secondary mb-4">Sumber &amp; Metodologi</h4>
                            <p class="text-white-50 mb-2">
                                Seluruh perhitungan statistik deskriptif (Mean, Median, Modus, Min, Max, Range, Standar Deviasi) dan pertumbuhan tren dihitung otomatis dari dataset terverifikasi.
                            </p>
                            <a href="{{ route('backend.login') }}"><i class="fas fa-angle-right me-2"></i> Panel Administrator</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

        <!-- Copyright Start -->
        <div class="container-fluid copyright py-4">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-md-0">
                        <span class="text-white"><i class="fas fa-copyright text-light me-2"></i>Portal Analisis Satu Data Kabupaten Ketapang</span>
                    </div>
                    <div class="col-md-6 text-center text-md-end text-white">
                        Data Sektoral Multi-Sektoral
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>
