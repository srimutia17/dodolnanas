<?php
require 'includes/db.php';
require 'includes/tracking.php';
trackVisitor($conn);

$seo = $conn->query("SELECT * FROM seo WHERE page='produk' LIMIT 1")->fetch_assoc();
$site_title       = $seo['title'] ?? 'Produk Dodol Nanas Wonosari';
$site_description = $seo['description'] ?? 'Daftar produk dodol tradisional rasa nanas, durian, dan kelapa.';
$site_keywords    = $seo['keywords'] ?? 'dodol nanas, dodol durian, dodol wonosari, produk UMKM';
$produk = $conn->query("SELECT * FROM produk ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($site_title); ?></title> // meta tag title 
    <meta name="description" content="<?= htmlspecialchars($site_description); ?>">
    <meta name="keywords" content="<?= htmlspecialchars($site_keywords); ?>">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">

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

        /* ================= PRODUCT BANNER ================= */
.product-banner {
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

.product-banner::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(217, 119, 6, 0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.product-banner::after {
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

.banner-label {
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

.product-banner h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 4rem;
    font-weight: 700;
    color: #292524;
    margin-bottom: 16px;
    line-height: 1.2;
}

.product-banner p {
    font-size: 1.2rem;
    color: #57534e;
    font-weight: 400;
}

/* ================= PRODUCT SECTION (Blur Overlay) ================= */
.produk-section {
    padding: 100px 80px 120px;
    background: #ffffff;
    position: relative;
}

/* Blur overlay at top of product section */
.produk-section::before {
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

.section-header {
    position: relative;
    z-index: 2;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 1024px) {
    .product-banner {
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

    .product-banner h1 {
        font-size: 3rem;
    }

    .produk-section {
        padding: 80px 40px 100px;
    }

    .produk-section::before {
        top: -30px;
        height: 60px;
    }
}

@media (max-width: 768px) {
    .product-banner {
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

    .product-banner h1 {
        font-size: 2.5rem;
    }

    .product-banner p {
        font-size: 1rem;
    }

    .produk-section {
        padding: 80px 25px;
    }

    .produk-section::before {
        top: -25px;
        height: 50px;
    }
}

        /* ================= PRODUCT SECTION ================= */
        .produk-section {
            padding: 100px 80px 120px;
            background: #ffffff;
        }

        .section-header {
            text-align: center;
            margin-bottom: 70px;
        }

        .section-label {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            color: #d97706;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-weight: 700;
            color: #292524;
            margin-bottom: 16px;
        }

        .section-subtitle {
            font-size: 1.05rem;
            color: #78716c;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ================= PRODUCT GRID ================= */
        .produk-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .card {
            background: #fafaf9;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #e7e5e4;
            position: relative;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border-color: #d6d3d1;
        }

        .card-image {
            position: relative;
            overflow: hidden;
            height: 280px;
            background: #e7e5e4;
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card:hover img {
            transform: scale(1.08);
        }

        .badge-premium {
            position: absolute;
            top: 16px;
            right: 16px;
            background: #d97706;
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.4);
        }

        .card-content {
            padding: 32px;
        }

        .card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 600;
            color: #292524;
            margin-bottom: 12px;
        }

        .card p {
            color: #78716c;
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid #e7e5e4;
        }

        .harga {
            font-size: 1.5rem;
            font-weight: 700;
            color: #d97706;
        }

        .btn-order {
            background: #d97706;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-order:hover {
            background: #b45309;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(217, 119, 6, 0.3);
        }

        /* ================= MODAL DETAIL PRODUK ================= */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(5px);
            z-index: 2000;
            animation: fadeIn 0.3s ease;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: #ffffff;
            border-radius: 16px;
            max-width: 900px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.4s ease;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #292524;
            transition: all 0.3s ease;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .modal-close:hover {
            background: #d97706;
            color: #ffffff;
            transform: rotate(90deg);
        }

        .modal-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .modal-image {
            position: relative;
            height: 500px;
            overflow: hidden;
            background: #e7e5e4;
        }

        .modal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .modal-info {
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
        }

        .modal-info h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #292524;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .modal-price {
            font-size: 2rem;
            font-weight: 700;
            color: #d97706;
            margin-bottom: 25px;
        }

        .modal-description {
            font-size: 1rem;
            line-height: 1.8;
            color: #57534e;
            margin-bottom: 30px;
            flex-grow: 1;
        }

        .modal-features {
            background: #fafaf9;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .modal-features h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #292524;
            margin-bottom: 15px;
        }

        .modal-features ul {
            list-style: none;
            padding: 0;
        }

        .modal-features li {
            padding: 8px 0;
            color: #57534e;
            font-size: 0.95rem;
            position: relative;
            padding-left: 25px;
        }

        .modal-features li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #d97706;
            font-weight: 700;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
        }

        .btn-whatsapp {
            flex: 1;
            padding: 16px 30px;
            background: #25D366;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-whatsapp:hover {
            background: #20BA5A;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
        }

        .btn-secondary {
            flex: 1;
            padding: 16px 30px;
            background: transparent;
            color: #d97706;
            text-decoration: none;
            border: 2px solid #d97706;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: #d97706;
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* ================= CTA SECTION ================= */
        .cta-section {
            padding: 80px 80px;
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            text-align: center;
        }

        .cta-section h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #292524;
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: 1.1rem;
            color: #57534e;
            margin-bottom: 35px;
        }

        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 36px;
            background: #d97706;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.3px;
            box-shadow: 0 6px 20px rgba(217, 119, 6, 0.3);
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            background: #b45309;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(217, 119, 6, 0.4);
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

            .product-banner {
                padding: 100px 40px 60px;
            }

            .product-banner h1 {
                font-size: 3rem;
            }

            .produk-section, .cta-section {
                padding-left: 40px;
                padding-right: 40px;
            }

            .produk-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 30px;
            }

            .modal-body {
                grid-template-columns: 1fr;
            }

            .modal-image {
                height: 350px;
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

            .product-banner {
                padding: 100px 25px 50px;
            }

            .product-banner h1 {
                font-size: 2.5rem;
            }

            .product-banner p {
                font-size: 1rem;
            }

            .produk-section, .cta-section {
                padding: 80px 25px;
            }

            .section-title, .cta-section h2 {
                font-size: 2.2rem;
            }

            .produk-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .floating-social {
                right: 20px;
                bottom: 20px;
            }

            .modal-info {
                padding: 30px 25px;
            }

            .modal-info h2 {
                font-size: 2rem;
            }

            .modal-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">Dodol Nanas</div>
    <nav class="nav-menu">
        <a href="index.php">Beranda</a>
        <a href="produk.php" class="active">Produk</a>
        <a href="tentang.php">Tentang Kami</a>
        <a href="kontak.php">Kontak</a>
    </nav>
</header>

<section class="product-banner">
    <div class="banner-content">
        <span class="banner-label">Koleksi Premium</span>
        <h1>Produk Kami</h1>
        <p>Manis • Lembut • Tradisional</p>
    </div>
</section>

<section class="produk-section">
    <div class="section-header">
        <span class="section-label">Produk Berkualitas</span>
        <h2 class="section-title">Pilihan Dodol Terbaik</h2>
        <p class="section-subtitle">Setiap produk dibuat dengan cermat menggunakan bahan berkualitas tinggi dan resep tradisional</p>
    </div>

    <div class="produk-grid">
    <?php $no = 0; while ($row = $produk->fetch_assoc()): $no++; ?>
        <div class="card" onclick='openModal(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
            <div class="card-image">
                <?php if ($no <= 3): ?>
                    <span class="badge-premium">Bestseller</span>
                <?php endif; ?>
                <img src="https://dodolnanaswonosari.polbeng.my.id/admin/admin/<?= htmlspecialchars($row['gambar']); ?>" 
                alt="Dodol <?= htmlspecialchars($row['nama_produk']); ?>" loading="lazy"> // image optimization
            </div>
            <div class="card-content">
                <h3><?= htmlspecialchars($row['nama_produk']); ?></h3>
                <p><?= htmlspecialchars($row['deskripsi']); ?></p>
                <div class="card-footer">
                    <span class="harga">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></span>
                    <a href="https://wa.me/6283193518302?text=Halo,%20saya%20ingin%20memesan%20<?= urlencode($row['nama_produk']); ?>" class="btn-order" onclick="event.stopPropagation()">Pesan →</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
</section>

<!-- Modal Detail Produk -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">&times;</button>
        <div class="modal-body">
            <div class="modal-image">
                <img id="modalImage" src="" alt="">
            </div>
            <div class="modal-info">
                <h2 id="modalTitle"></h2>
                <div class="modal-price" id="modalPrice"></div>
                <div class="modal-description" id="modalDescription"></div>
                
                <div class="modal-features">
                    <h3>Keunggulan Produk:</h3>
                    <ul>
                        <li>100% bahan alami pilihan</li>
                        <li>Resep tradisional turun temurun</li>
                        <li>Tanpa bahan pengawet berbahaya</li>
                        <li>Cocok untuk oleh-oleh dan hadiah</li>
                        <li>Kemasan higienis dan menarik</li>
                    </ul>
                </div>

                <div class="modal-actions">
                    <a href="#" id="modalWhatsapp" class="btn-whatsapp" target="_blank">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Pesan via WhatsApp
                    </a>
                    <button class="btn-secondary" onclick="closeModal()">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="cta-section">
    <h2>Tertarik Memesan?</h2>
    <p>Hubungi kami sekarang untuk pemesanan dan informasi lebih lanjut</p>
    <a href="https://wa.me/6283193518302" class="btn-cta">Hubungi Kami di WhatsApp →</a>
</section>

<footer class="footer">
    © <?= date('Y'); ?> Dodol Nanas Wonosari — Cita rasa tradisional sejak 1990
</footer>

<div class="floating-social">
    <a href="https://wa.me/6283193518302" aria-label="WhatsApp">
        <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp" loading="lazy">
    </a>
    <a href="https://www.instagram.com/dodolwonosari_bengkalis?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" aria-label="Instagram">
        <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram" loading="lazy">
    </a>
</div>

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

// Modal functions
function openModal(produk) {
    const modal = document.getElementById('productModal');
    const modalImage = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    const modalPrice = document.getElementById('modalPrice');
    const modalDescription = document.getElementById('modalDescription');
    const modalWhatsapp = document.getElementById('modalWhatsapp');
    
    modalImage.src = 'https://dodolnanaswonosari.polbeng.my.id/admin/admin/' + produk.gambar;
    modalImage.alt = 'Dodol ' + produk.nama_produk + ' Khas Wonosari';
    modalTitle.textContent = produk.nama_produk;
    modalPrice.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(produk.harga);
    modalDescription.textContent = produk.deskripsi;
    
    const waMessage = encodeURIComponent(
        'Halo, saya tertarik dengan produk ' + produk.nama_produk + 
        ' seharga Rp ' + new Intl.NumberFormat('id-ID').format(produk.harga) + 
        '. Apakah stok tersedia?'
    );
    modalWhatsapp.href = 'https://wa.me/6283193518302?text=' + waMessage;
    
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    const modal = document.getElementById('productModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.addEventListener('click', function(e) {
    const modal = document.getElementById('productModal');
    if (e.target === modal) {
        closeModal();
    }
});

// Close modal with ESC key
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});
</script>

</body>
</html>