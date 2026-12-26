<?php
ob_start();
session_start();
require_once '../config/database.php';

// Đã đăng nhập thì đá về đúng vị trí
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: ../view/admin/dashboard.php?page=dashboard");
    } else {
        header("Location: index.php");
    }
    exit;
}

$thong_bao = '';
$trang_thai = ''; 

// ==========================================
// 1. XỬ LÝ ĐĂNG KÝ (LƯU VÀO BẢNG tai_khoan)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_register'])) {
    $ho_ten = $conn->real_escape_string($_POST['ho_ten']);
    $username = $conn->real_escape_string($_POST['tai_khoan']);
    $password = $_POST['mat_khau'];
    $nhap_lai_mk = $_POST['nhap_lai_mk'];

    // Kiểm tra xem username đã tồn tại trong bảng tai_khoan chưa
    $check = $conn->query("SELECT id FROM tai_khoan WHERE username = '$username'");
    
    if ($check && $check->num_rows > 0) {
        $thong_bao = "Tên đăng nhập này đã có người sử dụng!";
        $trang_thai = "error";
    } elseif ($password !== $nhap_lai_mk) {
        $thong_bao = "Mật khẩu nhập lại không khớp!";
        $trang_thai = "error";
    } else {
        // Dùng 'username', 'password', và set mặc định role là 'user'
        $sql = "INSERT INTO tai_khoan (username, password, ho_ten, role, tong_diem, hang_thanh_vien) 
                VALUES ('$username', '$password', '$ho_ten', 'user', 0 , 'Đồng')";
        
        if ($conn->query($sql)) {
            $thong_bao = "Tạo tài khoản thành công! Bạn có thể đăng nhập ngay.";
            $trang_thai = "success";
        } else {
            $thong_bao = "Lỗi hệ thống: " . $conn->error;
            $trang_thai = "error";
        }
    }
}

// ==========================================
// 2. XỬ LÝ ĐĂNG NHẬP
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_login'])) {
    $tai_khoan = $conn->real_escape_string($_POST['tai_khoan']);
    $mat_khau = $_POST['mat_khau'];

    $sql = "SELECT * FROM tai_khoan WHERE username = '$tai_khoan' AND password = '$mat_khau'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // ĐÂY LÀ CHÌA KHÓA: KIỂM TRA TÀI KHOẢN CÓ BỊ BAN KHÔNG?
        if (isset($user['status']) && $user['status'] == 'banned') {
            $thong_bao = "Tài khoản của bạn đã bị KHÓA. Vui lòng liên hệ Hotline!";
            $trang_thai = "error";
        } else {
            // Không bị khóa thì cho vào bình thường
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['ho_ten'] = $user['ho_ten'];
            
            if ($_SESSION['role'] != 'user') {
                header("Location: ../view/admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    } else {
        $thong_bao = "Tên đăng nhập hoặc mật khẩu không chính xác!";
        $trang_thai = "error";
    }
}
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>

<link rel="stylesheet" href="css/style.css">

<div class="auth-wrapper">
    
    <div class="auth-card">
        
        <div class="auth-image-side d-none d-md-block">
            <div class="auth-image-text">
                <h1 class="fw-bold text-warning mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">Pepper Lunch</h1>
                <p class="fs-4 mb-4 fw-bold lh-base" style="text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                    Thưởng thức bít tết Nhật Bản chuẩn vị trên chảo Teppan nóng hổi.
                </p>
                <a href="index.php" class="text-white text-decoration-none fw-bold fs-5 link-hover">
                    <i class="fas fa-arrow-left me-2"></i> Quay lại trang chủ
                </a>
            </div>
        </div>

        <div class="auth-form-side">
            
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark">Chào mừng bạn! 👋</h3>
                <p class="text-muted">Vui lòng đăng nhập hoặc tạo tài khoản mới.</p>
            </div>

            <div class="text-center">
                <ul class="nav nav-pills auth-tabs d-inline-flex mb-4" id="authTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="login-tab" data-bs-toggle="pill" data-bs-target="#login" type="button" role="tab">ĐĂNG NHẬP</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="register-tab" data-bs-toggle="pill" data-bs-target="#register" type="button" role="tab">ĐĂNG KÝ</button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="authTabsContent">
                
                <div class="tab-pane fade show active" id="login" role="tabpanel">
                    <form action="login.php" method="POST">
                        <div class="form-floating mb-3">
                            <input type="text" name="tai_khoan" class="form-control rounded-pill px-4" id="loginUser" placeholder="Tên đăng nhập" required>
                            <label for="loginUser" class="ps-4 text-muted">Tên đăng nhập</label>
                        </div>
                        <div class="form-floating mb-4">
                            <input type="password" name="mat_khau" class="form-control rounded-pill px-4" id="loginPass" placeholder="Mật khẩu" required>
                            <label for="loginPass" class="ps-4 text-muted">Mật khẩu</label>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label text-muted small fw-bold" for="remember">Ghi nhớ tôi</label>
                            </div>
                            <a href="#" class="text-danger small text-decoration-none fw-bold">Quên mật khẩu?</a>
                        </div>
                        
                        <button type="submit" name="btn_login" class="btn btn-warning rounded-pill w-100 py-3 fs-5 fw-bold shadow-sm">
                            VÀO BẾP NGAY <i class="fas fa-sign-in-alt ms-2"></i>
                        </button>
                    </form>
                </div>

                <div class="tab-pane fade" id="register" role="tabpanel">
                    <form action="login.php" method="POST">
                        <div class="form-floating mb-3">
                            <input type="text" name="ho_ten" class="form-control rounded-pill px-4" id="regName" placeholder="Họ và tên" required>
                            <label for="regName" class="ps-4 text-muted">Họ và tên của bạn</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="tai_khoan" class="form-control rounded-pill px-4" id="regUser" placeholder="Tên đăng nhập" required>
                            <label for="regUser" class="ps-4 text-muted">Tên đăng nhập (Username)</label>
                        </div>
                        <div class="row g-2 mb-4">
                            <div class="col-6 form-floating">
                                <input type="password" name="mat_khau" class="form-control rounded-pill px-4" id="regPass" placeholder="Mật khẩu" required minlength="6">
                                <label for="regPass" class="ps-4 text-muted">Mật khẩu</label>
                            </div>
                            <div class="col-6 form-floating">
                                <input type="password" name="nhap_lai_mk" class="form-control rounded-pill px-4" id="regPass2" placeholder="Nhập lại MK" required minlength="6">
                                <label for="regPass2" class="ps-4 text-muted">Nhập lại MK</label>
                            </div>
                        </div>
                        <button type="submit" name="btn_register" class="btn btn-dark rounded-pill w-100 py-3 fs-5 text-warning fw-bold shadow-sm">
                            TẠO TÀI KHOẢN <i class="fas fa-user-plus ms-2"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    <?php if ($thong_bao != ''): ?>
        Swal.fire({
            icon: '<?= $trang_thai ?>',
            title: '<?= $trang_thai == "success" ? "Tuyệt vời!" : "Opps!" ?>',
            text: '<?= $thong_bao ?>',
            confirmButtonColor: '#212529',
            confirmButtonText: 'Đóng',
            showClass: { popup: 'animate__animated animate__fadeInDown' },
            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
        }).then((result) => {
            // Nếu đăng ký thành công, tự động chuyển về Tab Đăng Nhập
            <?php if ($trang_thai == 'success'): ?>
                var loginTab = new bootstrap.Tab(document.getElementById('login-tab'));
                loginTab.show();
            <?php endif; ?>
        });
    <?php endif; ?>

    <?php if (isset($_SESSION['loi'])): ?>
        Swal.fire({ icon: 'warning', title: 'Chưa đăng nhập!', text: '<?= $_SESSION['loi'] ?>', confirmButtonColor: '#d32f2f' });
        <?php unset($_SESSION['loi']); ?>
    <?php endif; ?>
</script>

<?php ob_end_flush(); ?>