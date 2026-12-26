<?php
$my_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

// ĐOẠN HTML MENU DÀNH CHUNG (Sẽ được in 2 lần: 1 cho PC, 1 cho Điện thoại)
function renderAdminMenu($my_role) {
    ob_start();
    ?>
    <ul class="sidebar-menu">
        <?php if(in_array($my_role, ['admin', 'manager', 'leader'])): ?>
        <li><a href="dashboard.php?page=dashboard" class="<?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard' || $_GET['page'] == 'home') ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <?php endif; ?>

        <li><a href="dashboard.php?page=don_hang" class="<?= (isset($_GET['page']) && $_GET['page'] == 'don_hang') ? 'active' : '' ?>"><i class="fas fa-shopping-cart"></i> Quản lý Đơn hàng</a></li>
        <li><a href="dashboard.php?page=dat_ban" class="<?= (isset($_GET['page']) && $_GET['page'] == 'dat_ban') ? 'active' : '' ?>"><i class="fas fa-chair"></i> Sơ đồ Đặt bàn</a></li>

        <?php if(in_array($my_role, ['admin', 'manager', 'leader'])): ?>
        <li><a href="dashboard.php?page=mon_an" class="<?= (isset($_GET['page']) && $_GET['page'] == 'mon_an') ? 'active' : '' ?>"><i class="fas fa-utensils"></i> Quản lý Thực đơn</a></li>
        <?php endif; ?>

        <?php if(in_array($my_role, ['admin', 'manager'])): ?>
        <li><a href="dashboard.php?page=quan_ly_tai_khoan" class="<?= (isset($_GET['page']) && $_GET['page'] == 'quan_ly_tai_khoan') ? 'active' : '' ?>"><i class="fas fa-users-cog"></i> Quản lý Tài khoản</a></li>
        <li><a href="dashboard.php?page=khuyen_mai" class="<?= (isset($_GET['page']) && $_GET['page'] == 'khuyen_mai') ? 'active' : '' ?>"><i class="fas fa-bullhorn"></i> Tin tức / Khuyến mãi</a></li>
        <li><a href="dashboard.php?page=quan_ly_tuyen_dung" class="<?= (isset($_GET['page']) && $_GET['page'] == 'quan_ly_tuyen_dung') ? 'active' : '' ?>"><i class="fas fa-id-badge"></i> Quản lý Tuyển Dụng</a></li>
        <?php endif; ?>

        <?php if(in_array($my_role, ['admin', 'manager', 'leader'])): ?>
        <li><a href="dashboard.php?page=bao_cao" class="<?= (isset($_GET['page']) && $_GET['page'] == 'bao_cao') ? 'active' : '' ?>"><i class="fas fa-chart-pie"></i> Kết ca cuối ngày</a></li>
        <?php endif; ?>

        <?php if($my_role == 'admin'): ?>
        <li><a href="dashboard.php?page=cai_dat" class="<?= (isset($_GET['page']) && $_GET['page'] == 'cai_dat') ? 'active' : '' ?>"><i class="fas fa-cog"></i> Cài đặt hệ thống</a></li>
        <?php endif; ?>
    </ul>
    
    <div class="sidebar-footer mt-auto">
        <div class="text-center text-warning fw-bold mb-3 border-bottom border-secondary pb-2">
            <i class="fas fa-user-circle"></i> Trực ca: <?= $_SESSION['ho_ten'] ?? 'Nhân viên' ?>
            <br><small class="text-white bg-danger rounded-pill px-2 py-1 mt-1 d-inline-block text-uppercase" style="font-size: 10px;"><?= $my_role ?></small>
        </div>
        <a href="../../public/index.php" class="btn-view-web" target="_blank">Sang trang Mua hàng</a>
    </div>
    <?php
    return ob_get_clean();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PEPPER ADMIN</title>
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/785/785116.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- FIX LỖI CACHE CSS CỦA ĐIỆN THOẠI BẰNG THAM SỐ TIME() -->
    <link rel="stylesheet" href="../../public/css/style_admin.css?v=<?= time() ?>">
</head>
<body>

    <!-- ============================================== -->
    <!-- 1. SIDEBAR CHO MÁY TÍNH (Sẽ ẩn đi khi dùng ĐT) -->
    <!-- ============================================== -->
    <aside class="sidebar desktop-only d-flex flex-column">
        <div class="sidebar-logo">PEPPER ADMIN</div>
        <?= renderAdminMenu($my_role) ?>
    </aside>

    <!-- ============================================== -->
    <!-- 2. MENU TRƯỢT NGANG DÀNH CHO ĐIỆN THOẠI/IPAD   -->
    <!-- ============================================== -->
    <div class="offcanvas offcanvas-start mobile-sidebar-offcanvas" tabindex="-1" id="mobileMenuOffcanvas">
        <div class="offcanvas-header d-flex justify-content-between align-items-center">
            <h5 class="offcanvas-title fw-bold text-white mb-0">PEPPER ADMIN</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column">
            <?= renderAdminMenu($my_role) ?>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- 3. WRAPPER NỘI DUNG CHÍNH                      -->
    <!-- ============================================== -->
    <div class="main-wrapper">
        
        <!-- TOPBAR -->
        <header class="topbar">
            <!-- ĐÂY LÀ CÁI NÚT 3 GẠCH KHI BẤM VÀO SẼ SỔ MENU RA TRÊN ĐIỆN THOẠI -->
            <i class="fas fa-bars btn-mobile-menu" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuOffcanvas"></i>
            
            <div class="topbar-title">
                <i class="fas fa-globe-asia me-2 d-none d-md-inline-block"></i> BẢNG ĐIỀU KHIỂN
            </div>
            <div class="topbar-user">
                <i class="fas fa-user-circle me-1"></i> Xin chào, <b class="text-warning"><?= $_SESSION['ho_ten'] ?? 'Admin' ?></b>
            </div>
        </header>

        <!-- VÙNG ĐỔ DỮ LIỆU CỦA DASHBOARD -->
        <div class="content-area">