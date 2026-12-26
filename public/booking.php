<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config/database.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    $_SESSION['loi'] = "Vui lòng đăng nhập để sử dụng tính năng Đặt bàn trước!";
    header("Location: login.php"); exit;
}
$uid = $_SESSION['user_id'];
$user_info = $conn->query("SELECT ho_ten, username as email FROM tai_khoan WHERE id = $uid")->fetch_assoc();

// XỬ LÝ KHI KHÁCH GỬI YÊU CẦU ĐẶT BÀN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_dat_ban'])) {
    $ten = $conn->real_escape_string($_POST['ten_khach']);
    $sdt = $conn->real_escape_string($_POST['sdt']);
    $ngay = $_POST['ngay_den'];
    $gio = $_POST['gio_den'];
    $so_nguoi = (int)$_POST['so_nguoi'];
    $ghi_chu = $conn->real_escape_string($_POST['ghi_chu']);
    
    // Kiểm tra giờ hợp lệ (Không cho đặt giờ quá khứ nếu chọn ngày hôm nay)
    if ($ngay == date('Y-m-d') && strtotime($gio) < time()) {
        $error = "Giờ đến không hợp lệ! Vui lòng chọn giờ trong tương lai.";
    } else {
        $sql = "INSERT INTO phieu_dat_ban (tai_khoan_id, ten_khach, sdt, ngay_den, gio_den, so_nguoi, ghi_chu) 
                VALUES ($uid, '$ten', '$sdt', '$ngay', '$gio', $so_nguoi, '$ghi_chu')";
        if($conn->query($sql)) {
            $_SESSION['thong_bao_booking'] = "Gửi yêu cầu Đặt Bàn thành công! Quản lý sẽ liên hệ xác nhận sớm nhất.";
            header("Location: booking.php"); exit;
        } else {
            $error = "Lỗi hệ thống: " . $conn->error;
        }
    }
}
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>
<link rel="stylesheet" href="css/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- BANNER -->
<div class="menu-hero" style="background: url('https://images.unsplash.com/photo-1544148103-0773bf10d330?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; height: 350px;">
    <div class="position-relative text-center text-white z-1 px-3 w-100 d-flex flex-column justify-content-center h-100" style="background: rgba(0,0,0,0.5);">
        <h1 class="display-3 fw-bold text-warning mb-3"><i class="fas fa-calendar-alt me-2"></i>Đặt Bàn Trước</h1>
        <p class="fs-4 lead mb-0">Giữ chỗ không gian tuyệt vời nhất cho bữa tiệc của bạn</p>
    </div>
</div>

<main class="container my-5" style="max-width: 900px; min-height: 50vh;">

    <?php if(isset($error)): ?>
        <div class="alert alert-danger shadow-sm fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> <?= $error ?></div>
    <?php endif; ?>

    <div class="row g-4 align-items-center">
        <!-- CỘT TRÁI: THÔNG TIN MỜI GỌI -->
        <div class="col-md-5 d-none d-md-block">
            <h2 class="fw-bold text-dark mb-4">Trải nghiệm<br> <span class="text-danger">Không gian Đẳng cấp</span></h2>
            <p class="text-muted lh-lg mb-4">
                Hãy để Pepper Restaurant chuẩn bị cho bạn một không gian hoàn hảo nhất. Dù là buổi hẹn hò lãng mạn, bữa ăn gia đình ấm cúng hay tiệc công ty hoành tráng, chúng tôi đều sẵn sàng phục vụ!
            </p>
            <ul class="list-unstyled fw-bold text-secondary">
                <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Đảm bảo 100% có bàn đẹp</li>
                <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Không phải chờ đợi giờ cao điểm</li>
                <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Set up tiệc sinh nhật theo yêu cầu</li>
            </ul>
        </div>

        <!-- CỘT PHẢI: FORM ĐẶT BÀN -->
        <div class="col-md-7">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-danger text-white text-center py-4 border-0">
                    <h4 class="fw-bold mb-0"><i class="fas fa-chair me-2 text-warning"></i> THÔNG TIN ĐẶT BÀN</h4>
                </div>
                <div class="card-body p-4 p-md-5 bg-white">
                    <form action="booking.php" method="POST">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="fw-bold text-secondary small">Họ và tên người đặt <span class="text-danger">*</span></label>
                                <input type="text" name="ten_khach" class="form-control bg-light border-0 py-2" value="<?= $user_info['ho_ten'] ?>" required>
                            </div>
                            
                            <div class="col-12">
                                <label class="fw-bold text-secondary small">Số điện thoại liên hệ <span class="text-danger">*</span></label>
                                <input type="text" name="sdt" class="form-control bg-light border-0 py-2" placeholder="SĐT để quản lý gọi xác nhận" required>
                            </div>
                            
                            <div class="col-6">
                                <label class="fw-bold text-secondary small">Ngày đến <span class="text-danger">*</span></label>
                                <input type="date" name="ngay_den" class="form-control bg-light border-0 py-2 fw-bold" min="<?= date('Y-m-d') ?>" required>
                            </div>
                            
                            <div class="col-6">
                                <label class="fw-bold text-secondary small">Giờ đến <span class="text-danger">*</span></label>
                                <input type="time" name="gio_den" class="form-control bg-light border-0 py-2 fw-bold" required>
                            </div>

                            <div class="col-12">
                                <label class="fw-bold text-secondary small">Số lượng người <span class="text-danger">*</span></label>
                                <input type="number" name="so_nguoi" class="form-control bg-light border-0 py-2 fw-bold text-danger fs-5 text-center" min="1" max="50" placeholder="VD: 4" required>
                            </div>

                            <div class="col-12">
                                <label class="fw-bold text-secondary small">Ghi chú đặc biệt (Tùy chọn)</label>
                                <textarea name="ghi_chu" class="form-control bg-light border-0" rows="2" placeholder="Bạn cần ghế trẻ em, trang trí hoa hồng, bánh kem...?"></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" name="btn_dat_ban" class="btn btn-warning w-100 fw-bold py-3 fs-5 rounded-pill shadow-sm text-dark btn-hover-scale">
                                    GỬI YÊU CẦU GIỮ BÀN <i class="fas fa-paper-plane ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>

<?php if(isset($_SESSION['thong_bao_booking'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({ 
                icon: 'success', 
                title: 'Thành Công!', 
                text: '<?= $_SESSION['thong_bao_booking']; ?>', 
                confirmButtonColor: '#d32f2f' 
            });
        });
    </script>
    <?php unset($_SESSION['thong_bao_booking']); ?>
<?php endif; ?>

<style>.btn-hover-scale { transition: transform 0.2s; } .btn-hover-scale:hover { transform: scale(1.02); }</style>
<?php ob_end_flush(); ?>