<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Madrasah Aliayah - Pondok Pesantren Modern Khafidul Quran</title>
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

    <!-- TOPBAR -->
@include('web.layout.header')

    <!-- HEADER CONTENT -->
    <div class="container-fluid" style="position: relative; background: linear-gradient(135deg, #14532D 0%, #1B5E20 100%); min-height: 300px; display: flex; align-items: center; color: white; padding: 40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <p class="text-warning fw-bold mb-1" style="letter-spacing: 2px; font-size: 0.9rem;">JENJANG PENDIDIKAN</p>
            <h1 class="m-0 text-white" style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2;">Madrasah Aliyah<br><span class="text-warning">(MA) Jatirejo</span></h1>
            <div class="mt-4" style="display: inline-flex; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 8px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.9rem;">
                <a href="index.html" class="text-decoration-none text-white">Beranda</a> 
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size: 0.7rem; line-height: 24px;"></i> 
                <span class="text-warning fw-bold">Madrasah Aliyah Jatirejo</span>
            </div>
        </div>
    </div>

    <!-- SECTION CONTENT -->
    <section style="padding: 60px 0; background-color: #f0f9ff; margin-top: -40px; position: relative; z-index: 5;">
        <div class="container px-4">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div style="position: sticky; top: 120px; z-index: 1;">
                        <div style="background: white; padding: 12px; border-radius: 25px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);" class="mb-4">
                            <img src="img/PAI.jpeg" alt="Prodi PAI" class="img-fluid rounded w-100" style="border-radius: 15px !important;">
                        </div>
                        <div class="p-4 bg-white rounded shadow-sm border" style="border-radius: 20px !important;">
                            <h6 class="fw-bold mb-2 text-dark"><i class="fas fa-certificate text-warning me-2"></i> Status Akreditasi</h6>
                            <hr>
                            <p class="small text-muted mb-0">Terakreditasi <strong>BAIK</strong> oleh LAMDIK 2024</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Jenjang Pendidikan</span>
                    <h2 class="fw-bold mb-4" style="color: #2d3436; font-weight: 800;">Madrasah Aliyah Jatirejo</h2>
                    <div class="text-muted mb-5" style="line-height: 1.9; text-align: justify;">
                        <p>Madrasah Aliyah Jatirejo lahir ...</p>
                        <p>Secara forma...</p>
                        <div id="moreText" style="display: none;">
                            <p>Sejak awal perumusannya, kurikulum Prodi PAI dirancang dengan pendekatan KKNI Level 6...</p>
                        </div>
                        <button onclick="toggleText()" id="btnReadMore" class="btn btn-outline-primary rounded-pill px-4 fw-bold mt-2" style="font-size: 0.85rem; border-width: 2px;">Baca Selengkapnya</button>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <ul class="nav nav-pills mb-4" id="prodiTab" role="tablist" style="display: flex; flex-wrap: nowrap; overflow-x: auto; padding-bottom: 5px;">
                        <li class="nav-item" style="white-space: nowrap;"><a class="nav-link active" data-bs-toggle="pill" href="#visi" style="background: #fff; color: #004a99; border: 1px solid #ddd; border-radius: 50px; margin-right: 10px; font-weight: 600; font-size: 0.9rem;">Visi & Misi</a></li>
                        <li class="nav-item" style="white-space: nowrap;"><a class="nav-link" data-bs-toggle="pill" href="#tujuan" style="background: #fff; color: #004a99; border: 1px solid #ddd; border-radius: 50px; margin-right: 10px; font-weight: 600; font-size: 0.9rem;">Tujuan</a></li>
                        <li class="nav-item" style="white-space: nowrap;"><a class="nav-link" data-bs-toggle="pill" href="#strategi" style="background: #fff; color: #004a99; border: 1px solid #ddd; border-radius: 50px; margin-right: 10px; font-weight: 600; font-size: 0.9rem;">Strategi</a></li>
                    </ul>
                    <div class="tab-content bg-white p-4 border shadow-sm" style="border-radius: 20px;">
                        <div class="tab-pane fade show active" id="visi">
                            <h5 class="fw-bold text-dark mb-3">Visi</h5>
                            <p class="font-italic text-secondary border-start border-warning border-4 ps-3">"Menjadi Program Studi Pendidikan Agama Islam yang unggul dalam pengembangan keilmuan dan praktik pendidikan Islam berbasis moderasi beragama, teknologi pendidikan, dan kearifan lokal Banten pada tahun 2036."</p>
                            <h5 class="fw-bold text-dark mt-4 mb-3">Misi</h5>
                            <ul class="text-muted small" style="line-height: 1.8;">
                                <li>Menyelenggarakan pendidikan dan pembelajaran Pendidikan Agama Islam yang bermutu...</li>
                                <li>Mengembangkan penelitian di bidang Pendidikan Agama Islam yang inovatif...</li>
                                <li>Melaksanakan pengabdian kepada masyarakat berbasis hasil penelitian...</li>
                                <li>Menghasilkan lulusan yang memiliki kompetensi pedagogik, profesional, sosial...</li>
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="tujuan">
                            <h5 class="fw-bold text-dark mb-3">Tujuan Pendidikan</h5>
                            <p class="text-muted">Menyelenggarakan pendidikan dan pembelajaran Pendidikan Agama Islam yang bermutu, berbasis Kerangka Kualifikasi Nasional Indonesia (KKNI) dan Outcome Based Education (OBE), serta adaptif terhadap perkembangan ilmu pengetahuan dan teknologi.</p>
                        </div>
                        <div class="tab-pane fade" id="strategi">
                            <h5 class="fw-bold text-dark mb-3">Strategi Pengembangan</h5>
                            <p class="text-muted">Meningkatkan kualitas pendidikan dan penelitian di bidang Pendidikan Agama Islam melalui pengembangan kurikulum, peningkatan kapasitas dosen, serta penguatan kerjasama dengan berbagai lembaga pendidikan dan komunitas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="py-5 bg-white">
        <div class="container text-center px-4">
            <h3 class="fw-bold mb-5" style="font-weight: 800;">Keunggulan <span class="text-primary">Madrasah Aliyah Jatirejo</span></h3>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="shadow-sm" style="background: white; padding: 30px; border-radius: 20px; height: 100%; border: 1px solid #eee;">
                        <i class="fas fa-book-reader fa-3x text-warning mb-4"></i>
                        <h5 class="fw-bold">Kurikulum Terpadu</h5>
                        <p class="text-muted small mb-0">Sinkronisasi kurikulum Nasional dengan penguatan Ilmu Diniyah Pesantren.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="shadow-sm" style="background: white; padding: 30px; border-radius: 20px; height: 100%; border: 1px solid #eee;">
                        <i class="fas fa-quran fa-3x text-warning mb-4"></i>
                        <h5 class="fw-bold">Tahfidz Intensif</h5>
                        <p class="text-muted small mb-0">Program hafalan Al-Qur'an dengan metode khusus.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="shadow-sm" style="background: white; padding: 30px; border-radius: 20px; height: 100%; border: 1px solid #eee;">
                        <i class="fas fa-users fa-3x text-warning mb-4"></i>
                        <h5 class="fw-bold">Lingkungan Islami</h5>
                        <p class="text-muted small mb-0">Ekosistem pendidikan yang kondusif.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
<!-- GANTI BAGIAN CTA LAMA ANDA DENGAN KODE INI -->
<div class="container my-5 px-4">
    <div class="text-center shadow-lg" style="background-color: #0d47a1; border-radius: 20px; padding: 50px 30px; color: white; position: relative; overflow: hidden;">
        
        <!-- Judul -->
        <h2 class="fw-bold mb-3" style="font-weight: 700;"> <span style="color: #4CAF50;">Wujudkan Masa Depan Qur'ani</span></h2>
        
        <!-- Deskripsi -->
        <p class="mb-4" style="max-width: 600px; margin: 0 auto; opacity: 0.9;">
            Pendaftaran santri baru tahun ajaran 2026/2027 telah dibuka! Jadilah bagian dari lembaga yang mengedepankan kualitas dan nilai-nilai Islami.
        </p>

        <!-- Tombol -->
        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mt-4">
            <a href="#" class="btn btn-warning px-4 py-2 fw-bold" style="border-radius: 8px; color: #000;">DAFTAR SEKARANG</a>
            <a href="#" class="btn btn-outline-light px-4 py-2 fw-bold" style="border-radius: 8px;">HUBUNGI ADMIN</a>
        </div>

        <!-- Info Tambahan -->
        <div class="mt-4" style="font-size: 0.85rem; opacity: 0.8;">
            <i class="fas fa-info-circle me-1"></i> PENDAFTARAN TAHUN AJARAN 2026/2027 MASIH DIBUKA
        </div>
    </div>
</div>

    <!-- FOOTER -->
@include('web.layout.footer')

    <!-- SCRIPT -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    
    <script>
        function toggleText() {
            var moreText = document.getElementById("moreText");
            var btnText = document.getElementById("btnReadMore");
            if (moreText.style.display === "none") {
                moreText.style.display = "block";
                btnText.innerHTML = "Tampilkan Sedikit";
            } else {
                moreText.style.display = "none";
                btnText.innerHTML = "Baca Selengkapnya";
            }
        }
    </script>
</body>
</html>