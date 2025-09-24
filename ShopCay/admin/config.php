<?php
// config.php
// Báo lỗi mysqli sớm để dễ debug
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'web_caycanh';

try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (Exception $e) {
    // Nếu không kết nối được sẽ dừng và hiển thị lỗi rõ ràng
    die("Kết nối DB thất bại: " . $e->getMessage());
}
