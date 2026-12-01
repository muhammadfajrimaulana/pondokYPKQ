<style>
    .pp-footer{background:linear-gradient(180deg,#072419 0%,#041A12 100%);color:rgba(255,255,255,.82);position:relative;overflow:hidden}
    .pp-footer::before{content:"";position:absolute;inset:0;background:radial-gradient(circle at top right,rgba(251,192,45,.12),transparent 28%),radial-gradient(circle at left center,rgba(46,125,50,.18),transparent 30%);pointer-events:none}
    .pp-footer .footer-brand img{width:58px;height:58px;object-fit:contain;filter:drop-shadow(0 8px 20px rgba(0,0,0,.25))}
    .pp-footer .footer-title{color:#fff;font-weight:700;font-size:1rem;margin-bottom:1.1rem;position:relative;padding-bottom:.65rem}
    .pp-footer .footer-title::after{content:"";position:absolute;left:0;bottom:0;width:38px;height:3px;border-radius:3px;background:linear-gradient(90deg,#FBC02D,#2E7D32)}
    .pp-footer a{color:rgba(255,255,255,.78);text-decoration:none;transition:.2s}
    .pp-footer a:hover{color:#FBC02D;transform:translateX(2px)}
    .pp-footer .footer-link{display:flex;align-items:center;gap:.55rem;padding:.28rem 0;font-size:.92rem}
    .pp-footer .footer-link i{color:#81C784;font-size:.72rem}
    .pp-footer .contact-item{display:flex;gap:.85rem;margin-bottom:1rem;font-size:.92rem;line-height:1.7}
    .pp-footer .contact-icon{width:38px;height:38px;min-width:38px;border-radius:10px;background:rgba(255,255,255,.08);display:inline-flex;align-items:center;justify-content:center;color:#FBC02D}
    .pp-footer .social a{width:40px;height:40px;border-radius:12px;background:rgba(255,255,255,.08);display:inline-flex;align-items:center;justify-content:center;color:#fff;border:1px solid rgba(255,255,255,.08)}
    .pp-footer .social a:hover{background:#FBC02D;color:#06281A;transform:translateY(-2px);border-color:#FBC02D}
    .pp-footer .footer-bottom{border-top:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.62);font-size:.88rem}
    .pp-footer .newsletter{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:1rem}
    .pp-footer .newsletter .form-control{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);color:#fff;border-radius:10px}
    .pp-footer .newsletter .form-control::placeholder{color:rgba(255,255,255,.5)}
    .pp-footer .newsletter .form-control:focus{box-shadow:none;border-color:#81C784;background:rgba(255,255,255,.1);color:#fff}
    .pp-back-top{position:fixed;right:24px;bottom:24px;width:46px;height:46px;border-radius:14px;background:linear-gradient(135deg,#FBC02D,#F9A825);color:#06281A;display:none;align-items:center;justify-content:center;z-index:1030;box-shadow:0 12px 28px rgba(251,192,45,.35);text-decoration:none}
    .pp-back-top:hover{color:#06281A;transform:translateY(-2px)}
</style>
<footer class="pp-footer pt-5 mt-auto">
    <div class="container position-relative py-4">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand d-flex align-items-center gap-3 mb-3">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Ponpes Khafidul Quran">
                    <div class="lh-sm">
                        <div class="text-white fw-bold text-uppercase" style="font-size:.95rem;letter-spacing:.4px;">Pondok Pesantren Modern</div>
                        <div class="fw-bold" style="color:#FBC02D;font-size:1.15rem;">Khafidul Quran</div>
                    </div>
                </div>
                <p class="mb-4" style="line-height:1.85;font-size:.93rem;">Lembaga pendidikan Islam yang berkomitmen mencetak generasi Qur'ani, berakhlak mulia, cerdas, mandiri, dan siap berkontribusi bagi umat dan bangsa.</p>
                <div class="social d-flex gap-2">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Menu</h5>
                <a href="{{ route('beranda') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Beranda</a>
                <a href="{{ route('sejarah') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Sejarah</a>
                <a href="{{ route('visi') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Visi & Misi</a>
                <a href="{{ route('pengurus') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Kepengurusan</a>
                <a href="{{ route('fasilitas') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Fasilitas</a>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Informasi</h5>
                <a href="{{ route('kabar-pondok') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Kabar Pondok</a>
                <a href="{{ route('artikel') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Artikel</a>
                <a href="{{ route('santri') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Data Santri</a>
                <a href="{{ route('alumni') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Data Alumni</a>
                <a href="{{ route('daftar-online') }}" class="footer-link"><i class="fa fa-chevron-right"></i>Daftar Online</a>
            </div>
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-title">Hubungi Kami</h5>
                <div class="contact-item">
                    <span class="contact-icon"><i class="fa fa-map-marker-alt"></i></span>
                    <span>Jl. Gunung Muria No. 07, Desa Jatirejo, Kec. Ampelgading, Kab. Pemalang, Jawa Tengah</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon"><i class="fa fa-phone-alt"></i></span>
                    <span>+62 878-3052-0112</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon"><i class="fa fa-envelope"></i></span>
                    <span>ponpeskhafidulquran@gmail.com</span>
                </div>
                <div class="newsletter mt-3">
                    <div class="small fw-semibold text-white mb-2"><i class="fa fa-paper-plane me-2 text-warning"></i>Butuh informasi pendaftaran?</div>
                    <a href="{{ route('daftar-online') }}" class="btn btn-warning w-100 fw-bold text-dark" style="border-radius:10px;">Daftar Online Sekarang</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container position-relative footer-bottom py-3">
        <div class="row align-items-center g-2 text-center text-md-start">
            <div class="col-md-6">&copy; {{ date('Y') }} <span class="text-white fw-semibold">Ponpes Modern Khafidul Quran</span>. All Rights Reserved.</div>
            <div class="col-md-6 text-md-end">Pemalang, Jawa Tengah</div>
        </div>
    </div>
</footer>
<a href="#" class="pp-back-top" aria-label="Kembali ke atas"><i class="fa fa-arrow-up"></i></a>
<script>
    (function(){var b=document.querySelector('.pp-back-top');if(!b)return;window.addEventListener('scroll',function(){b.style.display=window.scrollY>300?'inline-flex':'none';});b.addEventListener('click',function(e){e.preventDefault();window.scrollTo({top:0,behavior:'smooth'});});})();
</script>
