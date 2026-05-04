<?php
include 'config.php';

// Proteksi Halaman
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM pesanan WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

// Logika saat tombol "Simpan Perubahan" diklik
if (isset($_POST['update'])) {
    $status = $_POST['status'];
    $harga  = $_POST['harga'];

    $update = mysqli_query($conn, "UPDATE pesanan SET status='$status', harga='$harga' WHERE id='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='dashboard.php';</script>";
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pesanan - Brilian Admin</title>
    <link rel="stylesheet" href="dashboard-style.css">
    <style>
        .form-edit { background: white; padding: 25px; border-radius: 12px; max-width: 500px; margin: 50px auto; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
        .btn-save { background: #3b82f6; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .btn-cancel { display: block; text-align: center; margin-top: 10px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="form-edit">
        <h2>Update Pesanan #<?php echo $data['id_pesanan']; ?></h2>
        <p>Pelanggan: <strong><?php echo $data['nama_pelanggan']; ?></strong></p>
        <hr>
        <form method="POST">
            <div class="form-group">
                <label>Status Pesanan</label>
                <select name="status">
                    <option value="Proses" <?php echo ($data['status'] == 'Proses') ? 'selected' : ''; ?>>Proses</option>
                    <option value="Selesai" <?php echo ($data['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                </select>
            </div>
            <div class="form-group">
                <label>Total Harga (Rp)</label>
                <input type="number" name="harga" value="<?php echo $data['harga']; ?>" required>
            </div>
            <button type="submit" name="update" class="btn-save">Simpan Perubahan</button>
            <a href="dashboard.php" class="btn-cancel">Batal</a>
        </form>
    </div>
</body>
</html>