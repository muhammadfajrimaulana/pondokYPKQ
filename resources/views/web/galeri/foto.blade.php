<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Galeri Foto - Pondok Pesantren Modern Khafidul Quran</title>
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

<body style="background-color: #f8f9fa; font-family: 'Nunito', sans-serif;">
@include('web.layout.header')

    <div class="container-fluid" style="position: relative; background: linear-gradient(135deg, #0B3D2E 0%, #1B5E20 100%); min-height: 300px; display: flex; align-items: center; color: white; padding: 40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <h1 class="m-0 text-white" style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2;">Galeri <br><span class="text-warning">Dokumentasi Foto</span></h1>
            <div class="mt-4" style="display: inline-flex; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 8px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.9rem;">
                <a href="index.html" class="text-decoration-none text-white">Beranda</a> 
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size: 0.7rem; line-height: 24px;"></i> 
                <span class="text-warning fw-bold">Galeri Foto</span>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="shadow-sm" style="background: #fff; padding: 50px 35px; border-radius: 24px; margin-top: -40px; position: relative; z-index: 5;">
            
            <div class="text-center mb-5" id="filter-button-group">
                <button class="btn btn-filter px-4 py-2 mx-1 fw-bold active" data-filter="all" style="border-radius: 50px; font-size: 0.9rem; background-color: #0B3D2E; border-color: #0B3D2E; color: #fff; transition: all 0.3s;">Semua</button>
                <button class="btn btn-filter px-4 py-2 mx-1 fw-bold" data-filter="santri" style="border-radius: 50px; font-size: 0.9rem; background-color: transparent; border-color: #0B3D2E; color: #0B3D2E; transition: all 0.3s;">Kegiatan Santri</button>
                <button class="btn btn-filter px-4 py-2 mx-1 fw-bold" data-filter="lingkungan" style="border-radius: 50px; font-size: 0.9rem; background-color: transparent; border-color: #0B3D2E; color: #0B3D2E; transition: all 0.3s;">Lingkungan Pondok</button>
                <button class="btn btn-filter px-4 py-2 mx-1 fw-bold" data-filter="fasilitas" style="border-radius: 50px; font-size: 0.9rem; background-color: transparent; border-color: #0B3D2E; color: #0B3D2E; transition: all 0.3s;">Fasilitas</button>
            </div>

            <div class="row g-4" id="gallery-grid">
                
                <div class="col-lg-4 col-md-6 gallery-item" data-category="santri" style="transition: all 0.4s ease;">
                    <div style="position: relative; overflow: hidden; border-radius: 16px; aspect-ratio: 4/3; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <img src="https://images.unsplash.com/photo-1540553016722-983e48a2cd10?auto=format&fit=crop&q=80" alt="Kegiatan" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0, 75, 135, 0.9), rgba(0, 75, 135, 0.4)); display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; opacity: 0; transition: 0.4s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                            <i class="fas fa-search-plus fa-2x mb-2 text-warning"></i>
                            <h6 class="fw-bold m-0">Halaqah Al-Qur'an</h6>
                            <p class="small m-0 px-3 text-center text-white-50">Kegiatan rutin harian santri tahfidz</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 gallery-item" data-category="lingkungan" style="transition: all 0.4s ease;">
                    <div style="position: relative; overflow: hidden; border-radius: 16px; aspect-ratio: 4/3; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <img src="https://images.unsplash.com/photo-1577891775317-ce74187ccbd6?auto=format&fit=crop&q=80" alt="Pondok" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0, 75, 135, 0.9), rgba(0, 75, 135, 0.4)); display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; opacity: 0; transition: 0.4s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                            <i class="fas fa-search-plus fa-2x mb-2 text-warning"></i>
                            <h6 class="fw-bold m-0">Gedung Utama</h6>
                            <p class="small m-0 px-3 text-center text-white-50">Tampilan depan kompleks pesantren</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 gallery-item" data-category="fasilitas" style="transition: all 0.4s ease;">
                    <div style="position: relative; overflow: hidden; border-radius: 16px; aspect-ratio: 4/3; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&q=80" alt="Belajar" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0, 75, 135, 0.9), rgba(0, 75, 135, 0.4)); display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; opacity: 0; transition: 0.4s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                            <i class="fas fa-search-plus fa-2x mb-2 text-warning"></i>
                            <h6 class="fw-bold m-0">Suasana Kelas</h6>
                            <p class="small m-0 px-3 text-center text-white-50">Ruang belajar santri yang representatif</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 gallery-item" data-category="santri" style="transition: all 0.4s ease;">
                    <div style="position: relative; overflow: hidden; border-radius: 16px; aspect-ratio: 4/3; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80" alt="Ekstrakurikuler" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0, 75, 135, 0.9), rgba(0, 75, 135, 0.4)); display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; opacity: 0; transition: 0.4s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                            <i class="fas fa-search-plus fa-2x mb-2 text-warning"></i>
                            <h6 class="fw-bold m-0">Ekstrakurikuler Komputer</h6>
                            <p class="small m-0 px-3 text-center text-white-50">Pelatihan IT & digitalisasi santri modern</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 gallery-item" data-category="fasilitas" style="transition: all 0.4s ease;">
                    <div style="position: relative; overflow: hidden; border-radius: 16px; aspect-ratio: 4/3; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80" alt="Perpustakaan" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0, 75, 135, 0.9), rgba(0, 75, 135, 0.4)); display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; opacity: 0; transition: 0.4s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                            <i class="fas fa-search-plus fa-2x mb-2 text-warning"></i>
                            <h6 class="fw-bold m-0">Maktabah / Perpustakaan</h6>
                            <p class="small m-0 px-3 text-center text-white-50">Koleksi kitab kuning dan buku literasi umum</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@include('web.layout.footer')

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.querySelectorAll('#filter-button-group .btn-filter').forEach(button => {
            button.addEventListener('click', function() {
                // 1. Reset warna tombol yang tidak aktif menjadi transparan kembali
                document.querySelectorAll('#filter-button-group .btn-filter').forEach(btn => {
                    btn.classList.remove('active');
                    btn.style.backgroundColor = 'transparent';
                    btn.style.color = '#0B3D2E';
                });
                // Berikan tanda warna biru solid pada tombol filter yang aktif diklik saat ini
                this.classList.add('active');
                this.style.backgroundColor = '#0B3D2E';
                this.style.color = '#fff';

                // 2. Skrip Penyaringan Grid Dokumentasi Foto
                const filterValue = this.getAttribute('data-filter');
                const items = document.querySelectorAll('#gallery-grid .gallery-item');

                items.forEach(item => {
                    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                        item.style.display = 'block';
                        // Animasi efek membesar & memudar lembut ke dalam grid (Fade-in)
                        setTimeout(() => { 
                            item.style.opacity = '1'; 
                            item.style.transform = 'scale(1)'; 
                        }, 10);
                    } else {
                        // Animasi efek mengecil & memudar keluar grid (Fade-out)
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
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