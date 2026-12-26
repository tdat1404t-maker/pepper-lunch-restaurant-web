<?php
ob_start();
session_start();
require_once '../config/database.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit;
}
$user_id = $_SESSION['user_id'];

// ==========================================
// 1. XỬ LÝ CẬP NHẬT THÔNG TIN / MẬT KHẨU
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_update'])) {
    $ho_ten_moi = $conn->real_escape_string($_POST['ho_ten']);
    $mk_moi = $_POST['mat_khau_moi'];
    
    // Nếu có nhập mật khẩu mới thì update cả tên lẫn pass
    if (!empty($mk_moi)) {
        $sql_update = "UPDATE tai_khoan SET ho_ten = '$ho_ten_moi', password = '$mk_moi' WHERE id = $user_id";
    } else {
        // Chỉ update tên
        $sql_update = "UPDATE tai_khoan SET ho_ten = '$ho_ten_moi' WHERE id = $user_id";
    }
    
    if ($conn->query($sql_update)) {
        $_SESSION['ho_ten'] = $ho_ten_moi; // Cập nhật lại session tên
        $_SESSION['thong_bao'] = "Cập nhật thông tin thành công!";
    } else {
        $_SESSION['loi'] = "Có lỗi xảy ra, vui lòng thử lại!";
    }
    header("Location: profile.php"); exit;
}

// ==========================================
// 2. LẤY DỮ LIỆU TÀI KHOẢN VÀ LỊCH SỬ ĐƠN
// ==========================================
$user_info = $conn->query("SELECT * FROM tai_khoan WHERE id = $user_id")->fetch_assoc();

// Lấy lịch sử đơn hàng (Mới nhất lên đầu)
$history = $conn->query("SELECT * FROM don_hang WHERE tai_khoan_id = $user_id ORDER BY id DESC");
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>

<div class="container mb-5" style="max-width: 1000px; margin-top: 120px;">
    <div class="row g-4">
        
        <!-- CỘT TRÁI: THẺ THÀNH VIÊN -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center overflow-hidden">
                <div class="bg-dark text-white p-4">
                    <div class="rounded-circle bg-white d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 90px; height: 90px;">
                        <i class="fas fa-user-astronaut fa-3x text-warning"></i>
                    </div>
                    <h5 class="fw-bold mb-1"><?= $user_info['ho_ten'] ?></h5>
                    <p class="text-white-50 mb-0">@<?= $user_info['username'] ?></p>
                </div>
                <div class="p-3 bg-light border-bottom">
                    <h6 class="text-muted fw-bold mb-1">TỔNG ĐIỂM TÍCH LŨY</h6>
                    <h2 class="text-warning fw-bold mb-0"><?= $user_info['tong_diem'] ?> <i class="fas fa-coins fs-5"></i></h2>
                </div>
                <div class="p-3">
                    <h6 class="text-muted fw-bold mb-2">HẠNG THÀNH VIÊN</h6>
                    <?php 
                        $hang = $user_info['hang_thanh_vien'];
                        $badge_class = 'bg-secondary';
                        if($hang == 'Bạc') $badge_class = 'bg-info text-dark';
                        if($hang == 'Vàng') $badge_class = 'bg-warning text-dark';
                        if($hang == 'Kim Cương') $badge_class = 'bg-success';
                    ?>
                    <span class="badge <?= $badge_class ?> fs-5 px-4 py-2 rounded-pill"><i class="fas fa-crown me-1"></i> VIP <?= $hang ?></span>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI: TABS CẬP NHẬT & LỊCH SỬ -->
        <div class="col-md-8">
            
            <?php if(isset($_SESSION['thong_bao'])): ?>
                <div class="alert alert-success shadow-sm fw-bold"><i class="fas fa-check-circle me-1"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <ul class="nav nav-pills gap-2" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold rounded-pill" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">Hồ sơ của tôi</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold rounded-pill" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">Lịch sử đơn hàng</button>
                        </li>
                    </ul>
                </div>
                
                <div class="card-body p-4 tab-content">
                    
                    <!-- TAB 1: CHỈNH SỬA THÔNG TIN -->
                    <div class="tab-pane fade show active" id="info" role="tabpanel">
                        <form action="profile.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Tên đăng nhập <span class="badge bg-danger ms-2">Không thể thay đổi</span></label>
                                <!-- Thuộc tính readonly giúp chặn sửa -->
                                <input type="text" class="form-control bg-light border-0 fw-bold text-muted" value="<?= $user_info['username'] ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Họ và Tên</label>
                                <input type="text" name="ho_ten" class="form-control border-2" value="<?= $user_info['ho_ten'] ?>" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Đổi Mật khẩu mới (Để trống nếu không muốn đổi)</label>
                                <input type="password" name="mat_khau_moi" class="form-control border-2" placeholder="Nhập mật khẩu mới...">
                            </div>
                            <button type="submit" name="btn_update" class="btn btn-dark fw-bold px-4 rounded-pill">LƯU THAY ĐỔI</button>
                        </form>
                    </div>

                    <!-- TAB 2: LỊCH SỬ ĐƠN HÀNG -->
                    <div class="tab-pane fade" id="history" role="tabpanel">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover align-middle">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Mã Đơn</th>
                                        <th>Ngày đặt</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($history && $history->num_rows > 0): 
                                        while($don = $history->fetch_assoc()): 
                                            // Format Trạng thái
                                            $tt = $don['trang_thai'];
                                            $badge = '<span class="badge bg-warning text-dark">Chờ duyệt</span>';
                                            if($tt == 'dang_chuan_bi') $badge = '<span class="badge bg-info text-dark">Đang nấu</span>';
                                            if($tt == 'dang_giao') $badge = '<span class="badge bg-primary">Đang phục vụ</span>';
                                            if($tt == 'hoan_thanh') $badge = '<span class="badge bg-success">Hoàn thành</span>';
                                            if($tt == 'da_huy') $badge = '<span class="badge bg-secondary">Đã hủy</span>';
                                    ?>
                                        <tr>
                                            <td class="fw-bold text-danger"><?= $don['ma_don_hang'] ?></td>
                                            <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($don['ngay_dat'])) ?></td>
                                            <td class="fw-bold"><?= number_format($don['tong_tien'], 0, ',', '.') ?>đ</td>
                                            <td><?= $badge ?></td>
                                        </tr>
                                    <?php endwhile; else: ?>
                                        <tr><td colspan="4" class="text-center py-4 text-muted">Bạn chưa có đơn hàng nào. Hãy đặt món ngay nhé!</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>
<?php ob_end_flush(); ?>