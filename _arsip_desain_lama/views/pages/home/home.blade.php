
@extends('base.app')

@section('title', 'Beranda | RSUD Eka Candrarini')

@section('content')
<div class="home-page">

    {{-- TOPBAR --}}
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-info">
                <span>
                    <i class="bi bi-geo-alt-fill"></i>
                    RSUD Eka Candrarini
                </span>
                <span>
                    <i class="bi bi-clock-fill"></i>
                    Informasi Pelayanan Rumah Sakit
                </span>
            </div>

            <div class="topbar-social">
                <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            </div>
        </div>
    </div>

    {{-- NAVBAR --}}
    <header class="main-navbar">
        <div class="container navbar-inner">

            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('png/logo_rsec.png') }}"
                     alt="Logo RSUD Eka Candrarini">

                <div class="brand-text">
                    <strong>RSUD Eka Candrarini</strong>
                    <span>RUMAH SAKIT UMUM DAERAH</span>
                </div>
            </a>

            <button class="navbar-toggler"
                    id="navbarToggler"
                    type="button"
                    aria-label="Buka navigasi"
                    aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <nav class="nav-menu" id="navMenu">
                <a href="{{ url('/') }}" class="active">Beranda</a>
                <a href="#profil">Profil</a>
                <a href="#pelayanan">Pelayanan</a>
                <a href="#dokter">Dokter</a>
                <a href="#informasi">Informasi</a>
                <a href="#kontak">Kontak</a>
            </nav>

            <a href="#pelayanan" class="navbar-cta">
                <i class="bi bi-heart-pulse"></i>
                Informasi Layanan
            </a>

        </div>
    </header>

    {{-- HERO --}}
    <section class="hero-section">
        <div class="hero-image">
            <img src="{{ asset('images/gedung-rsud.jpg') }}"
                 alt="Gedung RSUD Eka Candrarini">
        </div>

        <div class="hero-overlay"></div>

        <div class="container hero-container">
            <div class="hero-content">

                <span class="hero-label">
                    <i class="bi bi-heart-pulse-fill"></i>
                    Pelayanan Kesehatan untuk Masyarakat
                </span>

                <h1>
                    Kesehatan Anda,
                    <span>Prioritas Kami.</span>
                </h1>

                <p>
                    Memberikan pelayanan kesehatan yang profesional,
                    berkualitas, dan berorientasi pada keselamatan serta
                    kenyamanan pasien.
                </p>

                <div class="hero-actions">
                    <a href="#pelayanan" class="button-primary">
                        Jelajahi Pelayanan
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="#profil" class="button-outline">
                        Tentang Rumah Sakit
                    </a>
                </div>

            </div>
        </div>

        <div class="hero-decoration"></div>
    </section>

    {{-- QUICK ACCESS --}}
    <section class="quick-section">
        <div class="container">
            <div class="quick-grid">

                <a href="#dokter" class="quick-card">
                    <div class="quick-icon pink">
                        <i class="bi bi-calendar2-check"></i>
                    </div>
                    <div class="quick-text">
                        <h3>Jadwal Dokter</h3>
                        <p>Informasi jadwal praktik dokter</p>
                    </div>
                    <i class="bi bi-arrow-up-right quick-arrow"></i>
                </a>

                <a href="#pelayanan" class="quick-card">
                    <div class="quick-icon blue">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <div class="quick-text">
                        <h3>Poliklinik</h3>
                        <p>Informasi layanan poliklinik</p>
                    </div>
                    <i class="bi bi-arrow-up-right quick-arrow"></i>
                </a>

                <a href="#informasi" class="quick-card">
                    <div class="quick-icon yellow">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="quick-text">
                        <h3>Rawat Inap</h3>
                        <p>Informasi fasilitas rawat inap</p>
                    </div>
                    <i class="bi bi-arrow-up-right quick-arrow"></i>
                </a>

                <a href="#kontak" class="quick-card">
                    <div class="quick-icon rose">
                        <i class="bi bi-chat-square-heart"></i>
                    </div>
                    <div class="quick-text">
                        <h3>Pengaduan</h3>
                        <p>Sampaikan saran dan masukan</p>
                    </div>
                    <i class="bi bi-arrow-up-right quick-arrow"></i>
                </a>

            </div>
        </div>
    </section>

    {{-- PROFIL --}}
    <section class="about-section section-padding" id="profil">
        <div class="container about-grid">

            <div class="about-image">
                <img src="{{ asset('images/dokter-pasien.jpg') }}"
                     alt="Pelayanan kesehatan rumah sakit">

                <div class="image-caption">
                    <i class="bi bi-heart-pulse-fill"></i>
                    <span>Pelayanan dengan sepenuh hati</span>
                </div>
            </div>

            <div class="about-content">
                <span class="section-label">TENTANG KAMI</span>

                <h2>
                    Memberikan Pelayanan
                    <span>Kesehatan Terbaik</span>
                </h2>

                <p>
                    RSUD Eka Candrarini berkomitmen untuk menghadirkan
                    pelayanan kesehatan yang profesional, berkualitas,
                    dan mengutamakan kebutuhan masyarakat.
                </p>

                <p>
                    Melalui fasilitas dan tenaga kesehatan yang kompeten,
                    kami terus berupaya meningkatkan mutu pelayanan
                    serta kenyamanan pasien.
                </p>

                <a href="#kontak" class="text-link">
                    Kenali Rumah Sakit Kami
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        </div>
    </section>

    {{-- PELAYANAN --}}
    <section class="service-section section-padding" id="pelayanan">
        <div class="container">

            <div class="section-heading">
                <span class="section-label">LAYANAN KAMI</span>
                <h2>Pelayanan Kesehatan</h2>
                <p>
                    Berbagai layanan kesehatan untuk mendukung kebutuhan
                    masyarakat dengan pelayanan yang profesional.
                </p>
            </div>

            <div class="service-grid">

                <article class="service-card">
                    <div class="service-icon pink">
                        <i class="bi bi-person-heart"></i>
                    </div>
                    <h3>Rawat Jalan</h3>
                    <p>
                        Pelayanan pemeriksaan dan konsultasi kesehatan
                        melalui layanan poliklinik.
                    </p>
                    <a href="#kontak">
                        Selengkapnya <i class="bi bi-arrow-right"></i>
                    </a>
                </article>

                <article class="service-card">
                    <div class="service-icon blue">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <h3>Rawat Inap</h3>
                    <p>
                        Pelayanan perawatan pasien dengan dukungan
                        fasilitas rumah sakit.
                    </p>
                    <a href="#kontak">
                        Selengkapnya <i class="bi bi-arrow-right"></i>
                    </a>
                </article>

                <article class="service-card">
                    <div class="service-icon yellow">
                        <i class="bi bi-activity"></i>
                    </div>
                    <h3>Gawat Darurat</h3>
                    <p>
                        Informasi pelayanan untuk kebutuhan medis
                        dalam kondisi darurat.
                    </p>
                    <a href="#kontak">
                        Selengkapnya <i class="bi bi-arrow-right"></i>
                    </a>
                </article>

            </div>
        </div>
    </section>

    {{-- DOKTER --}}
    <section class="doctor-section section-padding" id="dokter">
        <div class="container doctor-container">

            <div class="doctor-content">
                <span class="section-label">TENAGA KESEHATAN</span>

                <h2>
                    Didukung Tenaga Medis
                    <span>Profesional</span>
                </h2>

                <p>
                    Dapatkan informasi mengenai tenaga medis dan jadwal
                    pelayanan dokter melalui informasi resmi rumah sakit.
                </p>

                <a href="#kontak" class="button-primary">
                    Informasi Dokter
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="doctor-image">
                <img src="{{ asset('images/tim-medis.jpg') }}"
                     alt="Tim tenaga medis">
            </div>

        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="news-section section-padding" id="informasi">
        <div class="container">

            <div class="section-heading">
                <span class="section-label">INFORMASI TERBARU</span>
                <h2>Berita dan Informasi</h2>
                <p>
                    Ikuti informasi dan kegiatan terbaru dari
                    RSUD Eka Candrarini.
                </p>
            </div>

            <div class="news-placeholder">
                <div class="news-placeholder-icon">
                    <i class="bi bi-newspaper"></i>
                </div>
                <h3>Informasi Rumah Sakit</h3>
                <p>
                    Konten berita dan informasi terbaru dapat ditampilkan
                    pada bagian ini.
                </p>
            </div>

        </div>
    </section>

    {{-- KONTAK --}}
    <section class="contact-section section-padding" id="kontak">
        <div class="container contact-inner">

            <div>
                <span class="section-label">HUBUNGI KAMI</span>
                <h2>Kami Siap Membantu Anda</h2>
                <p>
                    Gunakan kanal informasi resmi rumah sakit untuk
                    memperoleh informasi pelayanan lebih lanjut.
                </p>
            </div>

            <a href="#profil" class="button-light">
                Informasi Rumah Sakit
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="main-footer">
        <div class="container footer-content">

            <div class="footer-brand">
                <img src="{{ asset('images/logo-rsud.png') }}"
                     alt="Logo RSUD Eka Candrarini">

                <div>
                    <h3>RSUD Eka Candrarini</h3>
                    <p>Rumah Sakit Umum Daerah</p>
                </div>
            </div>

            <p class="footer-copy">
                &copy; {{ date('Y') }} RSUD Eka Candrarini.
                Seluruh hak cipta dilindungi.
            </p>

        </div>
    </footer>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggler = document.getElementById('navbarToggler');
    const navMenu = document.getElementById('navMenu');

    if (!toggler || !navMenu) return;

    toggler.addEventListener('click', function () {
        const isOpen = navMenu.classList.toggle('show');

        toggler.setAttribute('aria-expanded', isOpen);
        toggler.innerHTML = isOpen
            ? '<i class="bi bi-x-lg"></i>'
            : '<i class="bi bi-list"></i>';
    });

    navMenu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            navMenu.classList.remove('show');
            toggler.setAttribute('aria-expanded', 'false');
            toggler.innerHTML = '<i class="bi bi-list"></i>';
        });
    });
});
</script>

@endsection
