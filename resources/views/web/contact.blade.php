<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Hubungi Kami - Ponpes Khafidul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root { --primary:#1B5E20; --accent:#FBC02D; --dark:#0B3D2E; --soft:#E8F5E9; }
        body { font-family:'Nunito',sans-serif; background:#f4f8f4; color:#334155; margin:0; padding:0; }
        .contact-hero{position:relative;overflow:hidden;background:linear-gradient(135deg,#06281A 0%,#0B3D2E 45%,#1B5E20 100%);padding:56px 0 110px;color:#fff}
        .contact-hero::before,.contact-hero::after{content:"";position:absolute;border-radius:50%;pointer-events:none}
        .contact-hero::before{width:320px;height:320px;right:-80px;top:-120px;background:rgba(255,255,255,.05)}
        .contact-hero::after{width:220px;height:220px;left:-60px;bottom:-80px;background:rgba(251,192,45,.09)}
        .hero-badge{display:inline-flex;align-items:center;gap:.5rem;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.16);padding:.45rem 1rem;border-radius:999px;font-size:.82rem;font-weight:700;letter-spacing:.4px}
        .hero-title{font-size:clamp(2rem,5vw,3.3rem);font-weight:800;line-height:1.15;margin:1rem 0 .75rem}
        .hero-title span{color:var(--accent)}
        .hero-text{max-width:640px;color:rgba(255,255,255,.84);font-size:1rem;line-height:1.8;margin:0}
        .breadcrumb-box{display:inline-flex;align-items:center;background:rgba(255,255,255,.1);backdrop-filter:blur(10px);padding:8px 22px;border-radius:50px;border:1px solid rgba(255,255,255,.18);font-size:.9rem;margin-top:1.5rem}
        .contact-wrap{margin-top:-58px;position:relative;z-index:5;padding-bottom:3.5rem}
        .glass-card{background:#fff;border:1px solid rgba(11,61,46,.06);border-radius:24px;box-shadow:0 18px 45px rgba(15,23,42,.06)}
        .info-panel{background:linear-gradient(180deg,#0B3D2E 0%,#14532D 100%);color:#fff;border-radius:24px;padding:2rem;height:100%;position:relative;overflow:hidden}
        .info-panel::after{content:"";position:absolute;width:180px;height:180px;border-radius:50%;background:rgba(251,192,45,.12);right:-60px;bottom:-60px;pointer-events:none}
        .info-panel h4,.form-panel h4,.map-card h4{font-weight:800}
        .info-panel p{color:rgba(255,255,255,.82);line-height:1.8}
        .info-item{display:flex;gap:1rem;padding:1rem 0;border-bottom:1px solid rgba(255,255,255,.1);position:relative}
        .info-item:last-of-type{border-bottom:0;padding-bottom:0}
        .info-icon{width:46px;height:46px;min-width:46px;border-radius:14px;background:rgba(255,255,255,.12);display:inline-flex;align-items:center;justify-content:center;color:#FBC02D;font-size:1.05rem}
        .info-item h6{font-weight:700;margin-bottom:.2rem;color:#fff}
        .info-item p,.info-item a{margin:0;color:rgba(255,255,255,.82);font-size:.93rem;line-height:1.7;text-decoration:none}
        .info-item a:hover{color:#FBC02D}
        .quick-actions .btn{border-radius:12px;font-weight:700;padding:.65rem 1rem}
        .form-panel{padding:2rem}
        .section-label{display:inline-block;color:#1B5E20;background:#E8F5E9;font-size:.78rem;font-weight:800;letter-spacing:.5px;text-transform:uppercase;padding:.4rem .8rem;border-radius:999px;margin-bottom:.75rem}
        .form-control,.form-select{border-radius:12px;padding:.8rem 1rem;border:1px solid #dbe4dc}
        .form-control:focus,.form-select:focus{border-color:#81C784;box-shadow:0 0 0 .2rem rgba(27,94,32,.14)}
        .btn-send{background:linear-gradient(135deg,#14532D,#2E7D32);border:0;border-radius:12px;padding:.9rem 1.25rem;font-weight:700;color:#fff}
        .btn-send:hover{background:linear-gradient(135deg,#1B5E20,#14532D);color:#fff}
        .map-card{padding:1.25rem}
        .map-frame{border-radius:18px;overflow:hidden;border:1px solid #e5ece6}
        .mini-note{background:#f7fbf7;border:1px solid #e3efe4;border-radius:14px;padding:1rem 1.1rem;color:#4b5563;font-size:.92rem}
        @media(max-width:991.98px){.contact-hero{padding:48px 0 92px}.contact-wrap{margin-top:-48px}.info-panel,.form-panel{padding:1.5rem}}
    </style>
</head>

<body>
@include('web.layout.header')
    <section class="contact-hero">
        <div class="container px-4 position-relative">
            <div class="hero-badge"><i class="bi bi-chat-dots-fill text-warning"></i>Hubungi Pesantren</div>
            <h1 class="hero-title">Mari Terhubung dengan <br><span>Khafidul Quran</span></h1>
            <p class="hero-text">Kami siap membantu informasi pendaftaran santri, program pendidikan, kegiatan pesantren, hingga kunjungan ke Pondok Pesantren Modern Khafidul Quran Pemalang.</p>
            <div class="breadcrumb-box">
                <a href="{{ route('beranda') }}" class="text-decoration-none text-white">Beranda</a>
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size:.7rem;"></i>
                <span class="text-warning fw-bold">Kontak</span>
            </div>
        </div>
    </section>

    <section class="contact-wrap">
        <div class="container px-4">
            <div class="glass-card p-3 p-lg-4">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="info-panel">
                            <span class="section-label" style="background:rgba(255,255,255,.12);color:#FBC02D;">Informasi Kontak</span>
                            <h4 class="mb-3">Kami Siap Membantu</h4>
                            <p class="mb-4">Hubungi admin pesantren untuk pertanyaan pendaftaran, kegiatan santri, atau informasi umum.</p>

                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-geo-alt-fill"></i></div>
                                <div>
                                    <h6>Alamat Pondok</h6>
                                    <p>Jl. Gunung Muria No. 07, Desa Jatirejo, Kec. Ampelgading, Kab. Pemalang, Jawa Tengah</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-telephone-fill"></i></div>
                                <div>
                                    <h6>Telepon / WhatsApp</h6>
                                    <a href="https://wa.me/6287830520112" target="_blank" rel="noopener">+62 878-3052-0112</a>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
                                <div>
                                    <h6>Email Resmi</h6>
                                    <a href="mailto:ponpeskhafidulquran@gmail.com">ponpeskhafidulquran@gmail.com</a>
                                </div>
                            </div>

                            <div class="quick-actions d-grid gap-2 mt-4 position-relative">
                                <a href="https://wa.me/6287830520112" target="_blank" rel="noopener" class="btn btn-warning text-dark"><i class="fab fa-whatsapp me-2"></i>Chat WhatsApp</a>
                                <a href="mailto:ponpeskhafidulquran@gmail.com" class="btn btn-outline-light"><i class="bi bi-envelope me-2"></i>Kirim Email</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="form-panel">
                            <span class="section-label">Kirim Pesan</span>
                            <h4 class="mb-2" style="color:#0B3D2E;">Sampaikan Pertanyaan Anda</h4>
                            <p class="text-muted mb-4">Isi formulir di bawah ini, tim kami akan merespons secepat mungkin.</p>
                            <form>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="name" placeholder="Masukkan nama Anda">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold">Email</label>
                                        <input type="email" class="form-control" id="email" placeholder="nama@email.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label fw-semibold">No. WhatsApp</label>
                                        <input type="text" class="form-control" id="phone" placeholder="08xxxxxxxxxx">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="subject" class="form-label fw-semibold">Subjek</label>
                                        <input type="text" class="form-control" id="subject" placeholder="Contoh: Info Pendaftaran">
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label fw-semibold">Pesan</label>
                                        <textarea class="form-control" id="message" rows="5" placeholder="Tulis pesan Anda di sini..."></textarea>
                                    </div>
                                    <div class="col-12 d-flex flex-wrap gap-3 align-items-center">
                                        <button class="btn btn-send px-4" type="submit"><i class="bi bi-send-fill me-2"></i>Kirim Pesan Sekarang</button>
                                        <div class="mini-note flex-grow-1"><i class="bi bi-info-circle-fill text-success me-2"></i>Atau hubungi langsung via WhatsApp untuk respon lebih cepat.</div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card map-card mt-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                    <div>
                        <span class="section-label">Lokasi</span>
                        <h4 class="mb-1" style="color:#0B3D2E;">Peta Pondok Pesantren</h4>
                        <p class="text-muted mb-0">Temukan lokasi Ponpes Modern Khafidul Quran Pemalang dengan mudah.</p>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query=Pondok+Pesantren+Modern+Khafidul+Quran+Pemalang" target="_blank" rel="noopener" class="btn btn-outline-success rounded-pill px-4 fw-bold">
                        <i class="bi bi-geo-alt-fill me-2"></i>Buka di Google Maps
                    </a>
                </div>
                <div class="map-frame ratio ratio-21x9">
                    <iframe src="https://www.google.com/maps?q=Pondok+Pesantren+Modern+Khafidul+Quran+Pemalang&output=embed" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi Pondok Pesantren Modern Khafidul Quran"></iframe>
                </div>
            </div>
        </div>
    </section>

@include('web.layout.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>