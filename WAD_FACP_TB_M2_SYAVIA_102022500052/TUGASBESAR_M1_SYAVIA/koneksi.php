<?php
$host     = "localhost";
$user     = "root";      
$pass     = "";          
$database = "db_venue_olahraga";

// Membuat koneksi ke database MySQL
$koneksi = mysqli_connect($host, $user, $pass, $database);

// Mengecek keberhasilan koneksi
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Set karakter encoding ke UTF-8
mysqli_set_charset($koneksi, "utf8mb4");
?>