<?php
session_start();
require_once '../../../config/database.php';

// Đếm xem hiện tại trong CSDL đang có tổng cộng bao nhiêu đơn "Chờ xác nhận"
$sql = "SELECT COUNT(id) as total FROM don_hang WHERE trang_thai = 'cho_xac_nhan'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

// Trả về dạng JSON cho Javascript đọc
echo json_encode(['so_don_moi' => (int)$row['total']]);
?>