<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Online - Pondok Pesantren Modern Khafidul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="{{ asset('img/logo.png') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">
@include('web.layout.header')
    <div class="container-fluid" style="position:relative;background:linear-gradient(135deg,#041A12 0%,#2E7D32 100%);min-height:300px;display:flex;align-items:center;color:white;padding:40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <h1 class="m-0 text-white" style="font-size:clamp(2rem,5vw,3rem);font-weight:800;line-height:1.2;">Daftar <br><span class="text-warning">Online</span></h1>
            <div class="mt-4" style="display:inline-flex;background:rgba(255,255,255,.1);backdrop-filter:blur(10px);padding:8px 25px;border-radius:50px;border:1px solid rgba(255,255,255,.2);font-size:.9rem;"><a href="{{ route('beranda') }}" class="text-decoration-none text-white">Beranda</a><i class="fas fa-chevron-right mx-3 text-white-50" style="font-size:.7rem;line-height:24px;"></i><span class="text-warning fw-bold">Daftar Online</span></div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="shadow-sm" style="background:#fff;padding:50px 35px;border-radius:24px;margin-top:-40px;position:relative;z-index:5;">
            <div class="text-center mb-5">
                <span class="text-primary fw-bold text-uppercase small" style="letter-spacing:1px;">Pendaftaran Santri Baru</span>
                <h2 class="fw-bold h2 mt-2 mb-3" style="color:#06281A;">Formulir Daftar Online</h2>
                <p class="text-muted mx-auto" style="max-width:720px;line-height:1.8;">Silakan lengkapi formulir pendaftaran santri baru Pondok Pesantren Modern Khafidul Quran. Data yang Anda kirim akan diproses oleh admin.</p>
            </div>
                        <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="bg-light p-4 p-md-5" style="border-radius:20px;">
                        <div class="row g-3">
                            <div class="col-12"><h5 class="fw-bold mb-1" style="color:#06281A;">Data Calon Santri</h5><p class="text-muted small mb-2">Lengkapi data calon santri dengan benar.</p></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Nama Lengkap</label><input type="text" class="form-control" placeholder="Nama lengkap calon santri" style="border-radius:12px;padding:.75rem 1rem;"></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Tempat, Tanggal Lahir</label><input type="text" class="form-control" placeholder="Contoh: Pemalang, 10 Januari 2010" style="border-radius:12px;padding:.75rem 1rem;"></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Email Santri <span class="text-muted fw-normal">(tidak wajib)</span></label><input type="email" class="form-control" placeholder="Email santri (opsional)" style="border-radius:12px;padding:.75rem 1rem;"></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Pilihan Jenjang</label><select class="form-select" style="border-radius:12px;padding:.75rem 1rem;"><option selected>Pilih jenjang</option><option>MTS</option><option>MA</option></select></div>
                            <div class="col-12"><label class="form-label fw-semibold">Alamat Tinggal (Domisili)</label><textarea class="form-control" rows="3" placeholder="Alamat domisili calon santri" style="border-radius:12px;padding:.75rem 1rem;"></textarea></div>

                            <div class="col-12 mt-3"><hr class="my-2"><h5 class="fw-bold mt-3 mb-1" style="color:#06281A;">Data Orang Tua / Wali</h5><p class="text-muted small mb-2">Data wali akan digunakan untuk akses login pemantauan santri di pesantren.</p></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Nama Orang Tua / Wali</label><input type="text" class="form-control" placeholder="Nama orang tua / wali" style="border-radius:12px;padding:.75rem 1rem;"></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Nomor Handphone</label><input type="text" class="form-control" placeholder="08xxxxxxxxxx" style="border-radius:12px;padding:.75rem 1rem;"></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Email Wali Santri</label><input type="email" class="form-control" placeholder="Email untuk login wali" style="border-radius:12px;padding:.75rem 1rem;"></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">NISN</label><input type="text" class="form-control" placeholder="Nomor Induk Siswa Nasional" style="border-radius:12px;padding:.75rem 1rem;"></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Sekolah Asal</label><input type="text" class="form-control" placeholder="Nama sekolah asal" style="border-radius:12px;padding:.75rem 1rem;"></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Tahun Lulus</label><input type="text" class="form-control" placeholder="Contoh: 2026" style="border-radius:12px;padding:.75rem 1rem;"></div>
                            <div class="col-12"><label class="form-label fw-semibold">Alamat Sekolah Asal</label><textarea class="form-control" rows="3" placeholder="Alamat sekolah asal" style="border-radius:12px;padding:.75rem 1rem;"></textarea></div>

                            <div class="col-12 text-center mt-3"><button type="button" class="btn btn-primary px-5 py-3 fw-bold" style="border-radius:12px;">Kirim Pendaftaran</button></div>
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