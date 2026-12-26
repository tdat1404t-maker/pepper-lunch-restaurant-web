<?php
session_start();
session_destroy(); // Xóa sạch toàn bộ thông tin đăng nhập
header("Location: index.php"); // Đá về lại trang chủ
exit;
?>