<?php
session_start();

// Proteksi Halaman: Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php"); // Alihkan kembali ke login jika belum login
    exit;
}

// Data Dummy untuk Statistik (Bisa diganti dengan query database nantinya)
$total_pesanan = 124;
$pesanan_proses = 12;
$pendapatan_hari_ini = "Rp 450.000";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Brilian Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard-style.css">
</head>
<body>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-brand">
                ✨ <span>Brilian</span> Admin
            </div>
            <nav class="sidebar-nav">
                <a href="#" class="active">📊 Dashboard</a>
                <a href="#">🧺 Daftar Pesanan</a>
                <a href="#">👥 Pelanggan</a>
                <a href="#">💰 Laporan Keuangan</a>
                <a href="#">⚙️ Pengaturan</a>
                <hr>
                <a href="logout.php" class="logout-link">🚪 Keluar</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h1>
                <p>Selamat datang di panel kendali Brilian Laundry.</p>
            </header>

            <section class="stats-grid">
                <div class="stat-card">
                    <h3>Total Pesanan</h3>
                    <p class="value"><?php echo $total_pesanan; ?></p>
                    <span class="trend">↑ 12% dari bulan lalu</span>
                </div>
                <div class="stat-card">
                    <h3>Dalam Proses</h3>
                    <p class="value"><?php echo $pesanan_proses; ?></p>
                    <span class="label">Perlu diproses</span>
                </div>
                <div class="stat-card highlight">
                    <h3>Pendapatan Hari Ini</h3>
                    <p class="value"><?php echo $pendapatan_hari_ini; ?></p>
                    <span class="trend">Stabil</span>
                </div>
            </section>

            <section class="table-section">
                <div class="section-header">
                    <h2>Pesanan Terbaru</h2>
                    <button class="btn-add">+ Pesanan Baru</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>No. Order</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#BR-001</td>
                            <td>Budi Santoso</td>
                            <td>Cuci Kering (5kg)</td>
                            <td><span class="badge badge-process">Proses</span></td>
                            <td><a href="edit_pesanan.php" class="btn-edit">Edit</a></td>
                        </tr>
                        <tr>
                            <td>#BR-002</td>
                            <td>Siti Aminah</td>
                            <td>Cuci Setrika (2kg)</td>
                            <td><span class="badge badge-done">Selesai</span></td>
                            <td><a href="#" class="btn-edit">Edit</a></td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>
</html>