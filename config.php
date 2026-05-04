<?php
// Pengaturan Database
$host     = "localhost"; // Biasanya localhost
$username = "root";      // Username default database
$password = "";          // Password default (kosong untuk XAMPP)
$database = "laundry"; // Nama database Anda

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set timezone agar sesuai dengan waktu Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');
?>