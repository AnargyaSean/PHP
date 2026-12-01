<?php
// Sesuaikan nilai ini dengan akun MySQL di komputer Anda.
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'pendaftaran_siswa';

$db = new mysqli($host, $user, $password, $database);
if ($db->connect_error) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa pengaturan di config.php.');
}
$db->set_charset('utf8mb4');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
