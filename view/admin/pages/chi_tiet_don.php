<?php
ob_start(); 

// ========================================================
// XỬ LÝ CẬP NHẬT TRẠNG THÁI ĐƠN, ĐỒNG BỘ BÀN & CỘNG ĐIỂM
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cap_nhat_tt'])) {
    $id_don = (int)$_POST['id_don'];
    $trang_thai_don = $_POST['trang_thai'];
    
    // Cập nhật trạng thái đơn hàng
    $conn->query("UPDATE don_hang SET trang_thai = '$trang_thai_don' WHERE id = $id_don");
    
    // Lấy thông tin đơn hàng ra để xử lý Bàn và Điểm
    $don = $conn->query("SELECT ghi_chu, tong_tien, tai_khoan_id FROM don_hang WHERE id = $id_don")->fetch_assoc();
    $ghi_chu = $don['ghi_chu'];
    $tong_tien = (int)$don['tong_tien'];
    $tai_khoan_id = (int)$don['tai_khoan_id'];
    
    $_SESSION['thong_bao'] = "Đã cập nhật trạng thái đơn hàng!";
    
    // TỰ ĐỘNG CỘNG ĐIỂM KHI HOÀN THÀNH
    if ($trang_thai_don === 'hoan_thanh' && $tai_khoan_id > 0) {
        $diem_cong = floor($tong_tien / 100000); // Cứ 100k = 1 điểm
        if ($diem_cong > 0) {
            $conn->query("UPDATE tai_khoan SET tong_diem = tong_diem + $diem_cong WHERE id = $tai_khoan_id");
            $_SESSION['thong_bao'] = "Đã hoàn thành đơn & Tự động cộng $diem_cong điểm cho khách!";
        }
    }
    
    // ĐỒNG BỘ SANG BÀN ĂN (Lật màu sơ đồ)
    if (strpos($ghi_chu, '[ĂN TẠI QUÁN') !== false) {
        if (preg_match('/\[ĂN TẠI QUÁN\s*-\s*([^\]]+)\]/', $ghi_chu, $matches)) {
            $ten_ban = $conn->real_escape_string(trim($matches[1]));
            
            if ($ten_ban !== '') {
                $trang_thai_ban = ($trang_thai_don == 'hoan_thanh' || $trang_thai_don == 'da_huy') ? 0 : 1;
                
                $check_ban = $conn->query("SELECT id FROM ban_an WHERE TRIM(ten_ban) = '$ten_ban'");
                if ($check_ban && $check_ban->num_rows > 0) {
                    $conn->query("UPDATE ban_an SET trang_thai = $trang_thai_ban WHERE TRIM(ten_ban) = '$ten_ban'");
                    $_SESSION['thong_bao'] .= " (Đã dọn bàn $ten_ban thành Trống)";
                } else {
                    $_SESSION['loi'] = "Lưu ý: Không tìm thấy bàn '$ten_ban' trong Sơ đồ để lật màu!";
                }
            }
        }
    }
    
    header("Location: dashboard.php?page=chi_tiet_don&id=" . $id_don);
    exit;
}

// ========================================================
// LẤY THÔNG TIN ĐƠN HÀNG ĐỂ HIỂN THỊ
// ========================================================
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = $conn->query("SELECT * FROM don_hang WHERE id = $id")->fetch_assoc();

if(!$order) { 
    echo "<div class='alert alert-danger shadow-sm mt-4'><i class='fas fa-exclamation-triangle me-2'></i> Lỗi: Không tìm thấy đơn hàng này!</div>"; 
    exit; 
}

$loai_don = 'MANG VỀ'; 
$mau_nen = 'bg-warning text-dark'; 
$icon_don = 'fas fa-shopping-bag';
$thong_tin_ban = 'Không có (Khách mua mang đi)';
$ghi_chu_sach = isset($order['ghi_chu']) ? (string)$order['ghi_chu'] : '';
$qua_tang_khach = '';

// BÓC TÁCH QUÀ TẶNG TỪ GHI CHÚ
if (preg_match('/\|\s*\[QUÀ VOUCHER:\s*([^\]]+)\]/', $ghi_chu_sach, $match_qua) || preg_match('/\[QUÀ VOUCHER:\s*([^\]]+)\]/', $ghi_chu_sach, $match_qua)) {
    $qua_tang_khach = trim($match_qua[1]);
    $ghi_chu_sach = trim(str_replace($match_qua[0], '', $ghi_chu_sach));
}

// HIỂN THỊ TÊN BÀN CHUẨN XÁC
if (strpos($ghi_chu_sach, '[ĂN TẠI QUÁN') !== false) {
    $loai_don = 'ĂN TẠI QUÁN'; 
    $mau_nen = 'bg-danger text-white'; 
    $icon_don = 'fas fa-store';
    
    if (preg_match('/\[ĂN TẠI QUÁN\s*-\s*([^\]]+)\]/', $ghi_chu_sach, $m)) {
        $thong_tin_ban = trim($m[1]); 
        $ghi_chu_sach = trim(str_replace($m[0], '', $ghi_chu_sach));
    } else {
        $thong_tin_ban = '<span class="text-warning">Lỗi (Mất tên bàn)</span>';
    }
} elseif (strpos($ghi_chu_sach, '[MUA MANG VỀ]') !== false) {
    $ghi_chu_sach = str_replace('[MUA MANG VỀ]', '', $ghi_chu_sach);
    $ghi_chu_sach = trim($ghi_chu_sach, " |");
}

// Lấy Chi tiết hóa đơn
$details = $conn->query("SELECT c.*, m.ten_mon, m.gia as gia_goc FROM chi_tiet_don_hang c LEFT JOIN mon_an m ON c.mon_an_id = m.id WHERE c.don_hang_id = $id");
?>

<!-- TIÊU ĐỀ TRANG -->
<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <div>
        <h4 class="text-dark fw-bold m-0 d-inline-block">
            <i class="fas fa-file-invoice-dollar me-2 text-primary"></i> Chi Tiết Đơn #<?= $order['ma_don_hang'] ?>
        </h4>
        <span class="badge <?= $mau_nen ?> ms-2 px-3 py-2 fs-6 rounded-pill align-text-top shadow-sm"><i class="<?= $icon_don ?> me-1"></i> ĐƠN <?= $loai_don ?></span>
    </div>
    <a href="dashboard.php?page=don_hang" class="btn btn-secondary shadow-sm fw-bold rounded-pill px-4">
        <i class="fas fa-arrow-left me-1"></i> Trở lại KDS
    </a>
</div>

<!-- THÔNG BÁO -->
<?php if(isset($_SESSION['thong_bao'])): ?>
    <div class="alert alert-success shadow-sm fw-bold"><i class="fas fa-check-circle me-1"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?></div>
<?php endif; ?>
<?php if(isset($_SESSION['loi'])): ?>
    <div class="alert alert-danger shadow-sm fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> <?= $_SESSION['loi']; unset($_SESSION['loi']); ?></div>
<?php endif; ?>

<!-- ======================================================== -->
<!-- GIAO DIỆN 2 CỘT CHUẨN XÁC -->
<!-- ======================================================== -->
<div class="row g-4 mb-4">
    
    <!-- CỘT TRÁI: THÔNG TIN KHÁCH HÀNG & GHI CHÚ -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100 rounded-4">
            <div class="card-header bg-dark text-white fw-bold py-3 rounded-top-4">
                <i class="fas fa-user-circle me-2 text-warning"></i> Thông tin Khách Hàng
            </div>
            <div class="card-body fs-6 p-4">
                <div class="mb-3 border-bottom pb-2">
                    <span class="text-muted small d-block">Họ Tên Khách:</span>
                    <span class="fw-bold fs-5 text-dark"><?= htmlspecialchars($order['ten_khach_hang']) ?></span>
                </div>
                <div class="mb-3 border-bottom pb-2">
                    <span class="text-muted small d-block">Điện thoại liên hệ:</span>
                    <a href="tel:<?= $order['so_dien_thoai'] ?>" class="fw-bold text-primary fs-5 text-decoration-none">
                        <i class="fas fa-phone-alt me-1"></i> <?= htmlspecialchars($order['so_dien_thoai']) ?>
                    </a>
                </div>
                
                <div class="mb-3 border-bottom pb-2">
                    <span class="text-muted small d-block">Vị trí / Địa chỉ:</span>
                    <?php if($loai_don == 'ĂN TẠI QUÁN'): ?>
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger fs-6 px-3 py-2 mt-1 shadow-sm"><i class="fas fa-chair me-1"></i> <?= $thong_tin_ban ?></span>
                    <?php else: ?>
                        <span class="fw-bold text-dark fs-6"><?= isset($order['dia_chi']) ? $order['dia_chi'] : 'Khách mua tại quầy mang đi' ?></span>
                    <?php endif; ?>
                </div>
                
                <?php if($qua_tang_khach != ''): ?>
                <div class="mb-3 border-bottom pb-2">
                    <span class="text-muted small d-block">Quà tặng kèm:</span>
                    <span class="badge bg-success fs-6 mt-1 px-3 py-2 shadow-sm"><i class="fas fa-gift me-1"></i> <?= htmlspecialchars($qua_tang_khach) ?></span>
                </div>
                <?php endif; ?>

                <div class="mb-0 bg-light p-3 rounded-3 border">
                    <span class="text-danger fw-bold small d-block mb-1"><i class="fas fa-comment-dots me-1"></i> Lời dặn của khách lúc đặt:</span>
                    <span class="fw-bold text-dark fst-italic fs-6">"<?= empty(trim($ghi_chu_sach)) ? 'Không có dặn dò gì thêm' : htmlspecialchars($ghi_chu_sach) ?>"</span>
                </div>

                <!-- HIỂN THỊ FEEDBACK (REVIEW) TỪ KHÁCH SAU KHI ĂN XONG -->
                <?php if(!empty($order['so_sao'])): ?>
                <div class="bg-warning bg-opacity-10 p-3 rounded-3 border border-warning shadow-sm mt-3">
                    <span class="text-warning fw-bold small d-block mb-1 text-uppercase"><i class="fas fa-star me-1"></i> Phản hồi sau bữa ăn:</span>
                    <div class="text-warning fs-5 mb-1">
                        <?php for($i=1; $i<=5; $i++) echo ($i <= $order['so_sao']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star text-muted opacity-50"></i>'; ?>
                    </div>
                    <?php if(!empty($order['binh_luan'])): ?>
                        <div class="text-dark fw-bold fst-italic mt-2">"<?= htmlspecialchars($order['binh_luan']) ?>"</div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- CỘT PHẢI: XỬ LÝ TRẠNG THÁI -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100 bg-light rounded-4">
            <div class="card-header bg-white fw-bold py-3 border-bottom rounded-top-4">
                <i class="fas fa-edit text-success me-2"></i> Bảng Cập Nhật Trạng Thái
            </div>
            <div class="card-body p-4 d-flex flex-column justify-content-center">
                
                <?php if ($order['trang_thai'] === 'hoan_thanh' || $order['trang_thai'] === 'da_huy'): ?>
                    <div class="text-center p-4 rounded-4" style="background-color: #e9ecef; border: 2px dashed #ced4da; width: 100%;">
                        <i class="fas fa-lock fs-1 text-secondary mb-3"></i>
                        <h4 class="fw-bold text-dark mb-2">ĐƠN HÀNG ĐÃ ĐÓNG BĂNG</h4>
                        <p class="text-muted mb-0 fs-6">Đơn này đã <b><?= $order['trang_thai'] === 'hoan_thanh' ? '<span class="text-success">Hoàn thành & Cộng điểm</span>' : '<span class="text-danger">Bị Khách Hủy</span>' ?></b>.<br>Bàn ăn (Nếu có) đã được dọn dẹp và chuyển về trạng thái TRỐNG.</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning border-warning border-opacity-50 small mb-4 shadow-sm">
                        <i class="fas fa-info-circle me-1"></i> <b>Lưu ý Bếp trưởng:</b> Khi chuyển sang trạng thái <b>"Hoàn Thành"</b> hoặc <b>"Hủy Đơn"</b>, hệ thống sẽ tự động cộng điểm VIP cho khách và dọn dẹp giải phóng bàn ăn để đón khách mới.
                    </div>

                    <form method="POST" action="" class="w-100">
                        <input type="hidden" name="id_don" value="<?= $order['id'] ?>">
                        <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border border-secondary border-opacity-25">
                            <select name="trang_thai" class="form-select border-0 fw-bold text-secondary bg-white ps-4">
                                <option value="cho_xac_nhan" <?= $order['trang_thai']=='cho_xac_nhan'?'selected':'' ?>>🟡 [Bếp Nhận] Chờ xác nhận</option>
                                <option value="dang_chuan_bi" <?= $order['trang_thai']=='dang_chuan_bi'?'selected':'' ?>>🔵 [Đang Nấu] Xèo xèo lửa đỏ</option>
                                <option value="dang_giao" <?= $order['trang_thai']=='dang_giao'?'selected':'' ?>>🟣 [Phục Vụ] Lên món / Đang giao</option>
                                <option value="hoan_thanh" <?= $order['trang_thai']=='hoan_thanh'?'selected':'' ?>>🟢 [Xong] Hoàn tất & Trả bàn</option>
                                <option value="da_huy" <?= $order['trang_thai']=='da_huy'?'selected':'' ?>>🔴 [Hủy] Khách Hủy Đơn / Hết Món</option>
                            </select>
                            <button type="submit" name="cap_nhat_tt" class="btn btn-success px-5 fw-bold text-uppercase">
                                <i class="fas fa-save me-1"></i> LƯU
                            </button>
                        </div>
                    </form>
                <?php endif; ?>

            </div>
        </div>
    </div>

</div> <!-- Hết Row -->

<!-- ======================================================== -->
<!-- BẢNG CHI TIẾT HÓA ĐƠN TRẢ TIỀN -->
<!-- ======================================================== -->
<div class="card border-0 shadow-sm rounded-4 mb-5">
    <div class="card-header bg-white fw-bold py-3 rounded-top-4 border-bottom">
        <i class="fas fa-receipt text-warning me-2"></i> Chi Tiết Thanh Toán
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center py-3" width="5%">STT</th>
                        <th>Tên Món Ăn</th>
                        <th class="text-center">Đơn Giá</th>
                        <th class="text-center" width="10%">SL</th>
                        <th class="text-end pe-4">Thành Tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $stt = 1;
                    $tong_tien_goc_bang = 0; 
                    
                    if($details && $details->num_rows > 0): 
                        while($item = $details->fetch_assoc()):
                            $gia_ban = (int)$item['gia_ban'];
                            $gia_goc = isset($item['gia_goc']) ? (int)$item['gia_goc'] : $gia_ban;
                            $is_flash_sale = ($gia_goc > $gia_ban);
                            
                            $tong_tien_goc_bang += ($gia_goc * $item['so_luong']);
                    ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $stt++ ?></td>
                        <td class="fw-bold text-dark fs-6">
                            <?= $item['ten_mon'] ?? '<span class="text-danger">Món ăn đã bị xóa khỏi Menu</span>' ?>
                            <?php if($is_flash_sale): ?>
                                <span class="badge bg-danger rounded-pill ms-2 shadow-sm" style="font-size: 0.65rem;"><i class="fas fa-bolt text-warning"></i> Flash Sale</span>
                            <?php endif; ?>
                        </td>
                        
                        <td class="text-center">
                            <?php if($is_flash_sale): ?>
                                <del class="text-muted small me-1"><?= number_format($gia_goc, 0, ',', '.') ?>đ</del>
                            <?php endif; ?>
                            <span class="<?= $is_flash_sale ? 'text-danger' : 'text-dark' ?> fw-bold"><?= number_format($gia_ban, 0, ',', '.') ?>đ</span>
                        </td>
                        
                        <td class="text-center fs-5 fw-bold text-primary">x<?= $item['so_luong'] ?></td>
                        <td class="text-end fw-bold text-dark fs-6 pe-4"><?= number_format($item['thanh_tien'], 0, ',', '.') ?>đ</td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Hóa đơn này bị rỗng.</td></tr>
                    <?php endif; ?>
                </tbody>
                
                <tfoot class="table-light border-top border-dark border-2">
                    <!-- Tạm tính -->
                    <tr>
                        <td colspan="4" class="text-end fw-bold text-muted pt-4 pb-2">TẠM TÍNH (Tổng giá trị giỏ hàng):</td>
                        <td class="text-end fw-bold text-dark fs-5 pe-4 pt-4 pb-2">
                            <?= number_format($order['tong_tien'] + $order['giam_gia_vip'] + $order['giam_gia_voucher'], 0, ',', '.') ?>đ
                        </td>
                    </tr>
                    
                    <!-- Giảm giá VIP -->
                    <?php if ($order['giam_gia_vip'] > 0): ?>
                    <tr>
                        <td colspan="4" class="text-end fw-bold text-success border-0 py-2"><i class="fas fa-crown me-1"></i> ƯU ĐÃI HẠNG VIP:</td>
                        <td class="text-end fw-bold text-success fs-6 pe-4 border-0 py-2">- <?= number_format($order['giam_gia_vip'], 0, ',', '.') ?>đ</td>
                    </tr>
                    <?php endif; ?>

                    <!-- Giảm giá Voucher -->
                    <?php if ($order['giam_gia_voucher'] > 0): ?>
                    <tr>
                        <td colspan="4" class="text-end fw-bold text-danger border-0 py-2"><i class="fas fa-ticket-alt me-1"></i> VOUCHER KHUYẾN MÃI:</td>
                        <td class="text-end fw-bold text-danger fs-6 pe-4 border-0 py-2">- <?= number_format($order['giam_gia_voucher'], 0, ',', '.') ?>đ</td>
                    </tr>
                    <?php endif; ?>
                    
                    <!-- Báo Cáo Khách Tiết Kiệm (Tính cả Flash Sale) -->
                    <?php 
                    $tam_tinh_don_nay = $order['tong_tien'] + $order['giam_gia_vip'] + $order['giam_gia_voucher'];
                    $tong_khach_tiet_kiem = ($tong_tien_goc_bang - $tam_tinh_don_nay) + $order['giam_gia_vip'] + $order['giam_gia_voucher'];
                    if ($tong_khach_tiet_kiem > 0): 
                    ?>
                    <tr>
                        <td colspan="5" class="text-end text-success bg-success bg-opacity-10 py-3 pe-4 border-top border-success border-opacity-25 mt-2">
                            <i class="fas fa-piggy-bank me-1"></i> Đơn này khách đã mua Flash Sale / Áp dụng Voucher nên tiết kiệm được tổng cộng: <span class="fw-bold fs-5"><?= number_format($tong_khach_tiet_kiem, 0, ',', '.') ?>đ</span>
                        </td>
                    </tr>
                    <?php endif; ?>
                    
                    <!-- THỰC THU -->
                    <tr class="table-warning border-top border-dark border-3">
                        <td colspan="4" class="text-end fw-bold fs-5 text-dark align-middle py-4">THỰC THU TRONG KÉT:</td>
                        <td class="text-end fw-bold fs-2 text-danger align-middle pe-4 py-4"><?= number_format($order['tong_tien'], 0, ',', '.') ?>đ</td>
                    </tr>
                </tfoot>
                
            </table>
        </div>
    </div>
</div>
<?php ob_end_flush(); ?>