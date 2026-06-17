<?php
$host = "localhost";
$user = "myungdae_db";
$pass = "Bukitraya1!";
$dbname = "myungdae_db";

try {
    // Menggunakan utf8mb4 agar sistem mendukung penuh emoji dan simbol tipografi khusus
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    // Mengaktifkan mode exception untuk pelacakan error di belakang layar
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Memastikan data yang ditarik dari database berbentuk Associative Array secara default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // Pesan aman yang tampil jika sewaktu-waktu server database down
    // (Mencegah kredensial username/password terekspos ke layar pengunjung)
    die("Sistem sedang dalam perbaikan. Gagal terhubung ke database.");
}
?>