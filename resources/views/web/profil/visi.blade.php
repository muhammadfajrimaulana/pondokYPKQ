<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <!-- PENGATURAN: Judul yang tampil di tab browser Anda -->
    <title>Visi dan Misi - Pondok Pesantren Modern Khafidul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Pondok Pesantren Modern Khafidul Quran Pemalang" name="description">

    <!-- PENGATURAN: Gambar Icon Kecil di Tab Browser -->
    <link href="img/logo.png" rel="icon">

    <!-- PENGATURAN: Hubungan ke Google Fonts (Jenis Huruf Rubik & Nunito) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- PENGATURAN: Library FontAwesome & Bootstrap Icons (Untuk icon medsos, alamat, dll) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- PENGATURAN: Pemanggilan file CSS framework Bootstrap & File CSS Utama Anda -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body style="background-color: #f8f9fa;">

    <!-- ========================================================================= -->
    <!-- ELEMENT: BARIS PALING ATAS (Topbar) - Berisi Kontak Singkat & Sosmed       -->
    <!-- ========================================================================= -->
@include('web.layout.header')

    <!-- ========================================================================= -->
    <!-- ELEMENT: BANNER JUDUL HALAMAN (Warna Gradasi Biru Tua)                    -->
    <!-- ========================================================================= -->
    <div class="container-fluid" style="position: relative; background: linear-gradient(135deg, #0B3D2E 0%, #1B5E20 100%); min-height: 300px; display: flex; align-items: center; color: white; padding: 40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <h1 class="m-0 text-white" style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2;">Visi & <br><span class="text-warning">Misi Kami</span></h1>
            <!-- Jalur Pemandu (Breadcrumb Navigation) -->
            <div class="mt-4" style="display: inline-flex; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 8px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.9rem;">
                <a href="index.html" class="text-decoration-none text-white">Beranda</a> 
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size: 0.7rem; line-height: 24px;"></i> 
                <span class="text-warning fw-bold">Visi & Misi</span>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- AREA UTAMA: TEMPAT SELURUH KONTEN DI DALAM KOTAK PUTIH                    -->
    <!-- ========================================================================= -->
    <div class="container mb-5">
        <!-- Kotak Putih Konten Utama -->
        <div class="shadow-sm" style="background: #fff; padding: 50px 35px; border-radius: 24px; margin-top: -40px; position: relative; z-index: 5;">
            <div class="row justify-content-center">
                <div class="col-lg-11 col-xl-10">
                    
                    <!-- ========================================== -->
                    <!-- KONTEN: BAGIAN VISI UTAMA                  -->
                    <!-- ========================================== -->
                    <div class="text-center mb-5">
                        <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Arah dan Tujuan Jangka Panjang</span>
                        <h2 class="fw-bold h2 mt-2 mb-4" style="color: #1B5E20;">Visi Kami</h2>
                        <!-- Kotak Highlight Berlatar Abu-Abu dan Bergaris Atas Kuning untuk Teks Visi -->
                        <div class="mt-4 p-4 bg-light rounded shadow-sm border-top border-4 border-warning" style="border-radius: 12px !important;">
                            <p class="mb-0" style="font-size: 1.15rem; text-align: justify; line-height: 1.7; font-style: italic; color: #444;">
                                "Mewujudkan <strong>Insan Rabbani</strong>, yaitu insan yang terdidik untuk mencapai peringkat insan kamil (manusia paripurna) dalam kehidupannya di dunia dan di akhirat melalui keselarasan akal, fitrah, kalbu, dan Al-Qur'an."
                            </p>
                        </div>
                    </div>
                    
                    <!-- Garis Batas Pembatas antara Visi dan Misi -->
                    <hr class="my-5" style="border-color: #edf2f7;">
                    
                    <!-- ========================================== -->
                    <!-- KONTEN: BAGIAN POIN-POIN MISI              -->
                    <!-- ========================================== -->
                    <div class="mb-4">
                        <div class="text-center mb-5">
                            <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Langkah-Langkah Strategis</span>
                            <h2 class="fw-bold h2 mt-2 mb-4" style="color: #1B5E20;">Misi Kami</h2>
                        </div>
                        
                        <!-- Kotak Misi Item 1 (Garis batas kiri hijau #21a544) -->
                        <div class="d-flex mb-4 p-4 bg-light rounded shadow-sm" style="border-left: 5px solid #21a544; border-radius: 0 15px 15px 0 !important;">
                            <!-- Bulatan Angka Hijau -->
                            <div class="d-flex align-items-center justify-content-center fw-bold text-white me-4 flex-shrink-0" style="min-width: 40px; height: 40px; background: #21a544; border-radius: 50%;">1</div>
                            <p class="mb-0" style="font-size: 1.05rem; text-align: justify; line-height: 1.6; color: #444;">Membina Insan Rabbani melalui keselarasan akal, fitrah, dan kalbu dengan cahaya Al-Qur'an, serta menjadikan hafalan Kalamullah sebagai kekuatan intelektual and spiritual santri.</p>
                        </div>
                        
                        <!-- Kotak Misi Item 2 -->
                        <div class="d-flex mb-4 p-4 bg-light rounded shadow-sm" style="border-left: 5px solid #21a544; border-radius: 0 15px 15px 0 !important;">
                            <!-- Bulatan Angka Hijau -->
                            <div class="d-flex align-items-center justify-content-center fw-bold text-white me-4 flex-shrink-0" style="min-width: 40px; height: 40px; background: #21a544; border-radius: 50%;">2</div>
                            <p class="mb-0" style="font-size: 1.05rem; text-align: justify; line-height: 1.6; color: #444;">Menjadikan lembaga sebagai pusat pendidikan dan kajian ilmu-ilmu Al-Qur'an serta membangun pondasi pemikiran Islam yang logis and rasional di tengah perkembangan zaman.</p>
                        </div>
                        
                        <!-- Kotak Misi Item 3 -->
                        <div class="d-flex mb-4 p-4 bg-light rounded shadow-sm" style="border-left: 5px solid #21a544; border-radius: 0 15px 15px 0 !important;">
                            <!-- Bulatan Angka Hijau -->
                            <div class="d-flex align-items-center justify-content-center fw-bold text-white me-4 flex-shrink-0" style="min-width: 40px; height: 40px; background: #21a544; border-radius: 50%;">3</div>
                            <p class="mb-0" style="font-size: 1.05rem; text-align: justify; line-height: 1.6; color: #444;">Melaksanakan pendidikan yang menanamkan cinta pada kebenaran dan kebijaksanaan agar santri mampu memberikan kontribusi nyata serta memecahkan persoalan sosial berdasarkan prinsip akhlakul karimah.</p>
                        </div>
                        
                        <!-- Kotak Misi Item 4 -->
                        <div class="d-flex mb-4 p-4 bg-light rounded shadow-sm" style="border-left: 5px solid #21a544; border-radius: 0 15px 15px 0 !important;">
                            <!-- Bulatan Angka Hijau -->
                            <div class="d-flex align-items-center justify-content-center fw-bold text-white me-4 flex-shrink-0" style="min-width: 40px; height: 40px; background: #21a544; border-radius: 50%;">4</div>
                            <p class="mb-0" style="font-size: 1.05rem; text-align: justify; line-height: 1.6; color: #444;">Mengembangkan potensi santri dalam penguasaan teknologi informasi dan bahasa asing sebagai bekal dakwah di era globalisasi tanpa meninggalkan khazanah kitab kuning.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- ELEMENT: AREA BAWAH HALAMAN (Footer Berlatar Gelap Gelap Terkunci #1a1a1a) -->
    <!-- ========================================================================= -->
@include('web.layout.footer')

    <!-- SCRIPT JAVASCRIPT: Mengatur fungsionalitas interaktif menu dropdown & animasi -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>

</html>