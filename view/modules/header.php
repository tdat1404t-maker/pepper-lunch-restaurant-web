<?php
$conn->query("CREATE TABLE IF NOT EXISTS `phieu_dat_ban` (`id` int(11) AUTO_INCREMENT PRIMARY KEY, `tai_khoan_id` int(11), `ten_khach` varchar(100), `sdt` varchar(20), `ngay_den` date, `gio_den` time, `so_nguoi` int(11), `ghi_chu` text, `trang_thai` enum('cho_duyet', 'da_duyet', 'tu_choi', 'hoan_thanh') DEFAULT 'cho_duyet', `ngay_tao` timestamp DEFAULT CURRENT_TIMESTAMP)");

if (session_status() === PHP_SESSION_NONE) { session_start(); }

$is_logged_in = isset($_SESSION['user_id']);
$ten_khach = '';
$my_role = 'user'; // Khởi tạo mặc định

if ($is_logged_in) {
    // Lấy Tên và Quyền TRỰC TIẾP từ Session
    $ten_khach = isset($_SESSION['ho_ten']) ? $_SESSION['ho_ten'] : 'Khách';
    $my_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pepper Restaurant</title>
    <!-- Dùng đường dẫn tuyệt đối bắt đầu từ /pepper/ để file nào gọi cũng đúng -->
   <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/785/785116.png">
    <link href="css/bootstrap.min178e.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">

</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top main-navbar transition-all">
        <div class="container-xl">
            
            <a class="navbar-brand logo-text fw-bold fs-3 text-nowrap" href="index.php" style="text-decoration: none !important;">
                <i class="fas fa-fire text-warning me-1"></i> <span class="text-warning">PEPPER</span> LUNCH
            </a>

            <button class="navbar-toggler bg-light shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                
                <ul class="navbar-nav mx-auto fw-bold text-center mt-3 mt-lg-0">
                    <li class="nav-item"><a class="nav-link text-uppercase px-2 px-xl-3 text-nowrap" href="index.php">Trang Chủ</a></li>
                    <li class="nav-item"><a class="nav-link text-uppercase px-2 px-xl-3 text-nowrap" href="gioi_thieu.php">Giới Thiệu</a></li>
                    <li class="nav-item"><a class="nav-link text-uppercase px-2 px-xl-3 text-nowrap" href="menu.php">Thực Đơn</a></li>
                    <li class="nav-item"><a class="nav-link text-uppercase px-2 px-xl-3 text-nowrap" href="khuyen_mai.php">Khuyến Mãi</a></li>
                    <li class="nav-item"><a class="nav-link text-uppercase px-2 px-xl-3 text-nowrap" href="tuyen_dung.php">Tuyển Dụng</a></li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center text-center mt-3 mt-lg-0 pb-3 pb-lg-0">
                    
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle user-dropdown-btn" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle fs-5"></i> 

                                <span class="d-inline-block text-truncate align-middle" style="max-width: 130px;">
                                    Chào, <?= htmlspecialchars($ten_khach) ?>
                                </span>
                            </a>
                            
                            <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu mt-2" aria-labelledby="navbarDropdownUser">
                                
                                <?php if(in_array($my_role, ['admin', 'manager', 'leader', 'staff'])): ?>
                                    <li>
                                        <a class="dropdown-item text-primary" href="/pepper/view/admin/dashboard.php">
                                            <i class="fas fa-desktop fs-5 text-center" style="width: 24px;"></i> Vào Trang Quản Trị
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>

                                <li>
                                    <a class="dropdown-item text-secondary" href="profile.php">
                                        <i class="fas fa-receipt fs-5 text-center" style="width: 24px;"></i> Hồ sơ của bạn
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item text-secondary" href="lich_su_don.php">
                                        <i class="fas fa-receipt fs-5 text-center" style="width: 24px;"></i>Lịch sử đơn hàng
                                    </a>
                                </li>
                                
                                <li><hr class="dropdown-divider"></li>
                                <li> 
                                    <a class="dropdown-item text-danger" href="booking.php">
                                        <i class="fas fa-calendar-check fs-5 text-center" style="width: 24px;"></i>Đặt Bàn
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="logout.php">
                                        <i class="fas fa-sign-out-alt fs-5 text-center" style="width: 24px;"></i>Đăng xuất
                                    </a>
                                </li>
                                
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-warning fw-bold rounded-pill px-4 py-2 shadow-sm text-dark" href="login.php" style="text-decoration: none !important;">
                                <i class="fas fa-user me-1"></i> Đăng Nhập
                            </a>
                        </li>
                    <?php endif; ?>
                    
                </ul>
            </div>
        </div>
    </nav>

    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.main-navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled', 'bg-white', 'shadow-sm');
                navbar.classList.remove('bg-transparent');
            } else {
                navbar.classList.remove('navbar-scrolled', 'bg-white', 'shadow-sm');
                navbar.classList.add('bg-transparent');
            }
        });
    </script>
</body>
</html>