
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sejarah dan profil Dodol Nanas Wonosari. Berdiri sejak 1990, menghadirkan dodol khas dengan bahan alami."> 
    <meta name="keywords" content="dodol nanas wonosari, tentang dodol nanas, sejarah dodol, dodol tradisional"> 
    <title>Tentang Kami - Dodol Nanas Wonosari</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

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
            background: #fdfbf7;
            color: #1a1a1a;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.06);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu {
            display: flex;
            gap: 40px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #4b5563;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #f59e0b, #d97706);
            transition: width 0.3s ease;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #d97706;
        }

        .nav-menu a:hover::after,
        .nav-menu a.active::after {
            width: 100%;
        }

/* ================= ABOUT BANNER - IDENTIK DENGAN PRODUK ================= */
.about-banner {
    margin-top: 75px;
    padding: 120px 80px 80px;
    text-align: center;
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 50%, #fcd34d 100%);
    position: relative;
    overflow: hidden;
    -webkit-mask-image: linear-gradient(to bottom, 
        black 0%, 
        black calc(100% - 40px), 
        transparent 100%
    );
    mask-image: linear-gradient(to bottom, 
        black 0%, 
        black calc(100% - 40px), 
        transparent 100%
    );
}

.about-banner::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(217, 119, 6, 0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.about-banner::after {
    content: '';
    position: absolute;
    bottom: -50%;
    left: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(217, 119, 6, 0.08) 0%, transparent 70%);
    border-radius: 50%;
}

.banner-content {
    position: relative;
    z-index: 1;
    animation: fadeInUp 0.8s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.banner-badge {
    display: inline-block;
    font-size: 0.75rem;
    font-weight: 700;
    color: #92400e;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 16px;
    background: rgba(255, 255, 255, 0.6);
    padding: 8px 20px;
    border-radius: 50px;
}

.banner-content h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 4rem;
    font-weight: 700;
    color: #292524;
    margin-bottom: 16px;
    line-height: 1.2;
}

.banner-content p {
    font-size: 1.2rem;
    color: #57534e;
    font-weight: 400;
}

/* ================= SECTION SETELAH BANNER (Blur Overlay) ================= */
.story-section,
.values-section,
.team-section {
    position: relative;
    background: #ffffff;
}

/* Hanya section pertama yang dapat blur overlay */
.story-section {
    padding-top: 100px;
}

.story-section::before {
    content: '';
    position: absolute;
    top: -40px;
    left: 0;
    right: 0;
    height: 80px;
    background: linear-gradient(to bottom, 
        rgba(252, 211, 77, 0.3) 0%, 
        transparent 100%
    );
    filter: blur(20px);
    pointer-events: none;
    z-index: 1;
}

/* Pastikan konten section di atas blur overlay */
.story-section > * {
    position: relative;
    z-index: 2;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 1024px) {
    .about-banner {
        padding: 100px 40px 60px;
        -webkit-mask-image: linear-gradient(to bottom, 
            black 0%, 
            black calc(100% - 30px), 
            transparent 100%
        );
        mask-image: linear-gradient(to bottom, 
            black 0%, 
            black calc(100% - 30px), 
            transparent 100%
        );
    }

    .banner-content h1 {
        font-size: 3rem;
    }

    .story-section {
        padding-top: 80px;
    }

    .story-section::before {
        top: -30px;
        height: 60px;
    }
}

@media (max-width: 768px) {
    .about-banner {
        padding: 100px 25px 50px;
        -webkit-mask-image: linear-gradient(to bottom, 
            black 0%, 
            black calc(100% - 25px), 
            transparent 100%
        );
        mask-image: linear-gradient(to bottom, 
            black 0%, 
            black calc(100% - 25px), 
            transparent 100%
        );
    }

    .banner-content h1 {
        font-size: 2.5rem;
    }

    .banner-content p {
        font-size: 1rem;
    }

    .story-section {
        padding-top: 80px;
    }

    .story-section::before {
        top: -25px;
        height: 50px;
    }
}
        /* ================= STORY SECTION ================= */
        .story-section {
            padding: 120px 60px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            margin-bottom: 100px;
        }

        .story-grid.reverse {
            direction: rtl;
        }

        .story-grid.reverse > * {
            direction: ltr;
        }

        .story-content {
            animation: fadeInLeft 1s ease;
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .story-label {
            display: inline-block;
            font-size: 0.8rem;
            font-weight: 700;
            color: #ea580c;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .story-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 24px;
            line-height: 1.2;
        }

        .story-content p {
            font-size: 1.1rem;
            color: #6b7280;
            line-height: 1.9;
            margin-bottom: 24px;
        }

        .story-list {
            list-style: none;
            margin-top: 30px;
        }

        .story-list li {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 20px;
            font-size: 1.05rem;
            color: #4b5563;
        }

        .story-list li::before {
            content: '✓';
            font-size: 1.3rem;
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .story-image {
            position: relative;
            animation: fadeInRight 1s ease;
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .story-image img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            transition: transform 0.5s ease;
        }

        .story-image img:hover {
            transform: scale(1.03);
        }

        .story-image::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            width: 100%;
            height: 100%;
            border: 3px solid #fed7aa;
            border-radius: 20px;
            z-index: -1;
        }

        /* ================= VALUES SECTION ================= */
        .values-section {
            padding: 100px 60px;
            background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
        }

        .values-header {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 80px;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .value-card {
            background: white;
            padding: 50px 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            border: 2px solid transparent;
        }

        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(249, 115, 22, 0.15);
            border-color: #fed7aa;
        }

        .value-icon {
            font-size: 3.5rem;
            margin-bottom: 24px;
            display: inline-block;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .value-card:nth-child(2) .value-icon {
            animation-delay: 0.3s;
        }

        .value-card:nth-child(3) .value-icon {
            animation-delay: 0.6s;
        }

        .value-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 16px;
        }

        .value-card p {
            color: #6b7280;
            font-size: 1rem;
            line-height: 1.8;
        }

        /* ================= TIMELINE SECTION ================= */
        .timeline-section {
            padding: 120px 60px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .timeline-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .timeline-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 16px;
        }

        .timeline-container {
            position: relative;
            padding: 20px 0;
        }

        .timeline-container::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, #fed7aa, #f59e0b);
            transform: translateX(-50%);
        }

        .timeline-item {
            display: flex;
            margin-bottom: 60px;
            position: relative;
        }

        .timeline-item:nth-child(odd) {
            flex-direction: row;
        }

        .timeline-item:nth-child(even) {
            flex-direction: row-reverse;
        }

        .timeline-content {
            width: 45%;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            transition: all 0.4s ease;
        }

        .timeline-content:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(249, 115, 22, 0.2);
        }

        .timeline-year {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #f59e0b, #ea580c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
        }

        .timeline-content p {
            color: #6b7280;
            font-size: 1rem;
            line-height: 1.8;
        }

        .timeline-dot {
            position: absolute;
            left: 50%;
            top: 30px;
            width: 20px;
            height: 20px;
            background: linear-gradient(135deg, #f59e0b, #ea580c);
            border: 4px solid white;
            border-radius: 50%;
            transform: translateX(-50%);
            box-shadow: 0 0 0 4px #fed7aa;
        }

        /* ================= FOOTER ================= */
        .footer {
            background: #111827;
            color: #9ca3af;
            text-align: center;
            padding: 40px;
            font-size: 0.9rem;
        }

        /* ================= FLOATING SOCIAL ================= */
        .floating-social {
            position: fixed;
            right: 35px;
            bottom: 35px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            z-index: 999;
        }

        .floating-social a {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #f59e0b, #ea580c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 25px rgba(249, 115, 22, 0.4);
            transition: all 0.3s ease;
        }

        .floating-social a:hover {
            transform: translateY(-6px) scale(1.1);
            box-shadow: 0 12px 35px rgba(249, 115, 22, 0.5);
        }

        .floating-social img {
            width: 26px;
            height: 26px;
            filter: brightness(0) invert(1);
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1024px) {
            .story-grid {
                grid-template-columns: 1fr;
                gap: 50px;
            }

            .story-grid.reverse {
                direction: ltr;
            }

            .timeline-container::before {
                left: 20px;
            }

            .timeline-item {
                flex-direction: column !important;
                padding-left: 50px;
            }

            .timeline-content {
                width: 100%;
            }

            .timeline-dot {
                left: 20px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 18px 30px;
            }

            .nav-menu {
                gap: 25px;
            }

            .nav-menu a {
                font-size: 0.85rem;
            }

            .banner-content h1 {
                font-size: 2.8rem;
            }

            .story-section {
                padding: 80px 30px;
            }

            .story-content h2 {
                font-size: 2.2rem;
            }

            .values-section,
            .timeline-section {
                padding: 80px 30px;
            }

            .timeline-header h2 {
                font-size: 2.2rem;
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
        <a href="tentang.php" class="active">Tentang Kami</a>
        <a href="kontak.php">Kontak</a>
    </nav>
</header>

<section class="about-banner">
    <div class="banner-content">
        <span class="banner-badge">🏆 Sejak 1990</span>
        <h1>Tentang Kami</h1>
        <p>TRADISI • KUALITAS • DEDIKASI</p>
    </div>
</section>

<section class="story-section">
    <div class="story-grid">
        <div class="story-content">
            <span class="story-label">Sejarah Kami</span>
            <h2>Warisan Keluarga yang Tak Lekang Waktu</h2> 
             
            <p>
                Dodol Nanas Wonosari telah berdiri sejak tahun 1990 sebagai usaha keluarga
                yang mempertahankan proses pembuatan dodol secara tradisional. Dimulai dari dapur kecil dengan resep turun-temurun, kami tumbuh menjadi salah satu produsen dodol terpercaya di Wonosari.
            </p>
            <p>
                Rasa manis, lembut, dan penuh aroma buah asli menjadi ciri khas kami yang tidak berubah hingga kini. Setiap produk dibuat dengan hati dan dedikasi penuh untuk menghadirkan kelezatan autentik.
            </p>
        </div>
        <div class="story-image">
            <img src="assets/images/pabrikdonas.jpeg" alt="Proses pembuatan dodol tradisional">  
        </div>
    </div>

    <div class="story-grid reverse">
        <div class="story-content">
            <span class="story-label">Komitmen Kami</span>
            <h2>Kualitas Tanpa Kompromi</h2>
            <p>
                Kami berkomitmen menggunakan bahan alami pilihan tanpa bahan pengawet. Proses memasak yang masih dilakukan secara manual memberikan cita rasa autentik dan kualitas terbaik pada setiap produk.
            </p>
            <ul class="story-list">
                <li>100% bahan alami tanpa pengawet</li>
                <li>Proses memasak tradisional</li>
                <li>Resep turun-temurun sejak 1990</li>
                <li>Kontrol kualitas ketat</li>
            </ul>
        </div>
        <div class="story-image">
            <img src="assets/images/dodol.jpeg" alt="Bahan berkualitas"> 
        </div>
    </div>
</section>

<section class="values-section">
    <div class="values-header">
        <span class="story-label">Nilai-Nilai Kami</span>
        <h2 class="story-content h2" style="font-family: 'Playfair Display', serif; font-size: 3rem; font-weight: 700; color: #1a1a1a; margin-bottom: 16px;">Yang Kami Junjung Tinggi</h2>
    </div>
    <div class="values-grid">
        <div class="value-card">
            <div class="value-icon">🌿</div>
            <h3>Alami</h3>
            <p>Menggunakan bahan-bahan pilihan alami tanpa tambahan pengawet buatan untuk menjaga kesehatan konsumen.</p>
        </div>
        <div class="value-card">
            <div class="value-icon">👨‍🍳</div>
            <h3>Tradisional</h3>
            <p>Mempertahankan metode pembuatan tradisional yang telah diwariskan turun-temurun sejak 1990.</p>
        </div>
        <div class="value-card">
            <div class="value-icon">⭐</div>
            <h3>Berkualitas</h3>
            <p>Setiap produk melalui kontrol kualitas ketat untuk memastikan cita rasa terbaik sampai ke tangan Anda.</p>
        </div>
    </div>
</section>

<section class="timeline-section">
    <div class="timeline-header">
        <span class="story-label">Perjalanan Kami</span>
        <h2>Jejak Langkah Sejak 1990</h2>
    </div>
    <div class="timeline-container">
        <div class="timeline-item">
            <div class="timeline-content">
                <h3 class="timeline-year">1990</h3>
                <p>Awal mula usaha keluarga Dodol Nanas Wonosari dimulai dengan dapur kecil dan resep tradisional yang diwariskan.</p>
            </div>
            <div class="timeline-dot"></div>
        </div>
        <div class="timeline-item">
            <div class="timeline-content">
                <h3 class="timeline-year">2005</h3>
                <p>Mulai memperluas varian rasa seperti Dodol Durian dan Dodol Kelapa untuk memenuhi selera pelanggan yang beragam.</p>
            </div>
            <div class="timeline-dot"></div>
        </div>
        <div class="timeline-item">
            <div class="timeline-content">
                <h3 class="timeline-year">2015</h3>
                <p>Produk mulai dipasarkan melalui media sosial dan menjangkau lebih banyak pelanggan di berbagai daerah.</p>
            </div>
            <div class="timeline-dot"></div>
        </div>
        <div class="timeline-item">
            <div class="timeline-content">
                <h3 class="timeline-year">2023</h3>
                <p>Peningkatan produksi dan pengemasan modern tanpa meninggalkan cita rasa tradisional yang menjadi kebanggaan kami.</p>
            </div>
            <div class="timeline-dot"></div>
        </div>
    </div>
</section>

<footer class="footer">
    © 2025 Dodol Nanas Wonosari — Cita rasa tradisional sejak 1990
</footer>

<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.1)';
    } else {
        navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.06)';
    }
});

// Scroll animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.value-card, .timeline-item').forEach((el) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 0.6s ease';
    observer.observe(el);
});
</script>

</body>
</html>