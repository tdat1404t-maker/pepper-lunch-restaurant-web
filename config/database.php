<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
$host = "localhost";
$username = "root"; // Mặc định của XAMPP/WAMP thường là root
$password = "";     // Mặc định của XAMPP thường để trống (không có mật khẩu)
$dbname = "pepper"; // Tên database bạn vừa tạo

// Tạo kết nối bằng MySQLi
$conn = new mysqli($host, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối database thất bại: " . $conn->connect_error);
}

// Thiết lập charset utf8 để đọc tiếng Việt có dấu không bị lỗi
$conn->set_charset("utf8mb4");
?>