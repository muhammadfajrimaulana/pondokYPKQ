<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Galeri Video - Pondok Pesantren Modern Khafidul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Pondok Pesantren Modern Khafidul Quran Pemalang" name="description">

    <link href="img/logo.png" rel="icon">

    <!-- Google Web Fonts & Icon Stylesheet -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet & Local Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body style="background-color: #f8f9fa; font-family: 'Nunito', sans-serif;">

    <!-- ========================================== -->
    <!-- TOPBAR (Baris Paling Atas Berwarna Biru)   -->
    <!-- ========================================== -->
@include('web.layout.header')

    <!-- ========================================== -->
    <!-- INNER BANNER (Header Biru Gradasi Tengah)  -->
    <!-- ========================================== -->
    <div class="container-fluid" style="position: relative; background: linear-gradient(135deg, #0B3D2E 0%, #1B5E20 100%); min-height: 300px; display: flex; align-items: center; color: white; padding: 40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <h1 class="m-0 text-white" style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2;">Galeri <br><span class="text-warning">Dokumentasi Video</span></h1>
            <!-- Kotak Breadcrumb (Navigasi Beranda > Galeri Video) -->
            <div class="mt-4" style="display: inline-flex; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 8px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.9rem;">
                <a href="index.html" class="text-decoration-none text-white">Beranda</a> 
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size: 0.7rem; line-height: 24px;"></i> 
                <span class="text-warning fw-bold">Galeri Video</span>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MAIN CONTENT (Konten Video Kotak Putih)   -->
    <!-- ========================================== -->
    <div class="container mb-5">
        <div class="shadow-sm" style="background: #fff; padding: 50px 35px; border-radius: 24px; margin-top: -40px; position: relative; z-index: 5;">
            
            <!-- Filter Kategori Tombol (Sama persis dengan sistem pengelompokan halaman foto) -->
            <div class="text-center mb-5" id="filter-button-group">
                <button class="btn btn-filter px-4 py-2 mx-1 fw-bold active" data-filter="all" style="border-radius: 50px; font-size: 0.9rem; background-color: #0B3D2E; border-color: #0B3D2E; color: #fff; transition: all 0.3s;">Semua</button>
                <button class="btn btn-filter px-4 py-2 mx-1 fw-bold" data-filter="santri" style="border-radius: 50px; font-size: 0.9rem; background-color: transparent; border-color: #0B3D2E; color: #0B3D2E; transition: all 0.3s;">Kegiatan Santri</button>
                <button class="btn btn-filter px-4 py-2 mx-1 fw-bold" data-filter="lingkungan" style="border-radius: 50px; font-size: 0.9rem; background-color: transparent; border-color: #0B3D2E; color: #0B3D2E; transition: all 0.3s;">Lingkungan Pondok</button>
                <button class="btn btn-filter px-4 py-2 mx-1 fw-bold" data-filter="fasilitas" style="border-radius: 50px; font-size: 0.9rem; background-color: transparent; border-color: #0B3D2E; color: #0B3D2E; transition: all 0.3s;">Fasilitas</button>
            </div>

            <!-- Grid Item Video Responsi -->
            <div class="row g-4" id="gallery-grid">
                
                <!-- Video 1 (Kategori: Lingkungan/Profil) -->
                <div class="col-lg-6 gallery-item" data-category="lingkungan" style="transition: all 0.4s ease;">
                    <div style="background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: 100%;">
                        <!-- Kontainer Video Proporsional 16:9 -->
                        <div style="position: relative; width: 100%; padding-top: 56.25%; background: #000;">
                            <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen style="position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: 100%; height: 100%; border: none;"></iframe>
                        </div>
                        <div class="p-3">
                            <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 0.75rem; color: #0B3D2E;">Profil Pondok</span>
                            <h5 class="fw-bold m-0" style="font-size: 1.1rem; color: #1B5E20; line-height: 1.4;">Profil Lengkap Pondok Pesantren Modern Khafidul Qur’an</h5>
                        </div>
                    </div>
                </div>

                <!-- Video 2 (Kategori: Kegiatan Santri) -->
                <div class="col-lg-6 gallery-item" data-category="santri" style="transition: all 0.4s ease;">
                    <div style="background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: 100%;">
                        <div style="position: relative; width: 100%; padding-top: 56.25%; background: #000;">
                            <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen style="position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: 100%; height: 100%; border: none;"></iframe>
                        </div>
                        <div class="p-3">
                            <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 0.75rem; color: #0B3D2E;">Kegiatan Santri</span>
                            <h5 class="fw-bold m-0" style="font-size: 1.1rem; color: #1B5E20; line-height: 1.4;">Keseruan Outbound Santri MTs & MA Tahun 2026</h5>
                        </div>
                    </div>
                </div>

                <!-- Video 3 (Kategori: Kegiatan Santri) -->
                <div class="col-lg-6 gallery-item" data-category="santri" style="transition: all 0.4s ease;">
                    <div style="background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: 100%;">
                        <div style="position: relative; width: 100%; padding-top: 56.25%; background: #000;">
                            <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen style="position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: 100%; height: 100%; border: none;"></iframe>
                        </div>
                        <div class="p-3">
                            <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 0.75rem; color: #0B3D2E;">Kajian Rutin</span>
                            <h5 class="fw-bold m-0" style="font-size: 1.1rem; color: #1B5E20; line-height: 1.4;">Kajian Malam Jumat: Membangun Akhlakul Karimah</h5>
                        </div>
                    </div>
                </div>

                <!-- Video 4 (Kategori: Fasilitas) -->
                <div class="col-lg-6 gallery-item" data-category="fasilitas" style="transition: all 0.4s ease;">
                    <div style="background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: 100%;">
                        <div style="position: relative; width: 100%; padding-top: 56.25%; background: #000;">
                            <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen style="position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: 100%; height: 100%; border: none;"></iframe>
                        </div>
                        <div class="p-3">
                            <span class="fw-bold text-uppercase d-block mb-1" style="font-size: 0.75rem; color: #0B3D2E;">Lingkungan Pondok</span>
                            <h5 class="fw-bold m-0" style="font-size: 1.1rem; color: #1B5E20; line-height: 1.4;">Tur Virtual Fasilitas Asrama dan Gedung Sekolah</h5>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- FOOTER (Warna Terkunci Gelap Permanen #1a1a1a) -->
    <!-- ========================================== -->
@include('web.layout.footer')

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Fungsi Filter Galeri Dinamis (Menangani Transisi Berubah Saat Diklik) -->
    <script>
        document.querySelectorAll('#filter-button-group .btn-filter').forEach(button => {
            button.addEventListener('click', function() {
                // 1. Reset warna semua tombol filter ke default semula (Transparan)
                document.querySelectorAll('#filter-button-group .btn-filter').forEach(btn => {
                    btn.classList.remove('active');
                    btn.style.backgroundColor = 'transparent';
                    btn.style.color = '#0B3D2E';
                });
                // Berikan style aktif warna biru pada tombol yang sedang diklik saat ini
                this.classList.add('active');
                this.style.backgroundColor = '#0B3D2E';
                this.style.color = '#fff';

                // 2. Logika Pemilihan & Penyaringan Tampilan Grid Video
                const filterValue = this.getAttribute('data-filter');
                const items = document.querySelectorAll('#gallery-grid .gallery-item');

                items.forEach(item => {
                    // Jika memilih 'all' (Semua) ATAU kategori item cocok dengan tombol filter
                    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                        item.style.display = 'block';
                        // Efek animasi transisi halus membesar dan memudar masuk (Fade-in)
                        setTimeout(() => { 
                            item.style.opacity = '1'; 
                            item.style.transform = 'scale(1)'; 
                        }, 10);
                    } else {
                        // Efek animasi mengecil dan memudar keluar (Fade-out)
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        // Sembunyikan elemen secara total setelah animasi berdurasi 300ms selesai
                        setTimeout(() => { 
                            item.style.display = 'none'; 
                        }, 300);
                    }
                });
            });
        });
    </script>
</body>

</html>