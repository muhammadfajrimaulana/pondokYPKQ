<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Prestasi Santri - Pondok Pesantren Modern Khafidul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Pondok Pesantren Modern Khafidul Quran Pemalang" name="description">
    <link href="{{ asset('img/logo.png') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .prestasi-card { border-radius: 20px; transition: transform .3s ease, box-shadow .3s ease; border: 1px solid rgba(11,61,46,.06); }
        .prestasi-card:hover { transform: translateY(-8px); box-shadow: 0 18px 40px rgba(11,61,46,.14) !important; }
        .prestasi-card .prestasi-img { height: 230px; object-fit: cover; transition: transform .5s ease; }
        .prestasi-card:hover .prestasi-img { transform: scale(1.04); }
        .prestasi-badge { background: linear-gradient(135deg, #0B3D2E, #2E7D32); border-radius: 30px; font-size: .72rem; letter-spacing: .4px; padding: .45rem .9rem; }
        .prestasi-info { display: flex; align-items: center; gap: .65rem; color: #5f6f65; font-size: .9rem; }
        .prestasi-info .icon { width: 32px; height: 32px; border-radius: 10px; background: #E8F5E9; color: #1B5E20; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .prestasi-info strong { color: #06281A; font-weight: 600; }
    </style>
</head>
<body style="background-color: #f8f9fa;">
@include('web.layout.header')

    <div class="container-fluid" style="position: relative; background: linear-gradient(135deg, #041A12 0%, #2E7D32 100%); min-height: 300px; display: flex; align-items: center; color: white; padding: 40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <h1 class="m-0 text-white" style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2;">Prestasi <br><span class="text-warning">Santri</span></h1>
            <div class="mt-4" style="display: inline-flex; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 8px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.9rem;">
                <a href="{{ route('beranda') }}" class="text-decoration-none text-white">Beranda</a>
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size: 0.7rem; line-height: 24px;"></i>
                <span class="text-warning fw-bold">Prestasi Santri</span>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="shadow-sm" style="background: #fff; padding: 50px 35px; border-radius: 24px; margin-top: -40px; position: relative; z-index: 5;">
            <div class="text-center mb-5">
                <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Capaian Santri</span>
                <h2 class="fw-bold h2 mt-2 mb-3" style="color: #06281A;">Prestasi Santri</h2>
                <p class="text-muted mx-auto" style="max-width: 720px; line-height: 1.8;">Berbagai prestasi yang diraih santri Pondok Pesantren Modern Khafidul Quran dalam bidang akademik, keagamaan, dan non-akademik.</p>
            </div>

                                    <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="prestasi-card bg-white h-100 shadow-sm overflow-hidden">
                        <div class="position-relative overflow-hidden">
                            <img src="{{ asset('img/pondok/gambar7.jpg') }}" alt="Prestasi Santri" class="w-100 prestasi-img">
                            <span class="badge prestasi-badge position-absolute top-0 start-0 m-3">Keagamaan</span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-3" style="color:#06281A; line-height:1.45;">Juara Musabaqah Hifdzil Qur'an</h5>
                            <div class="d-flex flex-column gap-2">
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-user"></i></span><span><strong>Nama Santri:</strong> Ahmad Fauzan</span></div>
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-map-marker-alt"></i></span><span><strong>Lokasi:</strong> Pemalang, Jawa Tengah</span></div>
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-calendar-alt"></i></span><span><strong>Tanggal:</strong> 12 Februari 2026</span></div>
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-trophy"></i></span><span><strong>Tingkat:</strong> Kabupaten</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="prestasi-card bg-white h-100 shadow-sm overflow-hidden">
                        <div class="position-relative overflow-hidden">
                            <img src="{{ asset('img/pondok/gambar8.jpg') }}" alt="Prestasi Santri" class="w-100 prestasi-img">
                            <span class="badge prestasi-badge position-absolute top-0 start-0 m-3">Akademik</span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-3" style="color:#06281A; line-height:1.45;">Olimpiade Sains Madrasah</h5>
                            <div class="d-flex flex-column gap-2">
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-user"></i></span><span><strong>Nama Santri:</strong> Siti Aisyah</span></div>
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-map-marker-alt"></i></span><span><strong>Lokasi:</strong> Tegal, Jawa Tengah</span></div>
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-calendar-alt"></i></span><span><strong>Tanggal:</strong> 5 Maret 2026</span></div>
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-trophy"></i></span><span><strong>Tingkat:</strong> Wilayah</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="prestasi-card bg-white h-100 shadow-sm overflow-hidden">
                        <div class="position-relative overflow-hidden">
                            <img src="{{ asset('img/pondok/gambar4.png') }}" alt="Prestasi Santri" class="w-100 prestasi-img">
                            <span class="badge prestasi-badge position-absolute top-0 start-0 m-3">Non-Akademik</span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-3" style="color:#06281A; line-height:1.45;">Lomba Pidato Bahasa Arab</h5>
                            <div class="d-flex flex-column gap-2">
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-user"></i></span><span><strong>Nama Santri:</strong> Muhammad Rizki</span></div>
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-map-marker-alt"></i></span><span><strong>Lokasi:</strong> Pekalongan, Jawa Tengah</span></div>
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-calendar-alt"></i></span><span><strong>Tanggal:</strong> 20 April 2026</span></div>
                                <div class="prestasi-info"><span class="icon"><i class="fa fa-trophy"></i></span><span><strong>Tingkat:</strong> Antar Pesantren</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
@include('web.layout.footer')
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>