<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Kabar Pondok - Pondok Pesantren Modern Khafidul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Pondok Pesantren Modern Khafidul Quran Pemalang" name="description">

    <link href="img/logo.png" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body style="background-color: #f8f9fa;">
@include('web.layout.header')

    <div class="container-fluid" style="position: relative; background: linear-gradient(135deg, #0B3D2E 0%, #1B5E20 100%); min-height: 300px; display: flex; align-items: center; color: white; padding: 40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <h1 class="m-0 text-white" style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2;">Kabar Pondok <br><span class="text-warning">& Kegiatan Santri</span></h1>
            <div class="mt-4" style="display: inline-flex; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 8px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.9rem;">
                <a href="index.html" class="text-decoration-none text-white">Beranda</a> 
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size: 0.7rem; line-height: 24px;"></i> 
                <span class="text-warning fw-bold">Kabar Pondok</span>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="shadow-sm" style="background: #fff; padding: 50px 35px; border-radius: 24px; margin-top: -40px; position: relative; z-index: 5;">
            <div class="row g-5">
                
                <div class="col-lg-8">
                    <div class="text-center text-lg-start mb-4">
                        <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Informasi Aktual</span>
                        <h2 class="fw-bold h2 mt-2 mb-4" style="color: #1B5E20;">Berita Terbaru Pondok Pesantren</h2>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="shadow-sm" style="background: white; border-radius: 16px; overflow: hidden; border: 1px solid #edf2f7; transition: 0.3s; height: 100%;">
                                <img src="https://images.unsplash.com/photo-1540553016722-983e48a2cd10?auto=format&fit=crop&q=80" alt="Berita 1" style="height: 200px; object-fit: cover; width: 100%;">
                                <div class="p-4">
                                    <span class="d-block mb-2 small text-muted"><i class="bi bi-calendar-event me-2 text-primary"></i>12 Maret 2026</span>
                                    <h5 class="fw-bold" style="color: #1B5E20; line-height: 1.4; font-size: 1.1rem; min-height: 50px;">Pembangunan Gedung Baru Tahfidz Tahap Kedua Dimulai</h5>
                                    <a href="#" class="btn btn-sm btn-outline-primary px-3 rounded-pill mt-3 fw-bold" style="font-size: 0.8rem;">Selengkapnya</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="shadow-sm" style="background: white; border-radius: 16px; overflow: hidden; border: 1px solid #edf2f7; transition: 0.3s; height: 100%;">
                                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&q=80" alt="Berita 2" style="height: 200px; object-fit: cover; width: 100%;">
                                <div class="p-4">
                                    <span class="d-block mb-2 small text-muted"><i class="bi bi-calendar-event me-2 text-primary"></i>10 Maret 2026</span>
                                    <h5 class="fw-bold" style="color: #1B5E20; line-height: 1.4; font-size: 1.1rem; min-height: 50px;">Penerimaan Santri Baru (PSB) Tahun Ajaran 2026/2027</h5>
                                    <a href="#" class="btn btn-sm btn-outline-primary px-3 rounded-pill mt-3 fw-bold" style="font-size: 0.8rem;">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="mb-4 p-4 rounded-3 border bg-light shadow-sm" style="border-radius: 16px !important;">
                        <h5 class="fw-bold border-bottom pb-2 mb-3" style="color: #1B5E20; border-color: #4CAF50 !important;">Cari Berita</h5>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Cari berita...">
                            <button class="btn btn-primary px-3"><i class="bi bi-search"></i></button>
                        </div>
                    </div>

                    <div class="p-4 rounded-3 border bg-light shadow-sm" style="border-radius: 16px !important;">
                        <h5 class="fw-bold border-bottom pb-2 mb-3" style="color: #1B5E20; border-color: #4CAF50 !important;">Kategori Berita</h5>
                        <div class="d-flex flex-column gap-2" style="font-size: 0.95rem;">
                            <a href="#" class="text-dark text-decoration-none border-bottom pb-2 d-flex justify-content-between align-items-center link-hover">
                                <span><i class="fas fa-chevron-right me-2 text-primary small"></i>Kegiatan Pondok</span>
                            </a>
                            <a href="#" class="text-dark text-decoration-none border-bottom pb-2 d-flex justify-content-between align-items-center link-hover">
                                <span><i class="fas fa-chevron-right me-2 text-primary small"></i>Prestasi Santri</span>
                            </a>
                            <a href="#" class="text-dark text-decoration-none d-flex justify-content-between align-items-center link-hover">
                                <span><i class="fas fa-chevron-right me-2 text-primary small"></i>Info Pendaftaran</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@include('web.layout.footer')

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>

</html>