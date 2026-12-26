<?php
// CHỈ CÓ ADMIN TỐI CAO MỚI ĐƯỢC VÀO CÀI ĐẶT
if ($_SESSION['role'] != 'admin') {
    echo "<div class='alert alert-danger text-center mt-5 p-5'><h3><i class='fas fa-ban text-danger fa-3x mb-3'></i><br>TRUY CẬP BỊ TỪ CHỐI</h3><p>Chỉ Founder mới được phép thay đổi cài đặt hệ thống!</p></div>";
    exit;
}

// 1. TỰ ĐỘNG TẠO BẢNG VÀ DỮ LIỆU MẶC ĐỊNH
$conn->query("CREATE TABLE IF NOT EXISTS `cai_dat` (
    `id` int(11) PRIMARY KEY, `ten_nha_hang` varchar(100), `sdt_hotline` varchar(20), 
    `dia_chi` text, `email` varchar(50), `gio_mo_cua` varchar(50), `banner_trang_chu` varchar(255) NULL
)");

$check = $conn->query("SELECT * FROM cai_dat WHERE id = 1");
if($check->num_rows == 0) {
    $conn->query("INSERT INTO cai_dat (id, ten_nha_hang, sdt_hotline, dia_chi, email, gio_mo_cua) 
                  VALUES (1, 'Pepper Restaurant', '0869 500 348', '67 Lê Lợi, Q1, TP.HCM', 'cskh@pepper.vn', '09:00 - 22:00')");
}

// 2. XỬ LÝ LƯU CÀI ĐẶT
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_luu_cai_dat'])) {
    $ten = $conn->real_escape_string($_POST['ten_nha_hang']);
    $sdt = $conn->real_escape_string($_POST['sdt_hotline']);
    $dia_chi = $conn->real_escape_string($_POST['dia_chi']);
    $email = $conn->real_escape_string($_POST['email']);
    $gio = $conn->real_escape_string($_POST['gio_mo_cua']);
    
    // Khởi tạo câu lệnh Update thông tin cơ bản
    $sql_update = "UPDATE cai_dat SET ten_nha_hang='$ten', sdt_hotline='$sdt', dia_chi='$dia_chi', email='$email', gio_mo_cua='$gio'";
    
    // NẾU ADMIN CÓ TẢI BANNER TRANG CHỦ MỚI LÊN
    if (isset($_FILES['banner_trang_chu']) && $_FILES['banner_trang_chu']['error'] == 0) {
        $folder_luu = '../../public/uploads/banner/';
        // Tự động tạo thư mục nếu chưa có trên máy chủ
        if (!is_dir($folder_luu)) {
            mkdir($folder_luu, 0777, true);
        }
        
        $ten_file_banner = 'hero_banner_' . time() . '_' . basename($_FILES['banner_trang_chu']['name']);
        
        if (move_uploaded_file($_FILES['banner_trang_chu']['tmp_name'], $folder_luu . $ten_file_banner)) {
            // Xóa file ảnh cũ cho nhẹ bộ nhớ (Nếu muốn)
            $old_banner = $conn->query("SELECT banner_trang_chu FROM cai_dat WHERE id = 1")->fetch_assoc();
            if(!empty($old_banner['banner_trang_chu']) && file_exists($folder_luu . $old_banner['banner_trang_chu'])) {
                unlink($folder_luu . $old_banner['banner_trang_chu']);
            }
            
            // Nối lệnh cập nhật tên file vào chuỗi SQL
            $sql_update .= ", banner_trang_chu='$ten_file_banner'";
        }
    }
    
    $sql_update .= " WHERE id=1"; // Chốt điều kiện UPDATE
    
    $conn->query($sql_update);
    $_SESSION['thong_bao'] = "Đã cập nhật Thông tin & Banner thành công!";
    header("Location: dashboard.php?page=cai_dat"); exit;
}

$cai_dat = $conn->query("SELECT * FROM cai_dat WHERE id = 1")->fetch_assoc();
?>

<!-- TIÊU ĐỀ -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="text-dark fw-bold m-0"><i class="fas fa-cogs me-2 text-primary"></i> Cài Đặt Hệ Thống</h4>
        <p class="text-muted small mt-1 mb-0">Quản lý giao diện, Banner và thông tin hiển thị của Nhà Hàng.</p>
    </div>
</div>

<?php if(isset($_SESSION['thong_bao'])): ?>
    <div class="alert alert-success shadow-sm fw-bold"><i class="fas fa-check-circle me-1"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4 max-w-800 mx-auto bg-light">
    <div class="card-header bg-dark text-warning fw-bold py-3 rounded-top-4">
        <i class="fas fa-info-circle me-2"></i> THIẾT LẬP THÔNG TIN
    </div>
    
    <!-- LƯU Ý PHẢI CÓ ENCTYPE MỚI UPLOAD ẢNH ĐƯỢC -->
    <form action="dashboard.php?page=cai_dat" method="POST" enctype="multipart/form-data">
        <div class="card-body p-4 bg-white">
            
            <!-- KHU VỰC 1: THAY ĐỔI BANNER TRANG CHỦ -->
            <div class="mb-5 pb-4 border-bottom border-2 border-light">
                <h5 class="fw-bold text-dark mb-4"><i class="fas fa-image text-danger me-2"></i>Banner Trang Chủ (Mặt Tiền)</h5>
                
                <div class="row align-items-center g-4">
                    <div class="col-md-5 text-center">
                        <?php 
                        // Hiển thị ảnh hiện tại
                        $banner_hien_tai = !empty($cai_dat['banner_trang_chu']) ? "../../public/uploads/banner/" . $cai_dat['banner_trang_chu'] : "https://images.unsplash.com/photo-1544148103-0773bf10d330?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80";
                        ?>
                        <img src="<?= $banner_hien_tai ?>" class="img-fluid rounded-4 shadow-sm border border-secondary p-1" style="max-height: 160px; width: 100%; object-fit: cover;">
                        <span class="badge bg-dark mt-2">Banner Đang Dùng</span>
                    </div>
                    
                    <div class="col-md-7">
                        <label class="form-label fw-bold text-secondary">Tải Banner Mới Lên</label>
                        <input type="file" name="banner_trang_chu" class="form-control form-control-lg bg-light" accept="image/*">
                        <div class="alert alert-warning mt-3 py-2 px-3 small border-0 shadow-sm">
                            <i class="fas fa-lightbulb me-1"></i> <b>Bí kíp:</b> Dùng ảnh có độ phân giải <b>1920x800px</b> (Tỉ lệ chữ nhật ngang) để web đẹp nhất.
                        </div>
                    </div>
                </div>
            </div>

            <!-- KHU VỰC 2: THÔNG TIN VĂN BẢN -->
            <h5 class="fw-bold text-dark mb-4"><i class="fas fa-store text-success me-2"></i>Thông Tin Liên Hệ</h5>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Tên Nhà Hàng</label>
                    <input type="text" name="ten_nha_hang" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($cai_dat['ten_nha_hang']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Hotline Đặt Bàn</label>
                    <input type="text" name="sdt_hotline" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($cai_dat['sdt_hotline']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Email Chăm sóc KH</label>
                    <input type="email" name="email" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($cai_dat['email']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Giờ Mở Cửa</label>
                    <input type="text" name="gio_mo_cua" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($cai_dat['gio_mo_cua']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold text-secondary">Địa chỉ trụ sở</label>
                    <textarea name="dia_chi" class="form-control form-control-lg bg-light" rows="3"><?= htmlspecialchars($cai_dat['dia_chi']) ?></textarea>
                </div>
            </div>
            
        </div>
        <div class="card-footer bg-light border-0 py-3 text-end rounded-bottom-4">
            <button type="submit" name="btn_luu_cai_dat" class="btn btn-warning px-5 py-3 fw-bold rounded-pill shadow-sm text-dark fs-5">
                LƯU THAY ĐỔI <i class="fas fa-save ms-2"></i>
            </button>
        </div>
    </form>
</div>