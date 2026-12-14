<?php
// Nonaktifkan mysqli exception otomatis agar kompatibel di PHP 8.1+ (hosting)
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

// =========================================================================
// KONFIGURASI DATABASE (Sesuaikan 4 baris di bawah saat upload ke hosting)
// =========================================================================
$server   = "localhost";
$username = "root";
$password = "";
$database = "spkayam";
$port     = 3306;

// Gunakan socket hanya jika benar-benar tersedia di server (agar tidak error di Linux hosting)
$socket = null;
$macSocket = "/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock";
if (DIRECTORY_SEPARATOR === '/' && @file_exists($macSocket)) {
    $socket = $macSocket;
}

$conn = @mysqli_connect($server, $username, $password, $database, $port, $socket);

// Fallback 127.0.0.1 jika koneksi socket "localhost" gagal di beberapa konfigurasi XAMPP/hosting
if (!$conn && $server === "localhost") {
    $conn = @mysqli_connect("127.0.0.1", $username, $password, $database, $port);
}

if (!$conn || mysqli_connect_errno()) {
    http_response_code(500);
    echo '<div style="font-family:sans-serif;max-width:540px;margin:40px auto;padding:20px;border:1px solid #fecaca;background:#fef2f2;color:#991b1b;border-radius:10px;">';
    echo '<h3 style="margin-top:0;">Koneksi Database Gagal</h3>';
    echo '<p>Pastikan konfigurasi database di <code>config/koneksi.php</code> (host, username, password, dan nama database) sudah sesuai dengan server hosting Anda.</p>';
    echo '</div>';
    exit;
}

if (!@mysqli_set_charset($conn, "utf8mb4")) {
    @mysqli_set_charset($conn, "utf8");
}
?>
