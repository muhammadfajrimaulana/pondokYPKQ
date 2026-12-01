    <div class="site-header">
    <style>
        .site-header .text-primary { color: #1B5E20 !important; }
        .site-header .bg-primary { background: linear-gradient(135deg, #0B3D2E, #1B5E20) !important; }
        .site-header .border-primary { border-color: #1B5E20 !important; }
        .site-header .btn-primary { background: linear-gradient(135deg, #14532D, #1B5E20); border-color: #14532D; color: #fff; }
        .site-header .btn-primary:hover,
        .site-header .btn-primary:focus,
        .site-header .btn-primary:active,
        .site-header .btn-primary.active { background: linear-gradient(135deg, #1B5E20, #14532D); border-color: #0B3D2E; color: #fff; }
        .site-header .navbar-light .navbar-nav .nav-link:hover { color: #1B5E20 !important; }
        @media (max-width: 991.98px) {
            .site-header .navbar { padding-left: 1rem !important; padding-right: 1rem !important; padding-top: .75rem !important; padding-bottom: .75rem !important; }
            .site-header .navbar-brand { flex: 1 1 auto; min-width: 0; gap: .5rem; }
            .site-header .navbar-brand img { height: 40px !important; margin-right: .5rem !important; flex: 0 0 auto; }
            .site-header .navbar-brand > div { min-width: 0; }
            .site-header .navbar-brand span { font-size: .72rem !important; line-height: 1.2 !important; letter-spacing: .2px !important; }
            .site-header .navbar-brand span:last-child { font-size: .9rem !important; }
            .site-header .navbar-collapse { margin-top: .75rem; padding-top: .75rem; border-top: 1px solid #e5e7eb; }
            .site-header .navbar-nav { width: 100%; align-items: stretch !important; }
            .site-header .navbar-nav .nav-link { padding: .6rem .75rem !important; margin-left: 0 !important; margin-right: 0 !important; border-radius: .5rem; }
            .site-header .navbar-nav .dropdown { margin-left: 0 !important; margin-right: 0 !important; }
            .site-header .navbar-nav .dropdown-menu { box-shadow: none; background: #f8faf8; margin: 0; padding: .25rem .5rem; }
            .site-header .navbar-nav .dropdown-item { padding: .5rem .75rem; }
            .site-header .navbar-nav .btn-primary { width: 100%; margin: .5rem 0 0 !important; }
            .site-header .navbar-nav > .nav-link.ms-2 { margin-left: 0 !important; }
        }
        @media (max-width: 575.98px) {
            .site-header .navbar-brand img { height: 34px !important; }
            .site-header .navbar-brand span { font-size: .62rem !important; }
            .site-header .navbar-brand span:last-child { font-size: .8rem !important; }
        }
    </style>
    <div class="container-fluid px-5 d-none d-lg-block" style="background-color: #0B3D2E;">
        <div class="row gx-0">
            <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 40px;">
                    <small class="me-3 text-light"><i class="fa fa-map-marker-alt me-2"></i>Jl Gunung Muria No 07 Desa
                        Jatirejo</small>
                    <small class="text-light"><i class="fa fa-envelope me-2"></i>ponpeskhafidulquran@gmail.com</small>
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center" style="height: 40px;">
                    <a class="text-light me-3 text-decoration-none small" href=""><i
                            class="fab fa-facebook-f"></i></a>
                    <a class="text-light me-3 text-decoration-none small" href=""><i
                            class="fab fa-instagram"></i></a>
                    <a class="text-light me-3 text-decoration-none small" href=""><i
                            class="fab fa-youtube"></i></a>
                    <a class="text-light me-3 text-decoration-none small" href=""><i
                            class="fab fa-whatsapp"></i></a>
                    <a class="text-light me-3 text-decoration-none small" href=""><i
                            class="fab fa-tiktok"></i></a>
                    <span class="text-light me-3">|</span>
                    <a class="btn btn-sm btn-outline-light px-3 py-1 text-uppercase fw-bold" href="{{ route('login') }}"
                        style="font-size: 0.75rem; border-radius: 4px;">Portal Login</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-5 py-3">
            <a href="{{ route('beranda') }}" class="navbar-brand p-0 d-flex align-items-center">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" style="height: 50px; width: auto;" class="me-3">
                <div class="lh-1">
                    <span class="fw-bold text-primary text-uppercase d-block"
                        style="font-size: 0.9rem; letter-spacing: 0.5px;">PONDOK PESANTREN MODERN</span>
                    <span class="fw-bold text-dark text-uppercase"
                        style="font-size: 1.1rem; color: #0B3D2E !important;">KHAFIDUL QURAN PEMALANG</span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0 align-items-lg-center">
                    <a href="{{ route('beranda') }}" class="nav-item nav-link active fw-bold text-uppercase mx-1"
                        style="font-size: 0.85rem;">Beranda</a>

                    <div class="nav-item dropdown mx-1">
                        <a href="#" class="nav-link dropdown-toggle fw-bold text-uppercase text-dark"
                            data-bs-toggle="dropdown" style="font-size: 0.85rem;">Profil</a>
                        <div class="dropdown-menu m-0 border-0 shadow-sm">
                            <a href="{{ route('sejarah') }}" class="dropdown-item">Sejarah</a>
                            <a href="{{ route('visi') }}" class="dropdown-item">Visi Dan Misi</a>
                            <a href="{{ route('pengurus') }}" class="dropdown-item">Struktur Kepengurusan</a>
                            <a href="{{ route('fasilitas') }}" class="dropdown-item">Fasilitas</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown mx-1">
                        <a href="#" class="nav-link dropdown-toggle fw-bold text-uppercase text-dark"
                            data-bs-toggle="dropdown" style="font-size: 0.85rem;">Jenjang</a>
                        <div class="dropdown-menu m-0 border-0 shadow-sm">
                            <a href="{{ route('madrasah-tsanawiyah') }}" class="dropdown-item">Madrasah
                                Tsanawiyah</a>
                            <a href="{{ route('madrasah-aliyah') }}" class="dropdown-item">Madrasah Aliyah</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown mx-1">
                        <a href="#" class="nav-link dropdown-toggle fw-bold text-uppercase text-dark"
                            data-bs-toggle="dropdown" style="font-size: 0.85rem;">Berita</a>
                        <div class="dropdown-menu m-0 border-0 shadow-sm">
                            <a href="{{ route('kabar-pondok') }}" class="dropdown-item">Kabar Pondok</a>
                            <a href="{{ route('artikel') }}" class="dropdown-item">Artikel Dan Kajian</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown mx-1">
                        <a href="#" class="nav-link dropdown-toggle fw-bold text-uppercase text-dark"
                            data-bs-toggle="dropdown" style="font-size: 0.85rem;">Dokumen</a>
                        <div class="dropdown-menu m-0 border-0 shadow-sm">
                            <a href="{{ route('santri') }}" class="dropdown-item">Santri</a>
                            <a href="{{ route('alumni') }}" class="dropdown-item">Alumni</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown mx-1">
                        <a href="#" class="nav-link dropdown-toggle fw-bold text-uppercase text-dark"
                            data-bs-toggle="dropdown" style="font-size: 0.85rem;">Galeri</a>
                        <div class="dropdown-menu m-0 border-0 shadow-sm">
                            <a href="{{ route('foto') }}" class="dropdown-item">Foto</a>
                            <a href="{{ route('video') }}" class="dropdown-item">Video</a>
                        </div>
                    </div>

                    <a href="{{ route('prestasi') }}" class="nav-item nav-link fw-bold text-uppercase mx-1 text-dark" style="font-size: 0.85rem;">Prestasi</a>
                    <a href="{{ route('contact') }}" class="nav-item nav-link fw-bold text-uppercase mx-1 text-dark" style="font-size: 0.85rem;">Kontak</a>
                    <a href="{{ route('daftar-online') }}" class="btn btn-primary fw-bold text-uppercase ms-lg-2 px-4 py-2" style="font-size: 0.85rem; border-radius: 10px;">Daftar Online</a>

                    <a href="#" class="nav-item nav-link text-dark ms-2" data-bs-toggle="modal"
                        data-bs-target="#searchModal">
                        <i class="fa fa-search"></i>
                    </a>
                </div>
            </div>
        </nav>
    </div>
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(6, 40, 26, .85);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input type="text" class="form-control bg-transparent border-primary p-3"
                            placeholder="Type search keyword">
                        <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
