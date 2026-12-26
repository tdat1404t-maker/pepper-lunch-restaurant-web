<?php
session_start();
// Đảm bảo đường dẫn tới file database.php là chính xác (tùy thuộc vào cấu trúc thư mục của Boss)
require_once '../config/database.php'; 

// 1. Chặn người dùng nếu chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    $_SESSION['loi'] = "Vui lòng đăng nhập để nhận voucher nhé!";
    header("Location: login.php");
    exit;
}

// 2. Xử lý khi có người bấm nút Gửi Email ở Footer
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email_voucher'])) {
    
    $id_khach = (int)$_SESSION['user_id'];
    $ma_code = 'CHAO50K'; // Mã tĩnh để tặng khách mới
    $gia_tri = 50000;
    $mo_ta = 'Voucher chào mừng đăng ký Email';
    $ngay_het_han = date('Y-m-d', strtotime('+30 days')); // Hạn dùng 30 ngày

    // Kiểm tra xem khách này đã từng nhận mã CHAO50K chưa (chống spam lấy nhiều lần)
    $check_sql = "SELECT id FROM ma_khuyen_mai WHERE tai_khoan_id = $id_khach AND ma_code = '$ma_code'";
    $check_res = $conn->query($check_sql);

    if ($check_res && $check_res->num_rows > 0) {
        // Đã nhận rồi
        $_SESSION['loai_thong_bao'] = "warning";
        $_SESSION['thong_bao_voucher'] = "Bạn đã nhận voucher này rồi nhé! Hãy kiểm tra trong tab Khuyến Mãi.";
    } else {
        // Chưa nhận thì lưu vào Database cho khách
        $insert_sql = "INSERT INTO ma_khuyen_mai (tai_khoan_id, ma_code, gia_tri, mo_ta, ngay_het_han) 
                       VALUES ($id_khach, '$ma_code', $gia_tri, '$mo_ta', '$ngay_het_han')";
        
        if ($conn->query($insert_sql)) {
            $_SESSION['loai_thong_bao'] = "success";
            $_SESSION['thong_bao_voucher'] = "Ting ting! Đã gửi Voucher 50K vào tài khoản của bạn. Vào Khuyến Mãi để xem ngay nhé!";
        } else {
            $_SESSION['loai_thong_bao'] = "error";
            $_SESSION['thong_bao_voucher'] = "Hệ thống đang quá tải, chưa thể phát voucher. Xin thử lại sau nha!";
        }
    }
}

// 3. Đá ngược về lại cái trang mà khách vừa đứng (VD: khách đang ở menu thì về lại menu)
$trang_hien_tai = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
header("Location: " . $trang_hien_tai);
exit;
?>