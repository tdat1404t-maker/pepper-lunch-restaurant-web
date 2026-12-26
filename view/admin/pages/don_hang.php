<?php
// ========================================================
// XỬ LÝ CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG (CÓ GIẢI PHÓNG BÀN)
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cap_nhat_tt'])) {
    $id_don = (int)$_POST['id_don'];
    $trang_thai = $_POST['trang_thai'];
    
    // 1. Cập nhật trạng thái cho Đơn hàng
    $conn->query("UPDATE don_hang SET trang_thai = '$trang_thai' WHERE id = $id_don");
    
    // 2. NẾU ĐƠN HOÀN THÀNH HOẶC HỦY -> GIẢI PHÓNG BÀN (NẾU CÓ)
    if ($trang_thai == 'hoan_thanh' || $trang_thai == 'da_huy') {
        
        $don = $conn->query("SELECT ghi_chu FROM don_hang WHERE id = $id_don")->fetch_assoc();
        
        // Kiểm tra xem có phải đơn tại quán không
        if (strpos($don['ghi_chu'], '[ĂN TẠI QUÁN') !== false) {
            
            // Bóc tách tên bàn
            preg_match('/\[ĂN TẠI QUÁN - (.*?)\]/', $don['ghi_chu'], $matches);
            
            if (isset($matches[1])) {
                // Thêm hàm real_escape_string để chống lỗi cú pháp SQL nếu tên bàn có dấu nháy
                $ten_ban_giai_phong = $conn->real_escape_string(trim($matches[1])); 
                
                // Trả bàn về trạng thái 0 (Trống)
                $conn->query("UPDATE ban_an SET trang_thai = 0 WHERE ten_ban = '$ten_ban_giai_phong'");
            }
        }
    }
    
    $_SESSION['thong_bao'] = "Cập nhật đơn & Trạng thái bàn thành công!";
    header("Location: dashboard.php?page=don_hang");
    exit;
}

// ========================================================
// TRUY VẤN LẤY DANH SÁCH ĐƠN HÀNG (MỚI NHẤT LÊN ĐẦU)
// ========================================================
$orders = $conn->query("SELECT * FROM don_hang ORDER BY ngay_dat DESC");

// Mảng chứa dữ liệu phân loại
$don_tai_quan = [];
$don_mang_ve = [];

// Phân loại đơn hàng dựa vào Ghi chú
if($orders->num_rows > 0) {
    while($row = $orders->fetch_assoc()) {
        if (strpos($row['ghi_chu'], '[ĂN TẠI QUÁN') !== false) {
            $don_tai_quan[] = $row;
        } else {
            $don_mang_ve[] = $row;
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="text-dark fw-bold m-0"><i class="fas fa-desktop me-2 text-primary"></i> Màn Hình Bếp (KDS)</h4>
        <p class="text-muted small mt-1 mb-0">Theo dõi và điều phối đơn hàng Tại quán & Mang về.</p>
    </div>
</div>

<?php if(isset($_SESSION['thong_bao'])): ?>
    <div class="alert alert-success shadow-sm fw-bold">
        <i class="fas fa-check-circle me-1"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?>
    </div>
<?php endif; ?>

<div class="row g-4">
    
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-danger text-white fw-bold py-3 rounded-top-4 d-flex justify-content-between align-items-center">
                <span><i class="fas fa-store me-2"></i> ĐƠN ĂN TẠI QUÁN</span>
                <span class="badge bg-white text-danger rounded-pill"><?= count($don_tai_quan) ?></span>
            </div>
            <div class="card-body p-0 bg-light">
                <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0 bg-white">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-4">Khách Hàng / Bàn</th>
                                <th>Trạng Thái</th>
                                <th class="text-center pe-4">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($don_tai_quan) > 0): foreach($don_tai_quan as $row): 
                                // Trích xuất tên bàn từ ghi chú để làm nổi bật
                                preg_match('/\[ĂN TẠI QUÁN - (.*?)\]/', $row['ghi_chu'], $m);
                                $thong_tin_ban = isset($m[1]) ? $m[1] : 'Bàn không rõ';
                                
                                $badge = '';
                                switch($row['trang_thai']) {
                                    case 'cho_xac_nhan': $badge = '<span class="badge bg-warning text-dark px-2 py-1"><i class="fas fa-clock"></i> Chờ nấu</span>'; break;
                                    case 'dang_chuan_bi': $badge = '<span class="badge bg-info text-dark px-2 py-1"><i class="fas fa-fire"></i> Đang nấu</span>'; break;
                                    case 'dang_giao': $badge = '<span class="badge bg-primary px-2 py-1"><i class="fas fa-concierge-bell"></i> Lên món</span>'; break;
                                    case 'hoan_thanh': $badge = '<span class="badge bg-success px-2 py-1"><i class="fas fa-check"></i> Xong</span>'; break;
                                    case 'da_huy': $badge = '<span class="badge bg-secondary px-2 py-1"><i class="fas fa-times"></i> Hủy</span>'; break;
                                }
                            ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold text-dark fs-6"><?= $row['ten_khach_hang'] ?></div>
                                    <div class="badge bg-danger bg-opacity-10 text-danger border border-danger mt-1">
                                        <i class="fas fa-chair me-1"></i> <?= $thong_tin_ban ?>
                                    </div>
                                    <?php if(!empty($row['so_sao'])): ?>
                                        <div class="text-warning small mt-2 fw-bold">
                                            <?php for($i=1; $i<=5; $i++) echo ($i <= $row['so_sao']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?= $badge ?></td>
                                <td class="text-center pe-4">
                                    <a href="dashboard.php?page=chi_tiet_don&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger fw-bold rounded-pill shadow-sm">
                                        Xử lý ngay <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="3" class="text-center py-5 text-muted"><img src="https://cdn-icons-png.flaticon.com/512/4076/4076559.png" width="50" class="mb-3 opacity-50"><br>Quán đang trống, chưa có khách ngồi bàn.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-warning text-dark fw-bold py-3 rounded-top-4 d-flex justify-content-between align-items-center">
                <span><i class="fas fa-shopping-bag me-2"></i> ĐƠN TAKE AWAY (MANG VỀ)</span>
                <span class="badge bg-dark text-warning rounded-pill"><?= count($don_mang_ve) ?></span>
            </div>
            <div class="card-body p-0 bg-light">
                <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0 bg-white">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-4">Khách Hàng / SĐT</th>
                                <th>Trạng Thái</th>
                                <th class="text-center pe-4">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($don_mang_ve) > 0): foreach($don_mang_ve as $row): 
                                $badge = '';
                                switch($row['trang_thai']) {
                                    case 'cho_xac_nhan': $badge = '<span class="badge bg-warning text-dark px-2 py-1"><i class="fas fa-clock"></i> Chờ duyệt</span>'; break;
                                    case 'dang_chuan_bi': $badge = '<span class="badge bg-info text-dark px-2 py-1"><i class="fas fa-box-open"></i> Đóng gói</span>'; break;
                                    case 'dang_giao': $badge = '<span class="badge bg-primary px-2 py-1"><i class="fas fa-motorcycle"></i> Giao hàng</span>'; break;
                                    case 'hoan_thanh': $badge = '<span class="badge bg-success px-2 py-1"><i class="fas fa-check"></i> Xong</span>'; break;
                                    case 'da_huy': $badge = '<span class="badge bg-secondary px-2 py-1"><i class="fas fa-times"></i> Hủy</span>'; break;
                                }
                            ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold text-dark fs-6"><?= $row['ten_khach_hang'] ?></div>
                                    <div class="text-muted small mt-1"><i class="fas fa-phone-alt me-1"></i> <?= $row['so_dien_thoai'] ?></div>
                                    <?php if(!empty($row['so_sao'])): ?>
                                        <div class="text-warning small mt-2 fw-bold">
                                            <?php for($i=1; $i<=5; $i++) echo ($i <= $row['so_sao']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?= $badge ?></td>
                                <td class="text-center pe-4">
                                    <a href="dashboard.php?page=chi_tiet_don&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning text-dark fw-bold rounded-pill shadow-sm border-2">
                                        Xử lý ngay <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="3" class="text-center py-5 text-muted"><img src="https://cdn-icons-png.flaticon.com/512/2833/2833095.png" width="50" class="mb-3 opacity-50"><br>Chưa có đơn mang về nào mới.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>