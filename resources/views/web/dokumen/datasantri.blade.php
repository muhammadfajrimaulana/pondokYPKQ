<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Data Santri - Pondok Pesantren Modern Khafidul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Pondok Pesantren Modern Khafidul Quran Pemalang" name="description">

    <link href="img/logo.png" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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

        /* Card Santri Styling (Disamakan dengan model Card Alumni) */
        .card-santri {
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

        .card-santri:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        /* Link utility pada Bagian Footer */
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
@include('web.layout.header')

    <div class="container-fluid"
        style="position: relative; background: linear-gradient(135deg, #0B3D2E 0%, #1B5E20 100%); min-height: 300px; display: flex; align-items: center; color: white; padding: 40px 0 90px 0;">
        <div class="container px-5 text-center text-lg-start">
            <h1 class="m-0 text-white" style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2;">
                Database <br><span class="text-warning">Data Santri Aktif</span></h1>
            <div class="mt-4"
                style="display: inline-flex; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 8px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.9rem;">
                <a href="index.html" class="text-decoration-none text-white">Beranda</a>
                <i class="fas fa-chevron-right mx-3 text-white-50" style="font-size: 0.7rem; line-height: 24px;"></i>
                <span class="text-warning fw-bold">Data Santri</span>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="shadow-sm"
            style="background: #fff; padding: 50px 35px; border-radius: 24px; margin-top: -40px; position: relative; z-index: 5;">

            <form action="{{ route('santri') }}" method="GET"
                class="row g-3 mb-5 justify-content-center p-4 bg-light border-0" style="border-radius: 16px;">
                <div class="col-md-3">
                    <select name="kelas" class="form-select shadow-none" onchange="this.form.submit()">
                        <option value="">Pilih Jenjang/Kelas</option>
                        @foreach (['VII / 1 MTs', 'VIII / 2 MTs', 'IX / 3 MTs', 'X / 1 MA', 'XI / 2 MA', 'XII / 3 MA'] as $k)
                            <option value="{{ $k }}" {{ request('kelas') == $k ? 'selected' : '' }}>
                                {{ $k }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control shadow-none"
                                placeholder="Cari nama atau NISN Santri..." value="{{ request('search') }}">

                            <button type="submit" class="btn btn-primary px-3 gap-4">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>

                        <a href="{{ route('santri') }}" class="btn btn-secondary px-3">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <div class="text-center text-lg-start mb-4">
                <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Daftar Seluruh
                    Santri Aktif</span>
                <p class="text-muted small m-0 mt-1">Berikut adalah data resmi santri Pondok Pesantren Modern Khafidul
                    Quran Pemalang.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="row g-4 justify-content-center">
                    @forelse ($santri as $item)
                        <div class="col-lg-4 col-md-6">
                            <div class="card-santri">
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
                                            style="width: 110px; height: 110px; border-radius: 50%; border: 5px solid #fff; object-fit: cover; background: #f8f9fa;">
                                    </div>
                                </div>
                                <div style="padding: 70px 20px 35px 20px;">
                                    <h5
                                        style="font-weight: 800; font-size: 1.1rem; color: #1B5E20; margin-bottom: 5px; text-transform: uppercase;">
                                        {{ $item->nama_santri }}</h5>
                                    <p style="font-size: 0.9rem; color: #666; margin-bottom: 25px;">
                                        {{ $item->kelas }}</p>
                                    <!-- Tombol memicu JavaScript untuk mengisi modal -->
                                    <button type="button" onclick="showDetail({{ json_encode($item) }})"
                                        class="btn btn-sm btn-outline-primary px-4 rounded-pill fw-bold">Lihat
                                        Detail</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <div class="alert alert-warning d-inline-block px-5 py-3 shadow-sm" role="alert">
                                @if (request()->hasAny(['search', 'angkatan']))
                                    <!-- Jika user sedang mencari tapi tidak ketemu -->
                                    <i class="bi bi-search me-2"></i>
                                    <strong>Oops!</strong> Data santri untuk kriteria tersebut tidak tersedia.
                                @else
                                    <!-- Jika database memang benar-benar kosong -->
                                    <i class="bi bi-database-exclamation me-2"></i>
                                    <strong>Belum ada data!</strong> Saat ini belum ada data santri yang tersimpan.
                                @endif
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetail" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- Modal Body dengan ID agar bisa diisi JS -->
                <div class="modal-body p-4 text-start">
                    <div class="text-center mb-4">
                        <img id="mFoto" src="" class="rounded-circle"
                            style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #0B3D2E;">
                        <h4 id="mNama" class="fw-bold mt-2" style="color: #0B3D2E;"></h4>
                    </div>
                    <table class="table table-striped table-bordered" style="font-size: 0.9rem;">
                        <tr>
                            <th>NISN</th>
                            <td id="mNisn"></td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td id="mJk"></td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td id="mKelas"></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@include('web.layout.footer')

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>

    <script>
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('.back-to-top').fadeIn('slow');
            } else {
                $('.back-to-top').fadeOut('slow');
            }
        });
        $('.back-to-top').click(function() {
            $('html, body').animate({
                scrollTop: 0
            }, 1500, 'easeInOutExpo');
            return false;
        });

        function showDetail(data) {
            let baseUrl = "{{ asset('storage/profiles/') }}/";
            let fotoUrl = data.foto ? baseUrl + data.foto : "{{ asset('storage/profiles/default.jpg') }}";
            // Isi data ke dalam modal
            document.getElementById('mFoto').src = fotoUrl;
            document.getElementById('mNama').innerText = data.nama_santri;
            document.getElementById('mNisn').innerText = data.nisn;
            document.getElementById('mJk').innerText = data.jenis_kelamin;
            document.getElementById('mKelas').innerText = data.kelas;

            // Tampilkan modal
            var myModal = new bootstrap.Modal(document.getElementById('modalDetail'));
            myModal.show();
        }
    </script>
</body>

</html>
