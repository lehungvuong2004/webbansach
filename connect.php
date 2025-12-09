<?php
// connect.php — Kết nối MySQL
$servername = "localhost";
$username = "root";       // Tài khoản mặc định XAMPP
$password = "";           // Nếu bạn có đặt password MySQL, sửa ở đây
$dbname = "WebBanSach";   // Tên database trong file .sql bạn đã import

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
