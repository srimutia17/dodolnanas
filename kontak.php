<?php
require 'includes/db.php';
require 'includes/tracking.php';
trackVisitor($conn);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kontak Kami - Dodol Nanas Wonosari</title> 
    <meta name="description" content="Hubungi Dodol Nanas Wonosari untuk pemesanan, informasi produk, dan layanan.">
    <meta name="keywords" content="kontak dodol nanas, pemesanan dodol, UMKM wonosari, hubungi kami">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #fafaf9;
            color: #1c1917;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(25px) saturate(180%);
            padding: 22px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.05);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 16px 80px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #d97706;
            letter-spacing: 0.5px;
        }

        .nav-menu {
            display: flex;
            gap: 45px;
            align-items: center;
        }

        .nav-menu a {
            text-decoration: none;
            color: #57534e;
            font-weight: 500;
            font-size: 0.925rem;
            letter-spacing: 0.3px;
            padding: 8px 0;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-menu a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #d97706;
            transition: width 0.3s ease;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #d97706;
        }

        .nav-menu a:hover::before,
        .nav-menu a.active::before {
            width: 100%;
        }

/* ================= HERO SECTION ================= */
.contact-hero {
    margin-top: 75px;
    padding: 80px 80px;
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 50%, #fcd34d 100%);
    position: relative;
    overflow: hidden;
    text-align: center;
}

.contact-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(217, 119, 6, 0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.contact-hero::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 80px;
    background: linear-gradient(to bottom, transparent 0%, #fafaf9 100%);
    pointer-events: none;
}

.hero-content {
    max-width: 1400px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.hero-label {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 700;
    color: #92400e;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    margin-bottom: 20px;
    background: rgba(255, 255, 255, 0.6);
    padding: 8px 20px;
    border-radius: 25px;
}

.hero-content h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 3.5rem;
    font-weight: 700;
    color: #292524;
    margin-bottom: 16px;
    line-height: 1.2;
}

.hero-content p {
    font-size: 1.05rem;
    color: #57534e;
    max-width: 600px;
    line-height: 1.8;
    margin: 0 auto;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
    .contact-hero {
        padding: 60px 25px;
    }

    .contact-hero::after {
        height: 60px;
    }

    .hero-content h1 {
        font-size: 2.5rem;
    }

    .hero-label {
        font-size: 0.65rem;
        padding: 6px 16px;
    }

    .hero-content p {
        font-size: 0.95rem;
    }
}
        /* ================= MAIN SECTION ================= */
        .contact-main {
            padding: 120px 80px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .contact-layout {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 100px;
            align-items: start;
        }

        /* ================= CONTACT SIDEBAR ================= */
        .contact-sidebar {
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .sidebar-section {
            margin-bottom: 40px;
        }

        .sidebar-section h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #292524;
            margin-bottom: 28px;
            line-height: 1.3;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 20px;
            padding: 22px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e7e5e4;
            transition: all 0.3s ease;
        }

        .contact-item:last-child {
            margin-bottom: 0;
        }

        .contact-item:hover {
            border-color: #d97706;
            box-shadow: 0 8px 20px rgba(217, 119, 6, 0.1);
            transform: translateY(-2px);
        }

        .contact-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-icon svg {
            width: 20px;
            height: 20px;
            fill: #d97706;
        }

        .contact-details {
            flex: 1;
        }

        .contact-details h3 {
            font-size: 0.85rem;
            font-weight: 600;
            color: #78716c;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .contact-details p {
            font-size: 1rem;
            font-weight: 500;
            color: #292524;
        }

        .contact-details a {
            font-size: 1rem;
            font-weight: 500;
            color: #292524;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-details a:hover {
            color: #d97706;
        }

        /* ================= SOCIAL BUTTONS ================= */
        .social-section {
            padding: 28px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e7e5e4;
            margin-bottom: 40px;
        }

        .social-section h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: #292524;
            margin-bottom: 20px;
        }

        .social-buttons {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .social-btn.whatsapp {
            background: #25d366;
            color: white;
        }

        .social-btn.whatsapp:hover {
            background: #20ba5a;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.3);
        }

        .social-btn.instagram {
            background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af);
            color: white;
        }

        .social-btn.instagram:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(221, 42, 123, 0.3);
        }

        /* ================= MAP SECTION ================= */
        .map-section {
            animation: fadeIn 1.2s ease;
        }

        .map-header {
            margin-bottom: 32px;
        }

        .map-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #292524;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .map-header p {
            font-size: 1.05rem;
            color: #78716c;
            line-height: 1.8;
        }

        .map-container {
            background: #ffffff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            border: 1px solid #e7e5e4;
        }

        .map-container iframe {
            width: 100%;
            height: 550px;
            border-radius: 12px;
            border: none;
        }

        .map-footer {
            margin-top: 28px;
            padding: 28px;
            background: #fafaf9;
            border-radius: 12px;
            border: 1px solid #e7e5e4;
        }

        .map-footer h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #292524;
            margin-bottom: 12px;
        }

        .map-footer p {
            font-size: 1rem;
            color: #78716c;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .btn-map {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #d97706;
            color: white;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(217, 119, 6, 0.25);
        }

        .btn-map:hover {
            background: #b45309;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(217, 119, 6, 0.35);
        }

        /* ================= BUSINESS HOURS ================= */
        .hours-section {
            padding: 28px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e7e5e4;
        }

        .hours-section h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: #292524;
            margin-bottom: 20px;
        }

        .hours-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .hours-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #f5f5f4;
        }

        .hours-item:first-child {
            padding-top: 0;
        }

        .hours-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .hours-day {
            font-weight: 500;
            color: #57534e;
            font-size: 0.95rem;
        }

        .hours-time {
            font-weight: 600;
            color: #292524;
            font-size: 0.95rem;
        }

        /* ================= FOOTER ================= */
        .footer {
            background: #292524;
            color: #a8a29e;
            text-align: center;
            padding: 40px;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
        }

        /* ================= FLOATING SOCIAL ================= */
        .floating-social {
            position: fixed;
            right: 35px;
            bottom: 35px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 999;
        }

        .floating-social a {
            width: 56px;
            height: 56px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .floating-social a:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(217, 119, 6, 0.25);
            background: #d97706;
        }

        .floating-social a:hover img {
            filter: brightness(0) invert(1);
        }

        .floating-social img {
            width: 24px;
            height: 24px;
            transition: filter 0.3s ease;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1024px) {
            .navbar {
                padding: 20px 40px;
            }

            .contact-hero {
                padding: 80px 40px 60px;
            }

            .contact-main {
                padding: 80px 40px;
            }

            .contact-layout {
                grid-template-columns: 1fr;
                gap: 60px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 18px 25px;
            }

            .nav-menu {
                gap: 20px;
            }

            .nav-menu a {
                font-size: 0.85rem;
            }

            .contact-hero {
                padding: 80px 25px 50px;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .contact-main {
                padding: 60px 25px;
            }

            .map-container iframe {
                height: 350px;
            }

            .floating-social {
                right: 20px;
                bottom: 20px;
            }
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">Dodol Nanas</div>
    <nav class="nav-menu">
        <a href="index.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a href="tentang.php">Tentang Kami</a>
        <a href="kontak.php" class="active">Kontak</a>
    </nav>
</header>

<section class="contact-hero">
    <div class="hero-content">
        <span class="hero-label">Hubungi Kami</span>
        <h1>Mari Berkomunikasi</h1> 
        <p>Kami dengan senang hati siap membantu Anda. Hubungi kami melalui berbagai saluran komunikasi untuk informasi produk, pemesanan, atau pertanyaan lainnya.</p>
    </div>
</section>

<section class="contact-main">
    <div class="contact-layout">
        <!-- SIDEBAR -->
        <aside class="contact-sidebar">
            <div class="sidebar-section">
                <h2>Informasi Kontak</h2>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/>
                        </svg>
                    </div>
                    <div class="contact-details">
                        <h3>Alamat</h3>
                        <p>Wonosari, Indonesia</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21c1.21.49 2.53.76 3.88.76a1 1 0 011 1V20a1 1 0 01-1 1C9.94 21 3 14.06 3 6a1 1 0 011-1h3.5a1 1 0 011 1c0 1.35.26 2.67.76 3.88a1 1 0 01-.21 1.11l-2.43 2.43z"/>
                        </svg>
                    </div>
                    <div class="contact-details">
                        <h3>Telepon</h3>
                        <p><a href="tel:+6283193518302">+62 831-9351-8302</a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                    </div>
                    <div class="contact-details">
                        <h3>Email</h3>
                        <p><a href="mailto:info@dodolnanas.com">info@dodolnanas.com</a></p>
                    </div>
                </div>
            </div>

            <div class="social-section">
                <h3>Media Sosial</h3>
                <div class="social-buttons">
                    <a href="https://wa.me/6283193518302" class="social-btn whatsapp" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.031-.967-.273-.099-.471-.148-.669.15-.198.297-.767.967-.94 1.164-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.297-.497.099-.198.05-.372-.025-.521-.074-.149-.669-1.611-.916-2.204-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.793.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.693.625.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.412.248-.694.248-1.289.173-1.412-.074-.124-.272-.198-.57-.347z"/>
                        </svg>
                        WhatsApp
                    </a>
                    <a href="https://www.instagram.com/dodolwonosari_bengkalis?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="social-btn instagram" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7.75 2h8.5C19.55 2 22 4.45 22 7.75v8.5c0 3.3-2.45 5.75-5.75 5.75h-8.5C4.45 22 2 19.55 2 16.25v-8.5C2 4.45 4.45 2 7.75 2zm8.75 3.5a1.25 1.25 0 110 2.5 1.25 1.25 0 010-2.5zm-4.25 1.25a5 5 0 110 10 5 5 0 010-10zm0 1.5a3.5 3.5 0 100 7 3.5 3.5 0 000-7z"/>
                        </svg>
                        Instagram
                    </a>
                </div>
            </div>

            <div class="hours-section">
                <h3>Jam Operasional</h3>
                <div class="hours-list">
                    <div class="hours-item">
                        <span class="hours-day">Senin - Jumat</span>
                        <span class="hours-time">08:00 - 17:00</span>
                    </div>
                    <div class="hours-item">
                        <span class="hours-day">Sabtu</span>
                        <span class="hours-time">08:00 - 14:00</span>
                    </div>
                    <div class="hours-item">
                        <span class="hours-day">Minggu</span>
                        <span class="hours-time">Tutup</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAP SECTION -->
        <div class="map-section">
            <div class="map-header">
                <h2>Lokasi Kami</h2>
                <p>Kunjungi toko kami untuk melihat langsung produk-produk berkualitas dan merasakan pengalaman berbelanja yang menyenangkan.</p>
            </div>

            <div class="map-container">
                <iframe src="https://www.google.com/maps?q=1.490886,102.116993&hl=id&z=15&output=embed"
                        allowfullscreen loading="lazy"></iframe>
            </div>

            <div class="map-footer">
                <h3>Petunjuk Arah</h3>
                <p>Gunakan Google Maps untuk mendapatkan petunjuk arah yang akurat ke lokasi kami. Kami berlokasi di pusat Wonosari dengan akses mudah.</p>
                <a href="https://www.google.com/maps?q=1.490886,102.116993" target="_blank" class="btn-map"> 
                    Buka di Google Maps →
                </a>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    © <?= date('Y'); ?> Dodol Nanas Wonosari — Cita rasa tradisional sejak 1990
</footer>

<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});
</script>

</body>
</html>