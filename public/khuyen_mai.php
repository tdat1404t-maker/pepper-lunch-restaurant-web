<?php
ob_start();
session_start();
require_once '../config/database.php';

// ========================================================
// [AJAX] XỬ LÝ LƯU VOUCHER KHI QUAY TRÚNG THƯỞNG
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'luu_voucher') {
    $user_id_ajax = (int)$_SESSION['user_id'];
    $ten_phan_thuong = $conn->real_escape_string($_POST['ten_thuong']);
    
    $ma_code_random = 'VQ-' . strtoupper(substr(md5(time() . rand(0,999)), 0, 5));
    
    $gia_tri = 0;
    if (strpos($ten_phan_thuong, '50K') !== false) { $gia_tri = 50000; } 
    elseif (strpos($ten_phan_thuong, '10%') !== false) { $gia_tri = 10; } 
    elseif (strpos($ten_phan_thuong, '5%') !== false) { $gia_tri = 5; }
    
    $mo_ta = "Trúng Vòng Quay: " . $ten_phan_thuong;
    $ngay_het_han = date('Y-m-d', strtotime('+30 days'));
    
    $sql_insert = "INSERT INTO ma_khuyen_mai (tai_khoan_id, ma_code, gia_tri, mo_ta, ngay_het_han, trang_thai) 
                   VALUES ($user_id_ajax, '$ma_code_random', $gia_tri, '$mo_ta', '$ngay_het_han', 0)";
                   
    if ($conn->query($sql_insert)) {
        echo json_encode(['status' => 'success', 'ma_code' => $ma_code_random]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Lỗi SQL: ' . $conn->error]);
    }
    exit; 
}

// ========================================================
// 1. KIỂM TRA ĐĂNG NHẬP
// ========================================================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit;
}
$user_id = (int)$_SESSION['user_id'];

// ========================================================
// 2. LẤY DỮ LIỆU TÀI KHOẢN & TỰ ĐỘNG THĂNG HẠNG
// ========================================================
$sql_user = "SELECT * FROM tai_khoan WHERE id = $user_id";
$result_user = $conn->query($sql_user);

if ($result_user && $result_user->num_rows > 0) {
    $thong_tin_kh = $result_user->fetch_assoc();
} else {
    session_destroy(); session_start();
    $_SESSION['loi'] = "Tài khoản không tồn tại. Vui lòng đăng nhập lại!";
    header("Location: login.php"); exit;
}

$diem = isset($thong_tin_kh['tong_diem']) ? (int)$thong_tin_kh['tong_diem'] : 0;
$hang_hien_tai = isset($thong_tin_kh['hang_thanh_vien']) ? $thong_tin_kh['hang_thanh_vien'] : 'Đồng';

$phan_tram = 0; $diem_muc_tieu = 10; $hang_tiep_theo = 'Bạc';
if ($diem < 10) {
    $hang = 'Đồng'; $hang_tiep_theo = 'Bạc'; $diem_muc_tieu = 10; $phan_tram = ($diem / 10) * 100;
} elseif ($diem >= 10 && $diem < 30) {
    $hang = 'Bạc'; $hang_tiep_theo = 'Vàng'; $diem_muc_tieu = 30; $phan_tram = (($diem - 10) / 20) * 100;
} elseif ($diem >= 30 && $diem < 100) {
    $hang = 'Vàng'; $hang_tiep_theo = 'Kim Cương'; $diem_muc_tieu = 100; $phan_tram = (($diem - 30) / 70) * 100;
} else {
    $hang = 'Kim Cương'; $hang_tiep_theo = 'MAX'; $diem_muc_tieu = 'MAX'; $phan_tram = 100;
}

if ($hang_hien_tai !== $hang) {
    $conn->query("UPDATE tai_khoan SET hang_thanh_vien = '$hang' WHERE id = $user_id");
}

// ========================================================
// 3. LẤY DỮ LIỆU FLASH SALE VÀ TÌM THỜI GIAN KẾT THÚC
// ========================================================
$sql_flash = "SELECT f.*, m.ten_mon, m.hinh_anh, m.gia as gia_goc 
              FROM flash_sales f 
              JOIN mon_an m ON f.mon_an_id = m.id 
              WHERE f.trang_thai = 1 
              AND NOW() BETWEEN f.thoi_gian_bat_dau AND f.thoi_gian_ket_thuc 
              AND (f.so_luong_gioi_han - f.da_ban) > 0";
$flash_sales = $conn->query($sql_flash);

// Đưa dữ liệu ra mảng để tính giờ trước khi render HTML
$flash_data = [];
$time_ket_thuc_som_nhat = 0;

if($flash_sales && $flash_sales->num_rows > 0) {
    while($row = $flash_sales->fetch_assoc()) {
        $flash_data[] = $row;
        $t = strtotime($row['thoi_gian_ket_thuc']);
        if ($time_ket_thuc_som_nhat == 0 || $t < $time_ket_thuc_som_nhat) {
            $time_ket_thuc_som_nhat = $t;
        }
    }
}
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>
<link rel="stylesheet" href="css/style.css">

<div class="menu-hero" style="background: url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; height: 350px;">
    <div class="position-relative text-center text-white z-1 px-3 w-100 d-flex flex-column justify-content-center h-100" style="background: rgba(0,0,0,0.4);">
        <h1 class="display-3 fw-bold text-warning mb-3"><i class="fas fa-gift me-2"></i>Trạm Ưu Đãi</h1>
        <p class="fs-4 lead mb-0">Quay Số - Tích Điểm - Săn Flash Sale</p>
    </div>
</div>

<main class="container position-relative mb-5" style="min-height: 60vh; margin-top: -50px; z-index: 10;">
    
    <ul class="nav nav-pills nav-justified mb-5 shadow rounded-pill p-2 bg-white border" id="promoTabs" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active rounded-pill fw-bold fs-5 py-3" id="wheel-tab" data-bs-toggle="tab" data-bs-target="#wheel" type="button"><i class="fas fa-dharmachakra fa-spin-hover me-2"></i> Vòng Quay</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link rounded-pill fw-bold fs-5 py-3" id="loyalty-tab" data-bs-toggle="tab" data-bs-target="#loyalty" type="button"><i class="fas fa-crown text-warning me-2"></i> Tích Điểm</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link rounded-pill fw-bold fs-5 py-3" id="flash-tab" data-bs-toggle="tab" data-bs-target="#flash" type="button"><i class="fas fa-bolt text-danger me-2"></i> Flash Sale</button></li>
    </ul>

    <div class="tab-content" id="promoTabsContent">
        
        <!-- TAB 1: VÒNG QUAY -->
        <div class="tab-pane fade show active" id="wheel" role="tabpanel">
            <div class="row align-items-center bg-white p-5 rounded-4 shadow-sm border">
                <div class="col-lg-6 text-center position-relative mb-5 mb-lg-0">
                    <div class="wheel-pointer"></div>
                    <div class="wheel-container shadow-lg" id="luckyWheel">
                        <div class="wheel-segment" style="--i:1; --clr:#dc3545;"><span>GIẢM 50K</span></div>
                        <div class="wheel-segment" style="--i:2; --clr:#fd7e14;"><span>TẶNG PEPSI</span></div>
                        <div class="wheel-segment" style="--i:3; --clr:#ffc107;"><span>GIẢM 10%</span></div>
                        <div class="wheel-segment" style="--i:4; --clr:#198754;"><span>CHÚC MAY MẮN</span></div>
                        <div class="wheel-segment" style="--i:5; --clr:#0dcaf0;"><span>SALAD TƯƠI</span></div>
                        <div class="wheel-segment" style="--i:6; --clr:#6f42c1;"><span>GIẢM 5%</span></div>
                    </div>
                    <button class="btn btn-danger rounded-circle fw-bold shadow-lg border border-4 border-white wheel-spin-btn" id="btnSpin" onclick="spinWheel()">QUAY</button>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h2 class="fw-bold text-dark mb-4">Thử Vận May Mỗi Ngày! 🎰</h2>
                    <p class="fs-5 text-muted mb-4">Chào <b><?= htmlspecialchars($thong_tin_kh['ho_ten'] ?? 'Boss') ?></b>, bạn có <strong id="spinCount" class="text-danger fs-3">1</strong> lượt quay miễn phí hôm nay.</p>
                    <ul class="list-unstyled lh-lg fs-5 text-secondary">
                        <li><i class="fas fa-check-circle text-success me-2"></i> Voucher tự động lưu vào túi đồ.</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Mã áp dụng ngay cho đơn hàng.</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Làm mới vào 00:00 mỗi ngày.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- TAB 2: TÍCH ĐIỂM -->
        <div class="tab-pane fade" id="loyalty" role="tabpanel">
            <!-- Giữ nguyên code tích điểm của Boss -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-5">
                <div class="text-center mb-5"><h2 class="fw-bold text-dark">Thẻ Thành Viên Pepper</h2><p class="text-muted fs-5">Mỗi 100.000đ = 1 Điểm</p></div>
                <div class="row align-items-center mb-5">
                    <div class="col-md-4 text-center">
                        <div class="bg-light rounded-circle d-inline-flex justify-content-center align-items-center shadow-inner mb-3" style="width: 150px; height: 150px;"><h1 class="display-4 fw-bold text-warning mb-0"><?= $diem ?></h1></div>
                        <h5 class="fw-bold">Điểm Tích Lũy</h5>
                    </div>
                    <div class="col-md-8">
                        <div class="d-flex justify-content-between mb-2 fw-bold fs-5"><span class="text-secondary">Hạng hiện tại: <span class="text-dark"><?= $hang ?></span></span><span class="text-warning"><i class="fas fa-crown me-1"></i> Lên hạng <?= $hang_tiep_theo ?> (<?= $diem ?>/<?= $diem_muc_tieu ?>)</span></div>
                        <div class="progress" style="height: 25px; border-radius: 20px; background-color: #e9ecef;"><div class="progress-bar progress-bar-striped progress-bar-animated bg-warning text-dark fw-bold" style="width: <?= $phan_tram ?>%;"><?= round($phan_tram) ?>%</div></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: FLASH SALE ĐÃ FIX LỖI -->
        <div class="tab-pane fade" id="flash" role="tabpanel">
            <?php if(count($flash_data) > 0): ?>
                
                <!-- KHỐI TIÊU ĐỀ FLASH SALE CHUẨN XÁC -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center border-bottom pb-3 mb-4 bg-white p-3 rounded shadow-sm gap-3">
                    <h2 class="fw-bold text-danger mb-0 d-flex align-items-center">
                        <i class="fas fa-bolt flash-pulse me-2"></i> GIỜ VÀNG GIÁ SỐC
                    </h2>
                    
                    <div class="flash-sale-header-box">
                        <div class="flash-sale-timer-wrapper">
                            <span class="flash-sale-timer-text text-white">
                                <i class="fas fa-clock text-warning flash-pulse me-1"></i> KẾT THÚC SAU:
                            </span>
                            <!-- ĐÂY LÀ ĐỒNG HỒ SẼ CHẠY (Có class flash-timer và thuộc tính data-endtime) -->
                            <span class="text-warning fw-bold fs-4 flash-timer" 
                                  data-endtime="<?= $time_ket_thuc_som_nhat * 1000 ?>" 
                                  style="font-family: monospace;">Đang tính...</span>
                        </div>
                    </div>
                </div>

                <!-- HIỂN THỊ MÓN ĂN -->
                <div class="row g-4">
                    <?php foreach($flash_data as $fs): 
                        $img = !empty($fs['hinh_anh']) ? "/pepper/public/uploads/mon_an/" . $fs['hinh_anh'] : "https://via.placeholder.com/400x300";
                        $con_lai = $fs['so_luong_gioi_han'] - $fs['da_ban'];
                        
                        // FIX LỖI GIA_GIAM -> GIA_SALE
                        $phan_tram_sale = round((($fs['gia_goc'] - $fs['gia_sale']) / $fs['gia_goc']) * 100);
                        $phan_tram_tien_do = ($fs['da_ban'] / $fs['so_luong_gioi_han']) * 100;
                    ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-danger border-2 shadow rounded-4 overflow-hidden h-100 food-card">
                                <div class="position-relative">
                                    <img src="<?= $img ?>" class="card-img-top object-fit-cover" style="height: 200px;">
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-danger fs-5 px-3 py-2 rounded-pill shadow-lg border border-white">-<?= $phan_tram_sale ?>%</span>
                                    </div>
                                </div>
                                <div class="card-body text-center p-4 bg-white">
                                    <h5 class="fw-bold text-dark text-truncate mb-2"><?= $fs['ten_mon'] ?></h5>
                                    <div class="d-flex justify-content-center align-items-baseline mb-3">
                                        <span class="text-muted text-decoration-line-through me-2 fs-6"><?= number_format($fs['gia_goc'], 0, ',', '.') ?>đ</span>
                                        <span class="text-danger fw-bold display-6 mb-0 lh-1"><?= number_format($fs['gia_sale'], 0, ',', '.') ?>đ</span>
                                    </div>
                                    <div class="progress mb-2 rounded-pill shadow-sm" style="height: 12px; background-color: #ffd6d6;">
                                        <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated" style="width: <?= $phan_tram_tien_do ?>%"></div>
                                    </div>
                                    <p class="small fw-bold text-danger mb-3"><i class="fas fa-fire me-1"></i> Chỉ còn <?= $con_lai ?> suất!</p>
                                    
                                    <form action="add_to_cart.php" method="POST">
                                        <input type="hidden" name="id_mon" value="<?= $fs['mon_an_id'] ?>">
                                        <input type="hidden" name="gia_khuyen_mai" value="<?= $fs['gia_sale'] ?>">
                                        <button type="submit" class="btn btn-warning w-100 fw-bold rounded-pill text-dark shadow-sm py-2 fs-5 btn-add-cart">
                                            <i class="fas fa-shopping-bag me-1"></i> CHỘP NGAY
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>
                <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm border">
                    <img src="https://cdn-icons-png.flaticon.com/512/3594/3594132.png" width="100" class="opacity-50 mb-3">
                    <h4 class="text-muted fw-bold">Hiện chưa có khung giờ Flash Sale nào!</h4>
                    <p class="text-muted">Quý khách vui lòng quay lại sau nhé.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>

<div class="mt-5 bg-white p-4 rounded-4 shadow-sm border">
    <h4 class="fw-bold mb-4"><i class="fas fa-ticket-alt text-warning me-2"></i>Voucher của bạn</h4>
    <div class="row g-3" id="khu_vuc_voucher">
        <?php
        $sql_my_vouchers = "SELECT * FROM ma_khuyen_mai WHERE tai_khoan_id = $user_id AND trang_thai = 0";
        $res_vouchers = $conn->query($sql_my_vouchers);
        if ($res_vouchers->num_rows > 0):
            while($v = $res_vouchers->fetch_assoc()): ?>
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center bg-light">
                        <div>
                            <span class="badge bg-danger mb-1">Mã: <?= $v['ma_code'] ?></span>
                            <?php $hien_thi_gia = (strpos($v['mo_ta'], '%') !== false) ? $v['gia_tri'].'%' : number_format($v['gia_tri']).'đ'; ?>
                            <h6 class="mb-0 fw-bold">Giảm <?= $hien_thi_gia ?></h6>
                            <small class="text-muted">Hết hạn: <?= date('d/m/Y', strtotime($v['ngay_het_han'])) ?></small>
                        </div>
                        <button class="btn btn-sm btn-outline-dark fw-bold rounded-pill" onclick="copyCode('<?= $v['ma_code'] ?>')">SAO CHÉP</button>
                    </div>
                </div>
            <?php endwhile; else: ?>
            <p class="text-muted small ms-2">Bạn chưa có voucher nào. Hãy tham gia vòng quay nhé!</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function copyCode(text) {
    navigator.clipboard.writeText(text);
    Swal.fire({ icon: 'success', title: 'Đã sao chép!', text: 'Dán mã này vào trang thanh toán nhé Boss!', timer: 1500, showConfirmButton: false });
}

// =======================================================
// JS: GỘP TẤT CẢ LOGIC (CHUYỂN TAB, VÒNG QUAY, ĐỒNG HỒ)
// =======================================================
document.addEventListener("DOMContentLoaded", function() {
    
    // 1. CHUYỂN TAB THEO URL (?tab=flash)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('tab') === 'flash') {
        var flashTabButton = document.getElementById('flash-tab');
        if (flashTabButton) {
            new bootstrap.Tab(flashTabButton).show();
            setTimeout(() => { document.getElementById('promoTabs').scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 300);
        }
    }

    // 2. KÍCH HOẠT ĐỒNG HỒ ĐẾM NGƯỢC FLASH SALE THỜI GIAN THỰC (ĐÃ CHUẨN HÓA MÚI GIỜ)
function startFlashSaleTimer() {
    const timers = document.querySelectorAll('.flash-timer');
    if (timers.length === 0) return;

    // Lấy thời gian từ HTML
    const endTimeStr = timers[0].getAttribute('data-endtime');
    const countDownDate = parseInt(endTimeStr);

    if (isNaN(countDownDate) || countDownDate <= 0) {
        timers.forEach(t => t.innerHTML = "ĐÃ KẾT THÚC");
        return;
    }

    setInterval(function() {
        var now = new Date().getTime(); // Lấy giờ chuẩn trên máy khách
        var distance = countDownDate - now;

        if (distance < 0) {
            timers.forEach(t => t.innerHTML = "ĐÃ KẾT THÚC");
            setTimeout(() => window.location.reload(), 2000);
            return;
        }

        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        hours = hours < 10 ? "0" + hours : hours;
        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        let timeStr = days > 0 ? `${days} ngày ${hours}:${minutes}:${seconds}` : `${hours}:${minutes}:${seconds}`;
        timers.forEach(t => t.innerHTML = timeStr);
    }, 1000);
}
startFlashSaleTimer();
});

// 3. VÒNG QUAY MAY MẮN
let canSpin = true;
const prizes = [ { name: 'GIẢM 50K', angle: 30 }, { name: 'GIẢM 5%', angle: 90 }, { name: 'SALAD TƯƠI', angle: 150 }, { name: 'CHÚC MAY MẮN', angle: 210 }, { name: 'GIẢM 10%', angle: 270 }, { name: 'TẶNG PEPSI', angle: 330 } ];

function spinWheel() {
    if(!canSpin) { Swal.fire('Opps!', 'Hôm nay bạn đã quay rồi.', 'warning'); return; }
    canSpin = false;
    const wheel = document.getElementById('luckyWheel');
    const selectedPrize = prizes[Math.floor(Math.random() * prizes.length)];
    wheel.style.transform = `rotate(${((Math.floor(Math.random() * 5) + 5) * 360) + selectedPrize.angle}deg)`;
    
    setTimeout(() => {
        if(selectedPrize.name === 'CHÚC MAY MẮN') {
            Swal.fire({ icon: 'info', title: 'Tiếc quá!', text: 'Chúc Boss may mắn lần sau!', confirmButtonColor: '#ffc107' });
        } else {
            let formData = new FormData(); formData.append('action', 'luu_voucher'); formData.append('ten_thuong', selectedPrize.name);
            fetch('khuyen_mai.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'BINGOOO!', html: `Trúng: <b>${selectedPrize.name}</b><br>Mã: <b>${data.ma_code}</b>` });
                    setTimeout(() => window.location.reload(), 2000);
                }
            });
        }
    }, 4200);
}
</script>
<?php ob_end_flush(); ?>