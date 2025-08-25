<?php
// File: config/database.php
// Konfigurasi koneksi database

$host = '127.0.0.1'; // atau 'localhost'
$user = 'root';      // username database
$pass = '';          // password database
$db   = 'db_penjadwalan'; // nama database

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    // Jika koneksi gagal, hentikan eksekusi dan tampilkan pesan error
    // Pesan ini sebaiknya tidak ditampilkan di lingkungan produksi untuk alasan keamanan
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Mengatur charset ke utf8mb4 untuk dukungan karakter yang lebih baik
mysqli_set_charset($koneksi, "utf8mb4");
?>
