<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Artikel & Kajian - Pondok Pesantren Modern Khafidul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Pondok Pesantren Modern Khafidul Quran Pemalang" name="description">

    <link href="{{ asset('img/logo.png') }}" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #0B3D2E;
            --dark-blue: #1B5E20;
            --accent-yellow: #4CAF50;
        }

        /* --- Gaya Kartu Artikel (Article Card) --- */
        .article-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #edf2f7;
            transition: 0.3s;
            height: 100%;
        }
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .article-img-wrap {
            position: relative;
            height: 220px;
            overflow: hidden;
        }
        .article-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .article-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--accent-yellow);
            color: #000;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .article-body {
            padding: 24px;
        }
        .article-meta {
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 10px;
        }
        .article-title {
            font-weight: 700;
            color: var(--dark-blue);
            font-size: 1.2rem;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        .article-title a {
            color: var(--dark-blue);
            text-decoration: none;
            transition: 0.2s;
        }
        .article-title a:hover {
            color: var(--primary-blue);
        }
        .article-author {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            border-top: 1px solid #edf2f7;
            padding-top: 15px;
        }
        .author-img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            background: #ddd;
        }

        /* --- Gaya Komponen Penunjang / Sidebar Widget --- */
        .widget-box {
            background: white;
            border-radius: 16px;
            padding: 25px;
            border: 1px solid #edf2f7;
        }
        .widget-title {
            font-weight: 700;
            color: var(--dark-blue);
            border-bottom: 2px solid var(--accent-yellow);
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .link-hover {
            transition: 0.2s;
        }
        .link-hover:hover {
            color: var(--primary-blue) !important;
            padding-left: 5px;
        }
    </style>
</head>

<body style="background-color: #f8f9fa;">
@include('web.layout.header')

    <div class="container-fluid" style="position: relative; background: linear-gradient(135deg, #0B3D2E 0%, #1B5E20 100%); min-height: 300px; display: flex; align-items: center; color: white; padding: 40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <h1 class="m-0 text-white" style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2;">Artikel, Opini <br><span class="text-warning">& Kajian Islami</span></h1>
            <div class="mt-4" style="display: inline-flex; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 8px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.9rem;">
                <a href="index.html" class="text-decoration-none text-white">Beranda</a> 
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size: 0.7rem; line-height: 24px;"></i> 
                <span class="text-warning fw-bold">Artikel & Kajian</span>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="shadow-sm" style="background: #fff; padding: 50px 35px; border-radius: 24px; margin-top: -40px; position: relative; z-index: 5;">
            <div class="row g-5">
                
                <div class="col-lg-8">
                    <div class="text-center text-lg-start mb-4">
                        <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Literasi Santri</span>
                        <h2 class="fw-bold h2 mt-2 mb-4" style="color: #1B5E20;">Kajian & Karya Tulis</h2>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="article-card">
                                <div class="row g-0">
                                    <div class="col-md-5">
                                        <div class="article-img-wrap h-100">
                                            <img src="https://images.unsplash.com/photo-1504052434569-70ad5836ab65?auto=format&fit=crop&q=80" class="article-img" alt="Kajian">
                                            <span class="article-badge">Kajian Fiqih</span>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="article-body">
                                            <div class="article-meta"><i class="bi bi-calendar-event me-2 text-primary"></i>12 Maret 2026</div>
                                            <h4 class="article-title"><a href="#">Adab Menuntut Ilmu dalam Kitab Ta'lim Muta'allim</a></h4>
                                            <p class="text-muted small">Mencari ilmu bukan hanya soal kepintaran otak, melainkan tentang bagaimana seorang murid memuliakan guru dan kitabnya...</p>
                                            <div class="article-author">
                                                <img src="https://via.placeholder.com/50" class="author-img" alt="Santri">
                                                <span class="small fw-bold text-dark">Oleh: Ahmad Zaki (Santri MA)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="article-card">
                                <div class="article-img-wrap">
                                    <img src="https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&q=80" class="article-img" alt="Buku">
                                    <span class="article-badge">Opini Santri</span>
                                </div>
                                <div class="article-body">
                                    <div class="article-meta"><i class="bi bi-calendar-event me-2 text-primary"></i>10 Maret 2026</div>
                                    <h5 class="article-title"><a href="#">Menyeimbangkan Hafalan Al-Qur'an dan Teknologi</a></h5>
                                    <p class="text-muted small text-truncate">Bagaimana santri modern memanfaatkan aplikasi digital tanpa mendistraksi fokus muraja'ah...</p>
                                    <div class="article-author">
                                        <span class="small fw-bold text-dark">Oleh: Siti Aminah</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="article-card">
                                <div class="article-img-wrap">
                                    <img src="https://images.unsplash.com/photo-1435527173128-983b87df0114?auto=format&fit=crop&q=80" class="article-img" alt="Ibadah">
                                    <span class="article-badge">Kisah Inspiratif</span>
                                </div>
                                <div class="article-body">
                                    <div class="article-meta"><i class="bi bi-calendar-event me-2 text-primary"></i>08 Maret 2026</div>
                                    <h5 class="article-title"><a href="#">Pengalaman Pertama Khidmah di Masyarakat Desa</a></h5>
                                    <p class="text-muted small text-truncate text-wrap">Cerita pengabdian sosial santri akhir dalam mengajar TPA dan memimpin majelis...</p>
                                    <div class="article-author">
                                        <span class="small fw-bold text-dark">Oleh: Tim Alumni 2025</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 d-flex justify-content-center">
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item active"><a class="page-link shadow-sm" href="#">1</a></li>
                                <li class="page-item"><a class="page-link shadow-sm" href="#">2</a></li>
                                <li class="page-item"><a class="page-link shadow-sm" href="#">Berikutnya</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="mb-4 p-4 widget-box shadow-sm">
                        <h5 class="widget-title">Kategori Kajian</h5>
                        <div class="d-flex flex-column gap-2" style="font-size: 0.95rem;">
                            <a href="#" class="text-dark text-decoration-none border-bottom pb-2 d-flex justify-content-between align-items-center link-hover">
                                <span><i class="fas fa-chevron-right me-2 text-primary small"></i>Kajian Fiqih</span>
                                <span class="badge bg-primary rounded-pill">5</span>
                            </a>
                            <a href="#" class="text-dark text-decoration-none border-bottom pb-2 d-flex justify-content-between align-items-center link-hover">
                                <span><i class="fas fa-chevron-right me-2 text-primary small"></i>Opini & Cerpen</span>
                                <span class="badge bg-primary rounded-pill">12</span>
                            </a>
                            <a href="#" class="text-dark text-decoration-none d-flex justify-content-between align-items-center link-hover">
                                <span><i class="fas fa-chevron-right me-2 text-primary small"></i>Tafsir Ringkas</span>
                                <span class="badge bg-primary rounded-pill">3</span>
                            </a>
                        </div>
                    </div>

                    <div class="p-4 widget-box shadow-sm">
                        <h5 class="widget-title">Penulis Teraktif</h5>
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-center">
                                <img src="https://via.placeholder.com/40" class="rounded-circle me-3" alt="Writer">
                                <div>
                                    <h6 class="mb-0 small fw-bold text-dark">Ahmad Zaki</h6>
                                    <small class="text-muted">4 Artikel</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center border-top pt-2">
                                <img src="https://via.placeholder.com/40" class="rounded-circle me-3" alt="Writer">
                                <div>
                                    <h6 class="mb-0 small fw-bold text-dark">Siti Aminah</h6>
                                    <small class="text-muted">3 Artikel</small>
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
    <script src="js/main.js"></script>
</body>

</html>