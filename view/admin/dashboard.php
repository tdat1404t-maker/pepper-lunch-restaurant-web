<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// KIỂM TRA QUYỀN (Bảo vệ khu vực Quản trị)
// Cho phép Admin, Manager, Leader và Staff truy cập. CHẶN Khách hàng (user)
$quyen_hop_le = ['admin', 'manager', 'leader', 'staff'];

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $quyen_hop_le)) {
    // Không có quyền -> Đá về trang đăng nhập
    header("Location: ../../public/login.php"); 
    exit;
}

require_once '../../config/database.php';

// Gọi Header (Thanh menu trái và trên)
include 'modules/header_admin.php';

// BỘ ĐỊNH TUYẾN (ROUTER): Quyết định xem sẽ nhúng file nào vào giữa
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Nếu link là dashboard.php?page=dashboard thì tự hiểu là trang home
if ($page == 'dashboard' || $page == '') {
    $page = 'home';
}

// ================================================================
// ĐÃ THÊM 'ban_an' VÀ 'danh_muc' VÀO DANH SÁCH CHO PHÉP (VIP LIST)
// ================================================================
$allowed_pages = ['home', 'don_hang', 'chi_tiet_don', 'danh_muc', 'mon_an', 'ban_an', 'dat_ban', 'tai_khoan', 'khuyen_mai', 'cai_dat', 'quan_ly_tuyen_dung','quan_ly_tai_khoan','khuyen_mai','cai_dat','bao_cao'];

// Khu vực nhúng nội dung trang con
echo '<div class="content-area-inner">'; // Bọc lại để dễ style nếu cần
if (in_array($page, $allowed_pages)) {
    $file_path = "pages/" . $page . ".php";
    
    if (file_exists($file_path)) {
        include $file_path; // GỌI FILE TỪ THƯ MỤC PAGES/
    } else {
        echo "<div class='alert alert-warning shadow-sm mt-4'><i class='fas fa-tools'></i> Đang xây dựng tính năng này...</div>";
    }
} else {
    echo "<div class='alert alert-danger shadow-sm mt-4'>LỖI 404: Không tìm thấy trang!</div>";
}
echo '</div>';

// Gọi Footer
include 'modules/footer_admin.php';
ob_end_flush();
?>