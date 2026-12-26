<?php
ob_start();
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_mon'])) {
    $id_mon = (int)$_POST['id_mon'];
    
    // BẮT LẤY GIÁ KHUYẾN MÃI NẾU KHÁCH BẤM TỪ KHU VỰC FLASH SALE
    $gia_sale = isset($_POST['gia_khuyen_mai']) ? (int)$_POST['gia_khuyen_mai'] : 0;

    $sql = "SELECT ten_mon, gia FROM mon_an WHERE id = $id_mon AND trang_thai = 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $mon = $result->fetch_assoc();

        if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

        // QUYẾT ĐỊNH GIÁ BÁN CUỐI CÙNG VÀ LƯU LẠI GIÁ GỐC ĐỂ LÀM MÀU
        $gia_cuoi_cung = ($gia_sale > 0) ? $gia_sale : $mon['gia'];
        $is_flash_sale = ($gia_sale > 0) ? 1 : 0;

        if (isset($_SESSION['cart'][$id_mon])) {
            // Nếu đã có trong giỏ -> Cộng thêm 1
            $_SESSION['cart'][$id_mon]['so_luong'] += 1;
            
            // Cập nhật lại giá nếu khách lỡ thêm từ Menu thường rồi mới ra săn Flash sale
            if ($is_flash_sale == 1) {
                $_SESSION['cart'][$id_mon]['gia'] = $gia_cuoi_cung;
                $_SESSION['cart'][$id_mon]['is_flash_sale'] = 1;
                $_SESSION['cart'][$id_mon]['gia_goc'] = $mon['gia'];
            }
        } else {
            // Thêm mới hoàn toàn
            $_SESSION['cart'][$id_mon] = [
                'ten_mon' => $mon['ten_mon'],
                'gia' => $gia_cuoi_cung,
                'gia_goc' => $mon['gia'], // Lưu giá gốc để ra checkout gạch chéo
                'is_flash_sale' => $is_flash_sale,
                'so_luong' => 1
            ];
        }
        
        $_SESSION['thong_bao_cart'] = "Đã thêm " . $mon['ten_mon'] . " vào giỏ!";
    }
}

header("Location: menu.php");
exit;
?>