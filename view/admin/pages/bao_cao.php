<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

// CẤP QUYỀN TRUY CẬP
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'manager', 'leader'])) {
    echo "<div class='alert alert-danger text-center mt-5 p-5'><h3><i class='fas fa-ban text-danger fa-3x mb-3'></i><br>TRUY CẬP BỊ TỪ CHỐI</h3></div>"; exit;
}

$ngay_chon = isset($_GET['ngay']) ? $_GET['ngay'] : date('Y-m-d');
$ngay_hien_thi = date('d/m/Y', strtotime($ngay_chon));

// ========================================================
// 1. TÍNH DÒNG TIỀN
// ========================================================
$sql_dong_tien = "SELECT 
                    SUM(tong_tien) as thuc_thu, SUM(giam_gia_vip) as tong_vip, SUM(giam_gia_voucher) as tong_voucher, COUNT(id) as tong_so_don
                  FROM don_hang WHERE ngay_dat LIKE '$ngay_chon%' AND trang_thai = 'hoan_thanh'";
$kq_dong_tien = $conn->query($sql_dong_tien)->fetch_assoc();

$thuc_thu = $kq_dong_tien['thuc_thu'] ?? 0;
$tong_vip = $kq_dong_tien['tong_vip'] ?? 0;
$tong_voucher = $kq_dong_tien['tong_voucher'] ?? 0;
$tong_so_don = $kq_dong_tien['tong_so_don'] ?? 0;
$doanh_thu_gop = $thuc_thu + $tong_vip + $tong_voucher;
$so_don_huy = $conn->query("SELECT COUNT(id) as don_huy FROM don_hang WHERE ngay_dat LIKE '$ngay_chon%' AND trang_thai = 'da_huy'")->fetch_assoc()['don_huy'];

// Tại Quán / Mang Về
$sql_kenh_ban = "SELECT 
                    SUM(IF(ghi_chu LIKE '%[ĂN TẠI QUÁN%', tong_tien, 0)) as dt_taiquan,
                    SUM(IF(ghi_chu LIKE '%[ĂN TẠI QUÁN%', 1, 0)) as sd_taiquan,
                    SUM(IF(ghi_chu NOT LIKE '%[ĂN TẠI QUÁN%', tong_tien, 0)) as dt_mangve,
                    SUM(IF(ghi_chu NOT LIKE '%[ĂN TẠI QUÁN%', 1, 0)) as sd_mangve
                 FROM don_hang WHERE ngay_dat LIKE '$ngay_chon%' AND trang_thai = 'hoan_thanh'";
$kq_kenh_ban = $conn->query($sql_kenh_ban)->fetch_assoc();
$dt_taiquan = $kq_kenh_ban['dt_taiquan'] ?? 0; $sd_taiquan = $kq_kenh_ban['sd_taiquan'] ?? 0;
$dt_mangve = $kq_kenh_ban['dt_mangve'] ?? 0; $sd_mangve = $kq_kenh_ban['sd_mangve'] ?? 0;

$sql_flash_sale = "SELECT SUM((m.gia - c.gia_ban) * c.so_luong) as tro_gia FROM chi_tiet_don_hang c 
                   JOIN don_hang d ON c.don_hang_id = d.id JOIN mon_an m ON c.mon_an_id = m.id 
                   WHERE d.ngay_dat LIKE '$ngay_chon%' AND d.trang_thai = 'hoan_thanh' AND m.gia > c.gia_ban";
$tro_gia_flash_sale = $conn->query($sql_flash_sale)->fetch_assoc()['tro_gia'] ?? 0;
$so_qua_tang = $conn->query("SELECT COUNT(id) as so_qua FROM don_hang WHERE ngay_dat LIKE '$ngay_chon%' AND trang_thai = 'hoan_thanh' AND ghi_chu LIKE '%[QUÀ VOUCHER:%'")->fetch_assoc()['so_qua'];

// ========================================================
// 2. MÓN BÁN CHẠY NHẤT (ĐÃ BỔ SUNG LỌC FLASH SALE)
// ========================================================
// Thêm điều kiện: IF(m.gia > c.gia_ban, 1, 0) as is_flash_sale để nhận diện món đó bán giá gốc hay giá Sale
$sql_mon = "SELECT m.ten_mon, SUM(c.so_luong) as tong_ban, 
                   IF(d.ghi_chu LIKE '%[ĂN TẠI QUÁN%', 0, 1) as is_takeaway,
                   IF(m.gia > c.gia_ban, 1, 0) as is_flash_sale
            FROM chi_tiet_don_hang c 
            JOIN don_hang d ON c.don_hang_id = d.id 
            JOIN mon_an m ON c.mon_an_id = m.id 
            WHERE d.ngay_dat LIKE '$ngay_chon%' AND d.trang_thai = 'hoan_thanh' 
            GROUP BY c.mon_an_id, is_takeaway, is_flash_sale 
            ORDER BY tong_ban DESC LIMIT 15";
$mon_hot = $conn->query($sql_mon);
?>

<div class="report-header-ui mt-2">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="fas fa-history text-success me-2"></i>Lịch Sử Kết Ca</h4>
            <p class="text-muted small">Quản lý dòng tiền và in lại báo cáo các ngày trước.</p>
        </div>
        <button class="btn btn-dark fw-bold rounded-pill px-4 shadow-sm" onclick="window.print()">
            <i class="fas fa-print me-2"></i> IN BÁO CÁO CUỐI CA
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-2 bg-light">
            <div class="d-flex gap-2 overflow-auto py-1 px-1" style="white-space: nowrap;">
                <?php for($i = 0; $i < 7; $i++): 
                    $date_btn = date('Y-m-d', strtotime("-$i days"));
                    $day_name = ($i == 0) ? "Hôm nay" : (($i == 1) ? "Hôm qua" : date('d/m', strtotime($date_btn)));
                    $active_class = ($date_btn == $ngay_chon) ? 'btn-success shadow' : 'btn-outline-secondary';
                ?>
                    <a href="dashboard.php?page=bao_cao&ngay=<?= $date_btn ?>" class="btn <?= $active_class ?> rounded-pill fw-bold px-3"><?= $day_name ?></a>
                <?php endfor; ?>
                
                <form action="dashboard.php" method="GET" class="ms-auto d-flex gap-1">
                    <input type="hidden" name="page" value="bao_cao">
                    <input type="date" name="ngay" value="<?= $ngay_chon ?>" class="form-control form-control-sm rounded-pill border-secondary px-3">
                    <button type="submit" class="btn btn-warning btn-sm rounded-pill fw-bold px-3">Lọc</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- VÙNG IN BÁO CÁO CHUẨN A4 -->
<!-- ======================================================== -->
<div id="print-area">
    
    <div class="print-only text-center mb-4">
        <h2 style="font-weight: 800; font-size: 24px; color: #000;">PEPPER RESTAURANT</h2>
        <h4 style="font-weight: bold; font-size: 18px; color: #333; text-decoration: underline;">BÁO CÁO DOANH THU CUỐI CA</h4>
        <p style="margin: 5px 0;">Ngày chốt ca: <b><?= $ngay_hien_thi ?></b></p>
        <p style="margin: 5px 0;">Người lập: <b><?= $_SESSION['ho_ten'] ?></b></p>
    </div>

    <!-- KHỐI ĐEN TỔNG THU -->
    <div class="card border-0 shadow-sm rounded-4 bg-dark text-white mb-4 print-card-dark">
        <div class="card-body p-4 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="text-warning fw-bold text-uppercase mb-1"><i class="fas fa-coins me-2"></i>TỔNG THỰC THU TRONG NGÀY</h6>
                <h1 class="fw-bold mb-0 display-5" style="color: #fff;"><?= number_format($thuc_thu, 0, ',', '.') ?>đ</h1>
            </div>
            <div class="text-end">
                <h6 class="text-light opacity-75 fw-bold text-uppercase mb-1">TỔNG SỐ ĐƠN</h6>
                <h2 class="fw-bold mb-0" style="color: #fff;"><?= $tong_so_don ?> <span class="fs-5 fw-normal">Đơn</span></h2>
            </div>
        </div>
    </div>

    <!-- KHỐI CHI TIẾT TÀI CHÍNH -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white print-card">
        <div class="card-body p-4">
            <div class="row g-4 print-row">
                <div class="col-6 print-col-6 border-end-md">
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-file-invoice-dollar text-primary me-2"></i> KẾT TOÁN DÒNG TIỀN</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted fw-bold">Tổng doanh thu gộp (Tạm tính):</span>
                        <span class="fw-bold text-dark"><?= number_format($doanh_thu_gop, 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span><i class="fas fa-crown me-2"></i>Trợ giá hạng thành viên (VIP):</span>
                        <span class="fw-bold">- <?= number_format($tong_vip, 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-danger">
                        <span><i class="fas fa-ticket-alt me-2"></i>Trợ giá Voucher khuyến mãi:</span>
                        <span class="fw-bold">- <?= number_format($tong_voucher, 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between pt-2 mt-2 border-top border-secondary border-opacity-25 fs-5 fw-bold text-primary">
                        <span>THỰC THU TRONG KÉT:</span>
                        <span><?= number_format($thuc_thu, 0, ',', '.') ?>đ</span>
                    </div>
                </div>
                <div class="col-6 print-col-6 ps-md-4 mt-0">
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-bullhorn text-danger me-2"></i> HIỆU QUẢ MARKETING & BÁN HÀNG</h6>
                    <div class="d-flex justify-content-between mb-3 bg-danger bg-opacity-10 p-2 rounded-3 text-danger border border-danger border-opacity-25">
                        <span class="fw-bold"><i class="fas fa-bolt me-2"></i>Tiền vốn trợ giá Flash Sale:</span>
                        <span class="fw-bold"><?= number_format($tro_gia_flash_sale, 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 bg-success bg-opacity-10 p-2 rounded-3 text-success border border-success border-opacity-25">
                        <span class="fw-bold"><i class="fas fa-gift me-2"></i>Số phần quà đã tặng khách:</span>
                        <span class="fw-bold"><?= $so_qua_tang ?> Phần</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KHỐI TẠI QUÁN / MANG VỀ -->
    <div class="row g-4 mb-4 print-row">
        <div class="col-6 print-col-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 border-start border-danger border-5 print-card">
                <div class="card-body p-4 text-center">
                    <h6 class="text-danger fw-bold text-uppercase mb-3"><i class="fas fa-store me-2"></i>Doanh thu Ăn Tại Quán</h6>
                    <h2 class="fw-bold text-dark mb-2"><?= number_format($dt_taiquan, 0, ',', '.') ?>đ</h2>
                    <p class="text-muted mb-0 fw-bold"><i class="fas fa-receipt me-1"></i> <?= $sd_taiquan ?> Đơn hàng</p>
                </div>
            </div>
        </div>
        <div class="col-6 print-col-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 border-start border-warning border-5 print-card">
                <div class="card-body p-4 text-center">
                    <h6 class="text-warning fw-bold text-uppercase mb-3"><i class="fas fa-shopping-bag me-2 text-dark"></i>Doanh thu Mang Về</h6>
                    <h2 class="fw-bold text-dark mb-2"><?= number_format($dt_mangve, 0, ',', '.') ?>đ</h2>
                    <p class="text-muted mb-0 fw-bold"><i class="fas fa-receipt me-1"></i> <?= $sd_mangve ?> Đơn hàng</p>
                </div>
            </div>
        </div>
    </div>

    <!-- BẢNG MÓN BÁN CHẠY NHẤT -->
    <div class="card border-0 shadow-sm rounded-4 print-card">
        <div class="card-header bg-white border-bottom pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-fire text-danger me-2"></i> THỐNG KÊ MÓN BÁN RA THEO LOẠI</h6>
            <span class="badge bg-secondary">Hủy: <?= $so_don_huy ?> Đơn</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 print-table">
                <thead class="table-light">
                    <tr><th class="ps-4">Tên Món Ăn</th><th class="text-end pe-4">Số Lượng Bán Ra</th></tr>
                </thead>
                <tbody>
                    <?php if($mon_hot && $mon_hot->num_rows > 0): while($m = $mon_hot->fetch_assoc()): 
                        $ten_mon_hien_thi = $m['ten_mon'];
                        
                        // IN CÁI NHÃN FLASH SALE ĐỎ CHÓT
                        if ($m['is_flash_sale'] == 1) {
                            $ten_mon_hien_thi .= ' <span class="badge bg-danger rounded-pill ms-2" style="font-size:0.6rem;"><i class="fas fa-bolt text-warning"></i> Flash Sale</span>';
                        }
                        
                        // IN NHÃN MANG VỀ HAY TẠI QUÁN
                        if ($m['is_takeaway'] == 1) {
                            $ten_mon_hien_thi .= ' <span class="badge bg-warning text-dark ms-1" style="font-size:0.6rem;">(TA) - Mang về</span>';
                        } else {
                            $ten_mon_hien_thi .= ' <span class="badge bg-white text-danger border border-danger ms-1" style="font-size:0.6rem;">Tại quán</span>';
                        }
                    ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark fs-6"><?= $ten_mon_hien_thi ?></td>
                        <td class="text-end pe-4 fw-bold text-success fs-5"><?= $m['tong_ban'] ?> <span class="fs-6 fw-normal text-muted">phần</span></td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="2" class="text-center py-5 text-muted">Chưa có dữ liệu bán hàng cho ngày này.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
   <!-- PHẦN CHỮ KÝ CHUẨN KẾ TOÁN (ĐÃ SỬA CLASS) -->
    <div class="print-only print-signature-row px-3">
        <div class="text-center" style="width: 45%;">
            <p class="fw-bold mb-5 pb-4">Người Nộp Tiền (Thu Ngân)</p>
            <b class="text-uppercase text-dark mt-5 d-block"><?= $_SESSION['ho_ten'] ?></b>
        </div>
        <div class="text-center" style="width: 45%;">
            <p class="fw-bold mb-5 pb-4">Người Nhận Tiền (Quản Lý)</p>
            <p class="text-dark mt-5 d-block">...........................................</p>
        </div>
    </div>
</div> <!-- Hết #print-area -->

<!-- ======================================================== -->
<!-- CSS ÉP TRÌNH DUYỆT IN BẢN ĐẸP 100% (CĂN GIỮA TUYỆT ĐỐI) -->
<!-- ======================================================== -->
<style>
.print-only { display: none; }
.border-end-md { border-right: 1px dashed #ccc; }

@media (max-width: 768px) { 
    .border-end-md { border-right: none; border-bottom: 1px solid #dee2e6; padding-bottom: 1rem; margin-bottom: 1rem; } 
}

@media print {
    /* 1. KHAI BÁO KHỔ GIẤY A4 VÀ LỀ CHUẨN KẾ TOÁN */
    @page { 
        size: A4 portrait; 
        margin: 15mm auto !important; 
    }
    
    body { 
        background-color: #fff !important; 
        margin: 0 !important; 
        padding: 0 !important; 
    }
    
    /* 2. ẨN TẤT CẢ UI ADMIN THỪA THÃI */
    .sidebar, .topbar, .report-header-ui { 
        display: none !important; 
    }
    
    /* 3. ĐÂY LÀ KHÚC CHỮA BỆNH LỆCH FORM: ÉP QUÊN CÁI LỀ 250PX CỦA ADMIN */
    .main-wrapper, .content-area, .main-content {
        margin-left: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }

    /* 4. CĂN GIỮA VÙNG IN VÀO CHÍNH GIỮA TỜ A4 */
    #print-area { 
        display: block !important; 
        width: 100% !important; 
        margin: 0 auto !important; 
        padding: 0 !important; 
    }
    .print-only { display: block !important; }
    
    /* 5. ÉP CHIA CỘT FLEXBOX TRÊN TRÌNH DUYỆT IN (CHỐNG BỂ KHUNG) */
    .print-row { 
        display: flex !important; 
        flex-direction: row !important;
        flex-wrap: nowrap !important; 
        width: 100% !important; 
        gap: 2% !important; /* Tạo khoảng trống giữa 2 cột */
    }
    .print-col-6 { 
        width: 49% !important; 
        flex: 0 0 49% !important; 
        max-width: 49% !important; 
    }
    
    .border-end-md { border-right: 1px dashed #ccc !important; padding-right: 15px !important; }

    /* 6. GIỮ MÀU NỀN ĐEN/ĐỎ CHUẨN XÁC */
    * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    
    .print-card { 
        border: 1px solid #ddd !important; 
        box-shadow: none !important; 
        margin-bottom: 20px !important; 
        break-inside: avoid; /* Chống cắt ngang thẻ khi qua trang mới */
    }
    .print-card-dark { 
        background-color: #1f2328 !important; 
        color: #fff !important; 
        border-radius: 8px !important; 
    }
    .print-table th, .print-table td { 
        border-bottom: 1px solid #ddd !important; 
        padding: 10px !important; 
    }
    
    /* 7. DÀN HÀNG CHỮ KÝ ĐỀU 2 BÊN */
    .print-signature-row {
        display: flex !important;
        justify-content: space-around !important;
        width: 100% !important;
        margin-top: 50px !important;
    }
}
</style>