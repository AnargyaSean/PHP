<?php
$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$database = getenv('DB_NAME');
$port = (int) getenv('DB_PORT');

if (!$host || !$user || !$password || !$database || !$port) {
    http_response_code(500);
    exit('Pengaturan koneksi database belum lengkap di Vercel.');
}

$db = new mysqli($host, $user, $password, $database, $port);
$db->set_charset('utf8mb4');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}