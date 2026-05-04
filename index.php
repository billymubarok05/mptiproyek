<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brilian Laundry - Pakaian Bersih & Wangi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container nav-flex">
            <div class="logo">
                <span class="logo-red">Brilian</span> Laundry
            </div>
            <ul class="nav-links">
                <li><a href="#" class="active">Beranda</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#harga">Harga</a></li>
                <li><a href="#">Tentang</a></li>
                <li><a href="#footer">Kontak</a></li>
            </ul>
            <a href="login.php" class="btn-nav">Pesan Sekarang</a>
            
        </div>
    </nav>

    <header class="hero">
        <div class="container hero-flex">
            <div class="hero-left" data-aos="fade-right">
                <span class="badge-pink">Layanan Laundry Terpercaya</span>
                <h1>Pakaian Bersih & Wangi dalam 24 Jam</h1>
                <p>Nikmati layanan laundry profesional dengan teknologi modern. Kami menjamin pakaian Anda bersih, wangi, dan rapi dengan harga terjangkau.</p><br>
                <div class="hero-btns">
                    <a href="#" class="btn-red">Pesan Sekarang &rarr;</a>
                    <a href="#harga" class="btn-outline">Lihat Harga</a>
                </div>
                <div class="hero-stats">
                    <div class="stat"><span class="val">100+</span><span class="lbl">Pelanggan</span></div>
                    <div class="stat"><span class="val">24 jam</span><span class="lbl">Pengerjaan</span></div>
                    <div class="stat"><span class="val">100%</span><span class="lbl">Bersih</span></div>
                </div>
            </div>
            <div class="hero-right" data-aos="zoom-in">
                <div class="image-stack">
                    <img src="https://images.unsplash.com/photo-1545173168-9f1947eebb7f?q=80&w=600" alt="Laundry Machine" class="img-main">
                    <div class="floating-badge">
                        <div class="check-box">✓</div>
                        <div class="badge-text"><strong>Express Service</strong><span>Selesai dalam 6 jam</span></div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="how-it-works">
        <div class="container">
            <span class="badge-pink" data-aos="fade-up">Cara Kerja</span>
            <h2 class="sec-title" data-aos="fade-up" data-aos-delay="100">Mudah & Praktis dalam 4 Langkah</h2>
            <div class="how-flex">
                <div class="how-img" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?q=80&w=500" alt="Process">
                    <div class="how-floating">Hemat Waktu<br>Hingga 5 jam/minggu</div>
                </div>
                <div class="how-list" data-aos="fade-left">
                    <div class="how-item">
                        <div class="how-icon blue">📞</div>
                        <div class="how-text"><strong>Pesan Online</strong><p>Hubungi kami via WhatsApp atau aplikasi</p></div>
                    </div>
                    <div class="how-item">
                        <div class="how-icon purple">📦</div>
                        <div class="how-text"><strong>Antar Jemput</strong><p>Tim kami akan datang ke lokasi Anda</p></div>
                    </div>
                    <div class="how-item">
                        <div class="how-icon pink">✨</div>
                        <div class="how-text"><strong>Proses Cuci</strong><p>Pakaian dicuci dengan mesin modern</p></div>
                    </div>
                    <div class="how-item">
                        <div class="how-icon green">🚚</div>
                        <div class="how-text"><strong>Selesai & Kirim</strong><p>Cucian bersih diantar kembali</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="services">
        <div class="container">
            <span class="badge-pink" data-aos="fade-up">Layanan Kami</span>
            <h2 class="sec-title" data-aos="fade-up" data-aos-delay="100">Layanan Laundry Terlengkap</h2>
            <div class="services-grid">
                <?php
                $services = [
                    ['t' => 'Cuci & Setrika', 'i' => '👕', 'c' => '#E3F2FD', 'd' => 'Pakaian dicuci bersih dan disetrika rapi'],
                    ['t' => 'Dry Cleaning', 'i' => '💧', 'c' => '#F3E5F5', 'd' => 'Perawatan khusus untuk pakaian premium'],
                    ['t' => 'Cuci Sepatu', 'i' => '✨', 'c' => '#FCE4EC', 'd' => 'Sepatu kembali bersih seperti baru'],
                    ['t' => 'Express 6 Jam', 'i' => '⚡', 'c' => '#FFFDE7', 'd' => 'Layanan super cepat mendesak'],
                    ['t' => 'Cuci Karpet', 'i' => '🛡️', 'c' => '#E8F5E9', 'd' => 'Karpet dicuci dengan teknologi modern'],
                    ['t' => 'Laundry Kiloan', 'i' => '🕒', 'c' => '#FFF3E0', 'd' => 'Hemat dan praktis untuk cucian harian']
                ];
                foreach($services as $index => $s): ?>
                <div class="service-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
                    <div class="icon-circle" style="background: <?php echo $s['c']; ?>;"><?php echo $s['i']; ?></div>
                    <h3><?php echo $s['t']; ?></h3>
                    <p><?php echo $s['d']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="harga" class="pricing">
        <div class="container">
            <span class="badge-pink" data-aos="fade-up">Harga Terjangkau</span>
            <h2 class="sec-title" data-aos="fade-up" data-aos-delay="100">Pilih Paket Sesuai Kebutuhan</h2>
            <div class="pricing-grid">
                <div class="pricing-card" data-aos="fade-right">
                    <div class="card-head"><h4>Reguler</h4><div class="amt">Rp5.000/kg</div><p>Cocok untuk harian</p></div>
                    <ul class="feat-list"><li>• Cuci & Kering</li><li>• Pewangi standar</li><li>• Selesai 2-3 hari</li></ul>
                    <a href="#" class="btn-plan">Pilih Paket</a>
                </div>
                <div class="pricing-card border-red" data-aos="fade-up">
                    <div class="card-head"><h4>Reguler</h4><div class="amt">Rp5.000/kg</div><p>Paket paling populer</p></div>
                    <ul class="feat-list"><li>• Cuci, Kering & Setrika</li><li>• Pewangi premium</li><li>• Selesai 1 hari</li></ul>
                    <a href="#" class="btn-plan bg-red">Pilih Paket</a>
                </div>
                <div class="pricing-card" data-aos="fade-left">
                    <div class="card-head"><h4>Reguler</h4><div class="amt">Rp5.000/kg</div><p>Layanan kilat</p></div>
                    <ul class="feat-list"><li>• Cuci & Setrika Kilat</li><li>• Pewangi luxury</li><li>• Selesai 6-12 jam</li></ul>
                    <a href="#" class="btn-plan">Pilih Paket</a>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <div class="container">
            <div class="badge-red-solid" data-aos="zoom-in">Testimoni</div>
            <h2 class="sec-title" data-aos="fade-up">Apa Kata Pelanggan Kami</h2>
            <div class="testi-grid">
                <div class="testi-card" data-aos="flip-left">
                    <div class="stars">★★★★★</div>
                    <p class="testi-text">"Layanan sangat memuaskan! Pakaian bersih dan wangi."</p>
                    <div class="user-info">👤 <strong>Sukrisno</strong></div>
                </div>
                <div class="testi-card" data-aos="flip-left" data-aos-delay="100">
                    <div class="stars">★★★★★</div>
                    <p class="testi-text">"Sangat membantu ibu bekerja. Harga terjangkau!"</p>
                    <div class="user-info">👤 <strong>Meilany</strong></div>
                </div>
                <div class="testi-card" data-aos="flip-left" data-aos-delay="200">
                    <div class="stars">★★★★★</div>
                    <p class="testi-text">"Express servicenya top banget untuk mahasiswa."</p>
                    <div class="user-info">👤 <strong>Danang</strong></div>
                </div>
            </div>
        </div>
    </section>

    <footer id="footer" class="main-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <div class="logo white"><span class="logo-red">Brilian</span> Laundry</div>
                <p>Layanan laundry profesional dengan teknologi modern untuk pakaian bersih dan wangi.</p>
            </div>
            <div class="footer-links">
                <h4>Layanan</h4>
                <ul><li>Cuci & Setrika</li><li>Dry Cleaning</li><li>Cuci Sepatu</li></ul>
            </div>
            <div class="footer-links">
                <h4>Menu</h4>
                <ul><li>Beranda</li><li>Layanan</li><li>Harga</li></ul>
            </div>
            <div class="footer-links">
                <h4>Kontak</h4>
                <ul><li>WhatsApp: 0812...</li><li>Email: cs@brilian.com</li></ul>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>© 2026 Brillian Laundry. All rights reserved.</p>
            <p>Privacy Policy | Terms of Service</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>