<?php
session_start();
require_once '../config/database.php';

// Trả về dữ liệu dạng JSON cho Javascript đọc
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Chưa đăng nhập']);
    exit;
}

// Nhận dữ liệu giải thưởng từ Javascript gửi lên
$data = json_decode(file_get_contents('php://input'), true);
$ten_giai = isset($data['ten_giai']) ? $data['ten_giai'] : '';

if (empty($ten_giai) || $ten_giai == 'CHÚC MAY MẮN') {
    echo json_encode(['status' => 'error', 'message' => 'Không trúng giải']);
    exit;
}

$id_khach = (int)$_SESSION['user_id'];

// Tạo mã code ngẫu nhiên cho phần thưởng (VD: VQ-A1B2C)
$ma_code = 'VQ-' . strtoupper(substr(md5(time() . rand()), 0, 5));
$gia_tri = 0;
$mo_ta = "Trúng Vòng Quay: " . $ten_giai;

// Chuyển đổi tên giải thành giá trị thực tế (Boss có thể tự điều chỉnh)
if ($ten_giai == 'GIẢM 50K') {
    $gia_tri = 50000;
} elseif ($ten_giai == 'GIẢM 10%') {
    $gia_tri = 10; // Giả sử Boss code logic giảm % sau
} elseif ($ten_giai == 'GIẢM 5%') {
    $gia_tri = 5;
}

// Hạn dùng voucher vòng quay: 7 ngày
$ngay_het_han = date('Y-m-d', strtotime('+7 days'));

// Lưu vào cơ sở dữ liệu
$sql = "INSERT INTO ma_khuyen_mai (tai_khoan_id, ma_code, gia_tri, mo_ta, ngay_het_han) 
        VALUES ($id_khach, '$ma_code', $gia_tri, '$mo_ta', '$ngay_het_han')";

if ($conn->query($sql)) {
    echo json_encode(['status' => 'success', 'ma_code' => $ma_code]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Lỗi lưu DB']);
}
?>