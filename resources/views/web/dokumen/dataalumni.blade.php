<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Data Alumni - Pondok Pesantren Modern Khafidul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Pondok Pesantren Modern Khafidul Quran Pemalang" name="description">

    <!-- Favicon -->
    <link href="{{ asset('img/logo.png') }}" rel="icon">

    <!-- Fonts & Icon CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap CSS Framework -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Gabungan CSS Custom & Elemen Integrasi -->
    <style>
        /* Base Reset & Typography */
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fa;
        }

        /* Navigasi Dropdown Custom */
        .dropdown-menu {
            margin: 0;
            border: 0;
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15);
        }

        /* Card Alumni Styling (Disamakan dengan model Card Santri) */
        .card-alumni {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
            height: 100%;
            position: relative;
            border: 1px solid #edf2f7;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-alumni:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        /* Link utility pada Footer */
        .footer-link {
            color: #ced4da !important;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: #4CAF50 !important;
            /* Warna accent kuning saat hover */
        }
    </style>
</head>

<body style="background-color: #f8f9fa;">

    <!-- TOPBAR (Bagian Atas Header) -->
@include('web.layout.header')

    <!-- BANNER HALAMAN (Hero Section) -->
    <div class="container-fluid"
        style="position: relative; background: linear-gradient(135deg, #0B3D2E 0%, #1B5E20 100%); min-height: 300px; display: flex; align-items: center; color: white; padding: 40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <h1 class="m-0 text-white" style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2;">
                Data <br><span class="text-warning">& Profil Alumni</span></h1>
            <div class="mt-4"
                style="display: inline-flex; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 8px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.9rem;">
                <a href="index.html" class="text-decoration-none text-white">Beranda</a>
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size: 0.7rem; line-height: 24px;"></i>
                <span class="text-warning fw-bold">Data Alumni</span>
            </div>
        </div>
    </div>

    <!-- MAIN DATA CONTAINER -->
    <div class="container mb-5">
        <div class="shadow-sm"
            style="background: #fff; padding: 50px 35px; border-radius: 24px; margin-top: -40px; position: relative; z-index: 5;">

            <!-- FORM PENCARIAN & FILTER ANGKATAN -->
            <form action="{{ route('alumni') }}" method="GET">
                <div class="row g-3 mb-5 justify-content-center p-4 bg-light border-0" style="border-radius: 16px;">
                    <!-- Filter Angkatan -->
                    <div class="col-md-3">
                        <select name="angkatan" class="form-select shadow-none" onchange="this.form.submit()">
                            <option value="">Pilih Angkatan</option>
                            @foreach ($daftar_angkatan as $thn)
                                <option value="{{ $thn }}"
                                    {{ request('angkatan') == $thn ? 'selected' : '' }}>
                                    Angkatan {{ $thn }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pencarian -->
                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control shadow-none"
                                    placeholder="Cari nama Alumni..." value="{{ request('search') }}">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                            <!-- Tombol Reset -->
                            <a href="{{ route('alumni') }}" class="btn btn-secondary px-4">Reset</a>
                        </div>
                    </div>
                </div>
            </form>

            <div class="text-center text-lg-start mb-4">
                <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Daftar Alumni
                    Ponpes</span>
                <p class="text-muted small m-0 mt-1">Berikut adalah data resmi alumni Pondok Pesantren Modern Khafidul
                    Quran Pemalang.</p>
            </div>

            <!-- GRID DATA CARD ALUMNI -->
            <div class="row g-4 justify-content-center">
                @forelse ($alumni as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="card-alumni">
                            <div
                                style="height: 120px; background: linear-gradient(to right, #0B3D2E 0%, #1B5E20 100%); position: relative;">
                                <div
                                    style="position: absolute; bottom: -50px; left: 50%; transform: translateX(-50%); z-index: 2;">
                                    @php
                                        $fotoPath = 'storage/profiles/' . $item->foto;
                                        $fotoTersedia = !empty($item->foto) && file_exists(public_path($fotoPath));
                                    @endphp

                                    <img src="{{ $fotoTersedia ? asset($fotoPath) : asset('storage/profiles/default.jpg') }}"
                                        alt="Foto {{ $item->nama_santri }}"
                                        style="width: 110px; height: 110px; border-radius: 50%; border: 5px solid #fff; object-fit: cover; background: #f8f9fa; box-shadow: 0 5px 15px rgba(0,0,0,0.15);">

                                </div>
                            </div>
                            <div style="padding: 70px 20px 35px 20px;">
                                <h5
                                    style="font-weight: 800; font-size: 1.1rem; color: #1B5E20; margin-bottom: 5px; text-transform: uppercase;">
                                    {{ $item->nama }}
                                </h5>
                                <p style="font-size: 0.9rem; color: #666; margin-bottom: 25px;">Angkatan
                                    {{ $item->angkatan }}</p>

                                <!-- Panggil fungsi JS dengan data JSON -->
                                <button type="button" onclick="showDetailAlumni({{ json_encode($item) }})"
                                    class="btn btn-sm btn-outline-primary px-4 rounded-pill fw-bold"
                                    style="font-size: 0.8rem;">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-warning d-inline-block px-5 py-3 shadow-sm" role="alert">
                            @if (request()->hasAny(['search', 'angkatan']))
                                <!-- Jika user sedang mencari tapi tidak ketemu -->
                                <i class="bi bi-search me-2"></i>
                                <strong>Oops!</strong> Data alumni untuk kriteria tersebut tidak tersedia.
                            @else
                                <!-- Jika database memang benar-benar kosong -->
                                <i class="bi bi-database-exclamation me-2"></i>
                                <strong>Belum ada data!</strong> Saat ini belum ada data alumni yang tersimpan.
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- MODAL POPUP ALUMNI -->
    <div class="modal fade" id="modalAlumniDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
                <div class="modal-header text-white"
                    style="background: linear-gradient(135deg, #0B3D2E, #1B5E20); border: none;">
                    <h5 class="modal-title fw-bold text-white text-uppercase" style="font-size: 0.9rem;">
                        <i class="fas fa-user-circle me-2"></i>Detail Profil Alumni
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="text-center mb-4">
                        <!-- ID untuk foto -->
                        <img id="mFoto" src="" alt="Profil"
                            style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #0B3D2E;">
                        <!-- ID untuk nama -->
                        <h4 id="mNama" class="fw-bold mt-2 mb-0" style="color: #0B3D2E; font-size: 1.25rem;">
                        </h4>
                        <!-- ID untuk status (Badge) -->
                        <span id="mStatus" class="badge bg-success px-3 py-2 rounded-pill mt-1"
                            style="font-size: 0.75rem;"></span>
                    </div>
                    <table class="table table-striped table-bordered m-0" style="font-size: 0.9rem;">
                        <tbody>
                            <tr>
                                <th style="width: 38%; color: #1B5E20;">Tahun Lulus</th>
                                <td id="mTahun"></td>
                            </tr>
                            <tr>
                                <th style="color: #1B5E20;">Kampus / Instansi</th>
                                <td id="mKampus"></td>
                            </tr>
                            <tr>
                                <th style="color: #1B5E20;">Lembaga Asal</th>
                                <td id="mLembaga"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer bg-light" style="border: none;">
                    <button type="button" class="btn btn-secondary px-4 rounded-pill fw-bold"
                        data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER SECTION -->
@include('web.layout.footer')

    <!-- Bootstrap & jQuery JS CDNs -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>

    <script>
        function showDetailAlumni(data) {
            // 1. Ambil modalnya
            var modal = new bootstrap.Modal(document.getElementById('modalAlumniDetail'));

            // 2. Isi konten modal dengan data dari database
            let baseUrl = "{{ asset('storage/profiles/') }}/";
            let fotoUrl = data.foto ? baseUrl + data.foto : "{{ asset('storage/profiles/default.jpg') }}";
            document.getElementById('mFoto').src = fotoUrl;
            document.getElementById('mNama').innerText = data.nama;
            document.getElementById('mStatus').innerText = data.status; // Pastikan kolom di DB ada 'status'
            document.getElementById('mTahun').innerText = data.tahun_lulus;
            document.getElementById('mKampus').innerText = data.kampus;
            document.getElementById('mLembaga').innerText = data.lembaga_asal;

            // 3. Tampilkan modal
            modal.show();
        }
    </script>
</body>

</html>
