<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'discount' => 0, 'is_gift' => false, 'gift_name' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['code'])) {
    if (!isset($_SESSION['user_id'])) {
        $response['message'] = 'Vui lòng đăng nhập để sử dụng Voucher!';
        echo json_encode($response); exit;
    }

    $code = $conn->real_escape_string(trim($_POST['code']));
    
    // [CẬP NHẬT MỚI] Lấy TỔNG TIỀN từ trang Checkout gửi sang để tính phần trăm
    $tong_tien_hien_tai = isset($_POST['tong_tien']) ? (int)$_POST['tong_tien'] : 0;
    
    $id_khach = (int)$_SESSION['user_id'];

    // Lấy thêm cột mo_ta để kiểm tra xem có dấu % không
    $sql = "SELECT gia_tri, mo_ta FROM ma_khuyen_mai 
            WHERE ma_code = '$code' AND tai_khoan_id = $id_khach AND trang_thai = 0 AND ngay_het_han >= CURDATE()";
    
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $v = $result->fetch_assoc();
        $gia_tri_giam = (int)$v['gia_tri'];
        $mo_ta = $v['mo_ta'];

        $response['success'] = true;
        $_SESSION['applied_voucher'] = $code;

        if ($gia_tri_giam > 0) {
            // ==========================================
            // THUẬT TOÁN PHÂN BIỆT % VÀ TIỀN MẶT
            // ==========================================
            if (strpos($mo_ta, '%') !== false) {
                // Nếu là Phần trăm (VD: 10%) -> Tính số tiền thực tế được trừ
                $tien_tru_thuc_te = ($tong_tien_hien_tai * $gia_tri_giam) / 100;
            } else {
                // Nếu là Tiền mặt (VD: 50000)
                $tien_tru_thuc_te = $gia_tri_giam;
            }

            // Đề phòng voucher giảm lố số tiền của đơn hàng
            if ($tien_tru_thuc_te > $tong_tien_hien_tai) {
                $tien_tru_thuc_te = $tong_tien_hien_tai;
            }

            $response['discount'] = $tien_tru_thuc_te;
            $response['message'] = 'Áp dụng mã thành công!'; // Đã XÓA con rệp 'A' ở đây
            $_SESSION['discount_amount'] = $tien_tru_thuc_te;
            unset($_SESSION['gift_item']); // Xóa quà nếu trước đó có chọn
            
        } else {
            // NẾU LÀ VOUCHER QUÀ TẶNG (Giá trị = 0đ)
            $ten_qua = str_replace('Trúng Vòng Quay: ', '', $mo_ta); 
            $response['is_gift'] = true;
            $response['gift_name'] = $ten_qua;
            $response['message'] = 'Áp dụng thành công! Quà sẽ được giao kèm đơn.';
            
            $_SESSION['gift_item'] = $ten_qua; 
            $_SESSION['discount_amount'] = 0;  
        }
    } else {
        $response['message'] = 'Mã không hợp lệ, đã sử dụng hoặc hết hạn!';
        unset($_SESSION['applied_voucher'], $_SESSION['discount_amount'], $_SESSION['gift_item']);
    }
}
echo json_encode($response);
?>