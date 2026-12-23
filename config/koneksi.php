<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'db_portofolio_arul';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die('Koneksi database gagal. Periksa config/koneksi.php: ' . htmlspecialchars($conn->connect_error));
}
$conn->set_charset('utf8mb4');
?>
