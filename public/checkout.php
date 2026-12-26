</br>
</br>
<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config/database.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: menu.php"); exit;
}

$tong_tien_goc = 0;
foreach($_SESSION['cart'] as $item) {
    $tong_tien_goc += ($item['gia'] * $item['so_luong']);
}

$user_id_thanhtoan = $_SESSION['user_id'];
$query_hang = $conn->query("SELECT hang_thanh_vien FROM tai_khoan WHERE id = $user_id_thanhtoan")->fetch_assoc();
$hang_khach_hang = $query_hang['hang_thanh_vien'];

$phan_tram_giam = 0;
if ($hang_khach_hang == 'Bạc') $phan_tram_giam = 5;
elseif ($hang_khach_hang == 'Vàng') $phan_tram_giam = 10;
elseif ($hang_khach_hang == 'Kim Cương') $phan_tram_giam = 15;

$so_tien_giam = ($tong_tien_goc * $phan_tram_giam) / 100;
$tong_tien = $tong_tien_goc - $so_tien_giam; 

// Reset Voucher nếu reload trang (Không phải POST)
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    unset($_SESSION['applied_voucher'], $_SESSION['discount_amount'], $_SESSION['gift_item']);
}

$hinh_thuc_mac_dinh = 'mang_ve'; 
$so_nguoi_mac_dinh = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hinh_thuc_an_gio_hang'])) {
    $hinh_thuc_mac_dinh = $_POST['hinh_thuc_an_gio_hang'];
    if (isset($_POST['so_nguoi_gio_hang'])) {
        $so_nguoi_mac_dinh = (int)$_POST['so_nguoi_gio_hang'];
    }
}

// XỬ LÝ LƯU DATABASE KHI BẤM ĐẶT HÀNG
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_xac_nhan'])) {
    $ten_khach = $conn->real_escape_string(trim($_POST['ten_khach']));
    $sdt = $conn->real_escape_string(trim($_POST['sdt']));
    $ghi_chu = $conn->real_escape_string(trim($_POST['ghi_chu']));
    $phuong_thuc = $_POST['phuong_thuc'];
    $hinh_thuc_an = $_POST['hinh_thuc_an_cuoi']; 
    
    $ma_don = 'DH-' . time() . rand(10, 99);
    $ghi_chu_cuoi_cung = $ghi_chu;
    $ten_ban_moi = '';

    // GẮN QUÀ TẶNG VÀO GHI CHÚ CHO BẾP
    if (isset($_SESSION['gift_item'])) {
        $qua_tang = $_SESSION['gift_item'];
        $ghi_chu_cuoi_cung .= " | [QUÀ VOUCHER: $qua_tang]";
    }

    $tien_giam = isset($_SESSION['discount_amount']) ? (int)$_SESSION['discount_amount'] : 0;
    $tong_thanh_toan = $tong_tien - $tien_giam; 
    if ($tong_thanh_toan < 0) $tong_thanh_toan = 0;

    // XỬ LÝ TÌM BÀN
    if ($hinh_thuc_an == 'tai_quan') {
        if (isset($_SESSION['id_ban_hien_tai']) && !empty($_SESSION['id_ban_hien_tai'])) {
            $id_ban_moi = (int)$_SESSION['id_ban_hien_tai'];
            $get_ban = $conn->query("SELECT ten_ban FROM ban_an WHERE id = $id_ban_moi")->fetch_assoc();
            if ($get_ban) {
                $ten_ban_moi = $get_ban['ten_ban'];
                $conn->query("UPDATE ban_an SET trang_thai = 2 WHERE id = $id_ban_moi");
                $ghi_chu_cuoi_cung = "[ĂN TẠI QUÁN - " . $ten_ban_moi . "] " . $ghi_chu_cuoi_cung;
            } else { $error = "Bàn bạn chọn không còn tồn tại!"; }
        } else {
            $so_nguoi = (int)$_POST['so_nguoi_cuoi'];
            $kq_ban = $conn->query("SELECT id, ten_ban FROM ban_an WHERE trang_thai = 0 AND so_cho >= $so_nguoi ORDER BY so_cho ASC, RAND() LIMIT 1");

            if ($kq_ban && $kq_ban->num_rows > 0) {
                $ban_duoc_chon = $kq_ban->fetch_assoc();
                $id_ban_moi = $ban_duoc_chon['id'];
                $ten_ban_moi = $ban_duoc_chon['ten_ban'];
                $conn->query("UPDATE ban_an SET trang_thai = 2 WHERE id = $id_ban_moi");
                $ghi_chu_cuoi_cung = "[ĂN TẠI QUÁN - " . $ten_ban_moi . "] " . $ghi_chu_cuoi_cung;
                $_SESSION['id_ban_hien_tai'] = $id_ban_moi;
            } else { $error = "Xin lỗi, hiện quán đã hết bàn trống cho $so_nguoi người."; }
        }
    } else {
        $ghi_chu_cuoi_cung = "[MUA MANG VỀ] " . $ghi_chu_cuoi_cung;
    }

    if (empty($error)) {
        $id_khach_dang_nhap = $_SESSION['user_id'];
        $tien_giam_vip = (int)$so_tien_giam; 
        $tien_giam_voucher = isset($_SESSION['discount_amount']) ? (int)$_SESSION['discount_amount'] : 0;
        $tong_thanh_toan_cuoi = $tong_tien_goc - $tien_giam_vip - $tien_giam_voucher;

        if ($tong_thanh_toan_cuoi < 0) $tong_thanh_toan_cuoi = 0;
        
        $sql_don = "INSERT INTO don_hang (tai_khoan_id, ma_don_hang, ten_khach_hang, so_dien_thoai, tong_tien, giam_gia_vip, giam_gia_voucher, phuong_thuc_thanh_toan, trang_thai, ghi_chu) 
                    VALUES ($id_khach_dang_nhap, '$ma_don', '$ten_khach', '$sdt', $tong_thanh_toan_cuoi, $tien_giam_vip, $tien_giam_voucher, '$phuong_thuc', 'cho_xac_nhan', '$ghi_chu_cuoi_cung')";
            
        if ($conn->query($sql_don)) {
            $id_don_hang = $conn->insert_id;
            foreach($_SESSION['cart'] as $id_mon => $item) {
                $sl = $item['so_luong']; $gia = $item['gia']; $thanh_tien = $sl * $gia;
                $conn->query("INSERT INTO chi_tiet_don_hang (don_hang_id, mon_an_id, so_luong, gia_ban, thanh_tien) VALUES ($id_don_hang, $id_mon, $sl, $gia, $thanh_tien)");
            }
            
            if (isset($_SESSION['applied_voucher'])) {
                $ma_xoa = $_SESSION['applied_voucher'];
                $conn->query("UPDATE ma_khuyen_mai SET trang_thai = 1 WHERE ma_code = '$ma_xoa'");
            }

            unset($_SESSION['cart'], $_SESSION['id_ban_hien_tai'], $_SESSION['applied_voucher'], $_SESSION['discount_amount'], $_SESSION['gift_item']);
            $_SESSION['thong_bao_cart'] = ($hinh_thuc_an == 'tai_quan') ? "ĐẶT BÀN THÀNH CÔNG! Vui lòng di chuyển đến $ten_ban_moi, bếp đang chuẩn bị món ạ!" : "ĐẶT MÓN THÀNH CÔNG! Bếp đang đóng gói phần mang về cho bạn.";
            header("Location: menu.php"); exit;
        } else {
            $error = "Lỗi hệ thống: " . $conn->error;
        }
    }
}

// LẤY DANH SÁCH VOUCHER CỦA KHÁCH
$my_vouchers = $conn->query("SELECT * FROM ma_khuyen_mai WHERE tai_khoan_id = $user_id_thanhtoan AND trang_thai = 0");
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>
<link rel="stylesheet" href="css/style.css">

<div class="container my-5" style="max-width: 850px;">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-clipboard-check text-warning me-2"></i> Xác nhận Đặt Món</h2>
        <p class="text-muted">Vui lòng điền thông tin để chúng tôi phục vụ bạn tốt nhất.</p>
    </div>

    <?php if($error): ?><div class="alert alert-danger shadow-sm fw-bold"><i class="fas fa-exclamation-triangle me-2"></i><?= $error ?></div><?php endif; ?>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold text-primary mb-0"><i class="fas fa-user-edit me-2"></i>Thông tin liên hệ</h5>
                </div>
                <div class="card-body p-4">
                    <form action="checkout.php" method="POST" id="formCheckout">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Họ và Tên <span class="text-danger">*</span></label>
                            <input type="text" name="ten_khach" class="form-control form-control-lg bg-light border-0" value="<?= isset($_SESSION['ho_ten']) ? $_SESSION['ho_ten'] : '' ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="sdt" class="form-control form-control-lg bg-light border-0" required>
                        </div>
                        
                        <div class="mb-4 bg-light p-3 rounded-3 border">
                            <label class="form-label fw-bold text-dark mb-3"><i class="fas fa-utensils text-warning me-2"></i>Hình thức phục vụ</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="hinh_thuc_an_cuoi" id="mang_ve" value="mang_ve" <?= ($hinh_thuc_mac_dinh == 'mang_ve') ? 'checked' : '' ?> onchange="toggleBan(this.value)">
                                    <label class="form-check-label fw-bold" for="mang_ve">🛒 Mua mang về</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="hinh_thuc_an_cuoi" id="tai_quan" value="tai_quan" <?= ($hinh_thuc_mac_dinh == 'tai_quan') ? 'checked' : '' ?> onchange="toggleBan(this.value)">
                                    <label class="form-check-label fw-bold" for="tai_quan">🍽️ Ăn tại quán</label>
                                </div>
                            </div>
                            
                            <div id="khu_vuc_so_nguoi" class="mt-3" style="display: <?= ($hinh_thuc_mac_dinh == 'tai_quan') ? 'block' : 'none' ?>; transition: 0.3s;">
                                <label class="form-label fw-bold text-danger small">Số lượng người đi cùng bạn:</label>
                                <input type="number" name="so_nguoi_cuoi" id="input_so_nguoi" class="form-control border-warning fw-bold fs-5 text-center" min="1" max="20" value="<?= $so_nguoi_mac_dinh ?>" <?= ($hinh_thuc_mac_dinh == 'tai_quan') ? 'required' : '' ?>>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Ghi chú cho Bếp (Tùy chọn)</label>
                            <textarea name="ghi_chu" class="form-control bg-light border-0" rows="2" placeholder="VD: Cho nhiều tương ớt..."></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Thanh toán</label>
                            <select name="phuong_thuc" class="form-select form-select-lg bg-light border-0">
                                <option value="tien_mat">💵 Tiền mặt / Tại quầy</option>
                                <option value="chuyen_khoan">💳 Chuyển khoản</option>
                            </select>
                        </div>

                        <button type="submit" name="btn_xac_nhan" class="btn btn-danger w-100 py-3 fw-bold rounded-pill shadow-sm fs-5">
                            GỬI YÊU CẦU ĐẶT MÓN <i class="fas fa-check-circle ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5 d-flex flex-column">
            
            <?php if(isset($_SESSION['user_id'])): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(145deg, #fff3cd, #ffecb3);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-ticket-alt text-danger me-2"></i>Mã giảm giá</h5>
                    <div class="input-group mb-2">
                        <input type="text" id="voucher_code" class="form-control rounded-start-pill ps-4 fw-bold text-uppercase" placeholder="Nhập mã của Boss...">
                        <button class="btn btn-dark rounded-end-pill px-4 fw-bold" type="button" onclick="applyVoucher()">ÁP DỤNG</button>
                    </div>
                    <div id="voucher_message" class="small fw-bold"></div>

                    <?php if($my_vouchers && $my_vouchers->num_rows > 0): ?>
                        <div class="mt-3 border-top border-warning pt-2">
                            <p class="small fw-bold text-muted mb-2">Voucher của bạn (Bấm để chọn):</p>
                            <div class="d-flex flex-wrap gap-2">
                                <?php while($v = $my_vouchers->fetch_assoc()): ?>
                                    <span class="badge border border-warning text-dark p-2 text-wrap text-start hover-zoom" style="cursor:pointer; max-width: 100%;" onclick="chonVoucherNhanh('<?= $v['ma_code'] ?>')">
                                        🎟️ <?= $v['ma_code'] ?> 
                                        <br>
                                        <?php
                                        $nhan_voucher = '';
                                        if ($v['gia_tri'] > 0) {
                                            if (strpos($v['mo_ta'], '%') !== false) {
                                                $nhan_voucher = '-' . $v['gia_tri'] . '%';
                                            } else {
                                                $nhan_voucher = '-' . number_format($v['gia_tri']) . 'đ';
                                            }
                                        } else {
                                            $nhan_voucher = '🎁 ' . str_replace('Trúng Vòng Quay: ', '', $v['mo_ta']);
                                        }
                                        ?>
                                        <small class="text-danger"><?= $nhan_voucher ?></small>
                                    </span>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-transparent border-bottom pt-4 pb-3 px-4">
                    <h4 class="fw-bold text-dark mb-0"><i class="fas fa-receipt text-warning me-2"></i>Tóm tắt hóa đơn</h4>
                </div>
                <div class="card-body p-4">
                    
                    <div style="max-height: 350px; overflow-y: auto;" class="mb-2 pe-2">
                        <?php 
                        $tam_tinh = 0; 
                        $tong_tien_goc_bang = 0; // Để tính tiết kiệm flash sale
                        
                        $uid = $_SESSION['user_id'];
                        $hang_vip = $conn->query("SELECT hang_thanh_vien FROM tai_khoan WHERE id = $uid")->fetch_assoc()['hang_thanh_vien'] ?? 'Đồng';
                        $phan_tram_vip = ($hang_vip=='Bạc')?5:(($hang_vip=='Vàng')?10:(($hang_vip=='Kim Cương')?15:0));

                        foreach($_SESSION['cart'] as $item): 
                            $is_sale = isset($item['is_flash_sale']) && $item['is_flash_sale'] == 1;
                            $gia_goc_cua_mon = isset($item['gia_goc']) ? $item['gia_goc'] : $item['gia'];
                            
                            $thanh_tien_mon = $item['gia'] * $item['so_luong'];
                            $tam_tinh += $thanh_tien_mon;
                            $tong_tien_goc_bang += ($gia_goc_cua_mon * $item['so_luong']);
                        ?>
                            <div class="d-flex justify-content-between mb-4">
                                <div>
                                    <div class="fw-bold text-dark fs-5 mb-1"><?= $item['ten_mon'] ?></div>
                                    <div class="d-flex align-items-center mt-2">
                                        <?php if($is_sale): ?> 
                                            <span class="badge bg-danger rounded-pill px-2 py-1 shadow-sm me-2" style="font-size: 0.75rem;"><i class="fas fa-bolt text-warning"></i> Flash Sale</span> 
                                        <?php endif; ?>
                                        <span class="text-dark fw-bold fs-6">x<?= $item['so_luong'] ?></span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <?php if($is_sale): ?>
                                        <del class="text-muted small d-block mb-1"><?= number_format($gia_goc_cua_mon * $item['so_luong'], 0, ',', '.') ?>đ</del>
                                    <?php endif; ?>
                                    <span class="text-danger fw-bold fs-4"><?= number_format($thanh_tien_mon, 0, ',', '.') ?>đ</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <hr class="border-secondary opacity-25 my-4">

                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-secondary fs-5 fw-bold">Tạm tính:</span>
                            <span class="text-dark fw-bold fs-3"><?= number_format($tam_tinh, 0, ',', '.') ?>đ</span>
                        </div>
                        
                        <?php 
                        $giam_gia_vip = ($tam_tinh * $phan_tram_vip) / 100;
                        if($giam_gia_vip > 0): 
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="text-success fs-6 fw-bold"><i class="fas fa-crown me-1"></i> Ưu đãi VIP (-<?= $phan_tram_vip ?>%):</span>
                            <span class="text-success fw-bold fs-5">- <?= number_format($giam_gia_vip, 0, ',', '.') ?>đ</span>
                        </div>
                        <?php endif; ?>

                        <?php 
                        $giam_gia_voucher = isset($_SESSION['discount_amount']) ? (int)$_SESSION['discount_amount'] : 0;
                        $qua_tang_vong_quay = isset($_SESSION['gift_item']) ? $_SESSION['gift_item'] : '';
                        $hien_thi_voucher = ($giam_gia_voucher > 0 || $qua_tang_vong_quay != '') ? 'flex' : 'none';
                        ?>
                        <div class="justify-content-between align-items-center mb-4" id="discount_row" style="display: <?= $hien_thi_voucher ?> !important;">
                            <?php if($qua_tang_vong_quay != ''): ?>
                                <span class="text-success fs-6 fw-bold"><i class="fas fa-gift me-1"></i> Quà tặng vòng quay:</span>
                                <span class="text-success fw-bold fs-5"><?= $qua_tang_vong_quay ?></span>
                            <?php elseif($giam_gia_voucher > 0): ?>
                                <span class="text-danger fs-6 fw-bold"><i class="fas fa-ticket-alt me-1"></i> Mã khuyến mãi:</span>
                                <span class="text-danger fw-bold fs-5">- <?= number_format($giam_gia_voucher, 0, ',', '.') ?>đ</span>
                            <?php endif; ?>
                        </div>
                        
                        <?php 
                        $so_tien_tiet_kiem = $tong_tien_goc_bang - $tam_tinh;
                        if($so_tien_tiet_kiem > 0): 
                        ?>
                        <div class="bg-success bg-opacity-10 border border-success border-opacity-25 rounded-4 p-3 text-center mb-4 shadow-sm">
                            <span class="text-success fw-bold fs-6"><i class="fas fa-piggy-bank me-1"></i> Giờ vàng Flash Sale giúp bạn tiết kiệm: <?= number_format($so_tien_tiet_kiem, 0, ',', '.') ?>đ</span>
                        </div>
                        <?php endif; ?>

                        <?php 
                        $thanh_tien_cuoi_cung = $tam_tinh - $giam_gia_vip - $giam_gia_voucher;
                        if($thanh_tien_cuoi_cung < 0) $thanh_tien_cuoi_cung = 0;
                        $_SESSION['tong_tien_thanh_toan_cuoi_cung'] = $thanh_tien_cuoi_cung;
                        ?>
                        <div class="d-flex justify-content-between align-items-center pt-4 border-top border-secondary border-opacity-25 border-2">
                            <span class="fs-4 fw-bold text-dark text-uppercase">THÀNH TIỀN:</span>
                            <span class="fw-bold text-danger mb-0" style="font-size: 2.5rem; line-height: 1;">
                                <span id="final_total"><?= number_format($thanh_tien_cuoi_cung, 0, ',', '.') ?></span>đ
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>

<script>
function toggleBan(val) {
    var khuVuc = document.getElementById('khu_vuc_so_nguoi');
    var inputNguoi = document.getElementById('input_so_nguoi');
    if(val === 'tai_quan') {
        khuVuc.style.display = 'block';
        inputNguoi.setAttribute('required', 'required'); 
    } else {
        khuVuc.style.display = 'none';
        inputNguoi.removeAttribute('required');
    }
}

function chonVoucherNhanh(code) {
    document.getElementById('voucher_code').value = code;
    applyVoucher();
}

function applyVoucher() {
    const code = document.getElementById('voucher_code').value;
    const msgDiv = document.getElementById('voucher_message');
    const discountRow = document.getElementById('discount_row');
    const finalTotal = document.getElementById('final_total');
    
    if(!code) {
        msgDiv.innerHTML = `<span class="text-danger">Vui lòng nhập mã!</span>`;
        return;
    }

    // JS tính toán dựa trên tổng tiền SAU KHI ĐÃ TRỪ VIP
    let tong_tien_truoc_voucher = <?= $tam_tinh - $giam_gia_vip ?>;

    fetch('ap_dung_voucher.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'code=' + encodeURIComponent(code) + '&tong_tien=' + tong_tien_truoc_voucher
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            msgDiv.innerHTML = `<span class="text-success"><i class="fas fa-check-circle"></i> ${data.message}</span>`;
            discountRow.style.setProperty('display', 'flex', 'important');
            
            if (data.is_gift) {
                // Xử lý hiện quà tặng Vòng Quay
                discountRow.innerHTML = `<span class="text-success fs-6 fw-bold"><i class="fas fa-gift me-1"></i> Quà tặng vòng quay:</span>
                                         <span class="text-success fw-bold fs-5">${data.gift_name}</span>`;
                finalTotal.innerText = tong_tien_truoc_voucher.toLocaleString('vi-VN'); 
            } else {
                // Xử lý hiện tiền Voucher
                discountRow.innerHTML = `<span class="text-danger fs-6 fw-bold"><i class="fas fa-ticket-alt me-1"></i> Mã khuyến mãi:</span>
                                         <span class="text-danger fw-bold fs-5">-${data.discount.toLocaleString('vi-VN')}đ</span>`;
                let totalMoi = tong_tien_truoc_voucher - data.discount;
                if(totalMoi < 0) totalMoi = 0;
                finalTotal.innerText = totalMoi.toLocaleString('vi-VN');
            }
        } else {
            msgDiv.innerHTML = `<span class="text-danger"><i class="fas fa-times-circle"></i> ${data.message}</span>`;
            discountRow.style.setProperty('display', 'none', 'important');
            finalTotal.innerText = tong_tien_truoc_voucher.toLocaleString('vi-VN');
        }
    })
    .catch(err => console.log('Lỗi API:', err));
}
</script>
<?php ob_end_flush(); ?>