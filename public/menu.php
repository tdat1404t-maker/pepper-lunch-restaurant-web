<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config/database.php';

// ========================================================
// 1. XỬ LÝ KHI KHÁCH HÀNG BÁO SỐ NGƯỜI TỪ MODAL BÊN NGOÀI
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_xac_nhan_vi_tri'])) {
    $hinh_thuc = $_POST['hinh_thuc_an'];
    $_SESSION['hinh_thuc_an'] = $hinh_thuc;
    
    if ($hinh_thuc == 'tai_quan') {
        $so_nguoi = (int)$_POST['so_nguoi_chon'];
        $_SESSION['so_nguoi_hien_tai'] = $so_nguoi;
        
        $sql_tim_ban = "SELECT id, ten_ban FROM ban_an WHERE trang_thai = 0 AND so_cho >= $so_nguoi ORDER BY so_cho ASC, RAND() LIMIT 1";
        $kq_ban = $conn->query($sql_tim_ban);
        
        if ($kq_ban && $kq_ban->num_rows > 0) {
            $ban_duoc_chon = $kq_ban->fetch_assoc();
            $_SESSION['id_ban_hien_tai'] = $ban_duoc_chon['id'];
            
            $conn->query("UPDATE ban_an SET trang_thai = 2 WHERE id = " . $ban_duoc_chon['id']);
            $_SESSION['thong_bao_cart'] = "Hệ thống đã xếp bạn vào " . $ban_duoc_chon['ten_ban'] . ". Chúc bạn ngon miệng!";
        } else {
            $_SESSION['id_ban_hien_tai'] = 0;
            $_SESSION['thong_bao_cart'] = "Hiện quán đang khá đông. Vui lòng chọn món trước, nhân viên sẽ xếp bàn cho bạn sau nhé!";
        }
    } else {
        if(isset($_SESSION['id_ban_hien_tai']) && $_SESSION['id_ban_hien_tai'] > 0){
             $conn->query("UPDATE ban_an SET trang_thai = 0 WHERE id = " . $_SESSION['id_ban_hien_tai']);
        }
        unset($_SESSION['id_ban_hien_tai']);
        unset($_SESSION['so_nguoi_hien_tai']);
    }
    header("Location: menu.php"); exit;
}

// ========================================================
// 2. LOGIC TỰ ĐỘNG RESET BÀN NẾU ADMIN ĐÃ BẤM HOÀN THÀNH
// ========================================================
$ten_ban_dang_ngoi = "Chưa chọn (Mang về)";
$loai_hinh_dang_chon = isset($_SESSION['hinh_thuc_an']) ? $_SESSION['hinh_thuc_an'] : 'mang_ve';

if ($loai_hinh_dang_chon == 'tai_quan') {
    if (isset($_SESSION['id_ban_hien_tai']) && $_SESSION['id_ban_hien_tai'] > 0) {
        $id_ban = $_SESSION['id_ban_hien_tai'];
        $check_ban = $conn->query("SELECT ten_ban, trang_thai FROM ban_an WHERE id = $id_ban");
        
        if ($check_ban && $check_ban->num_rows > 0) {
            $row = $check_ban->fetch_assoc();
            if ($row['trang_thai'] == 0) { 
                unset($_SESSION['id_ban_hien_tai']); unset($_SESSION['so_nguoi_hien_tai']); unset($_SESSION['cart']);
                $_SESSION['hinh_thuc_an'] = 'mang_ve'; $loai_hinh_dang_chon = 'mang_ve'; $ten_ban_dang_ngoi = "Chưa chọn (Mang về)";
            } else { $ten_ban_dang_ngoi = $row['ten_ban']; }
        } else { $ten_ban_dang_ngoi = "Chờ xếp bàn"; }
    } else { $ten_ban_dang_ngoi = "Chờ xếp bàn"; }
}

// ========================================================
// 3. XỬ LÝ DỮ LIỆU FLASH SALE
// ========================================================
$thoi_gian_ket_thuc_som_nhat = 0;
$danh_sach_flash_sale = [];

$sql_flash = "SELECT f.* FROM flash_sales f WHERE f.trang_thai = 1 AND NOW() BETWEEN f.thoi_gian_bat_dau AND f.thoi_gian_ket_thuc AND (f.so_luong_gioi_han - f.da_ban) > 0";
$flash_res = $conn->query($sql_flash);

if ($flash_res && $flash_res->num_rows > 0) {
    while ($fs = $flash_res->fetch_assoc()) {
        $danh_sach_flash_sale[$fs['mon_an_id']] = $fs;
        
        $end_time = strtotime($fs['thoi_gian_ket_thuc']);
        if ($thoi_gian_ket_thuc_som_nhat == 0 || $end_time < $thoi_gian_ket_thuc_som_nhat) {
            $thoi_gian_ket_thuc_som_nhat = $end_time;
        }
    }
}

// ========================================================
// 4. LẤY DỮ LIỆU THỰC ĐƠN BÌNH THƯỜNG
// ========================================================
$categories = [];
$res_cat = $conn->query("SELECT * FROM danh_muc ORDER BY id ASC");
if ($res_cat) { while($c = $res_cat->fetch_assoc()) { $categories[$c['id']] = $c; } }

$menu_items = [];
$res_mon = $conn->query("SELECT * FROM mon_an WHERE trang_thai = 1 ORDER BY id DESC");
if ($res_mon) { while($mon = $res_mon->fetch_assoc()) { $menu_items[$mon['id_danh_muc']][] = $mon; } }
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>
<link rel="stylesheet" href="css/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    @keyframes pulse-fast {
        0% { transform: scale(1); }
        50% { transform: scale(1.08); }
        100% { transform: scale(1); }
    }
    .pulse-animation { animation: pulse-fast 1.5s infinite; }
</style>

<div class="menu-hero">
    <div class="position-relative text-center text-white z-1 px-3 w-100">
        <h1 class="display-3 fw-bold text-warning mb-3"><i class="fas fa-book-open me-2"></i>Thực Đơn Tinh Hoa</h1>
        <p class="fs-4 lead mb-3">Khám phá thế giới ẩm thực độc đáo tại Pepper Restaurant</p>
        
        <div class="d-inline-flex align-items-center bg-dark bg-opacity-50 border border-warning border-opacity-50 rounded-pill px-4 py-2 mt-2 shadow-lg mb-4" 
             style="backdrop-filter: blur(5px); cursor: pointer; transition: all 0.3s;" 
             data-bs-toggle="modal" data-bs-target="#modalChonBan" id="btn-chon-vi-tri">
            <div class="bg-warning text-dark rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 38px; height: 38px;">
                <i class="fas fa-map-marker-alt fs-5"></i>
            </div>
            <div class="text-start pe-3 border-end border-secondary border-opacity-50">
                <div class="text-uppercase text-warning fw-bold" style="font-size: 0.7rem; letter-spacing: 1.5px;">VỊ TRÍ HIỆN TẠI</div>
                <div class="text-white fw-bold fs-6"><?= $ten_ban_dang_ngoi ?></div>
            </div>
            <div class="ps-3 text-white opacity-75 fs-5"><i class="fas fa-chevron-down"></i></div>
        </div>
        
        <?php if ($thoi_gian_ket_thuc_som_nhat > 0): ?>
        <div class="mt-2 d-flex justify-content-center">
            <div class="flash-sale-header-box text-start">
                <div class="flash-sale-timer-wrapper">
                    <span class="flash-sale-timer-text text-white">
                        <i class="fas fa-clock text-warning pulse-animation me-1"></i> GIỜ VÀNG KẾT THÚC SAU:
                    </span>
                    <span id="countdown" class="text-warning fw-bold fs-4 flash-timer" data-endtime="<?= $thoi_gian_ket_thuc_som_nhat * 1000 ?>" style="font-family: monospace;">Đang tính...</span>
                </div>
                <a href="khuyen_mai.php?tab=flash" class="btn flash-sale-btn-action shadow-sm pulse-animation text-decoration-none d-flex align-items-center">
                    <i class="fas fa-bolt text-warning me-2"></i> SĂN SALE NGAY
                </a>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<main class="container my-5" style="min-height: 60vh;">
    <div class="row g-4">
        
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-header bg-warning text-dark fw-bold border-0 py-3">
                    <i class="fas fa-list me-2"></i> PHÂN LOẠI MÓN
                </div>
                <div class="list-group list-group-flush rounded-bottom">
                    <a href="menu.php" class="list-group-item list-group-item-action fw-bold active border-0">
                        <i class="fas fa-th-large me-2"></i> Tất cả món ăn
                    </a>
                    <?php 
                    $menu_sidebar = [];
                    foreach($categories as $id_dm => $dm) {
                        if(isset($menu_items[$id_dm])) { $menu_sidebar[$dm['nhom_chinh']][] = $dm; }
                    }
                    foreach($menu_sidebar as $nhom_chinh => $danh_sach_con): 
                        $ten_nhom_in_ra = preg_replace('/^[0-9]+\.\s*/', '', $nhom_chinh);
                    ?>
                        <div class="list-group-item bg-light text-secondary fw-bold text-uppercase" style="font-size: 0.85rem; padding-top: 12px; padding-bottom: 12px;">
                            <?= $ten_nhom_in_ra ?>
                        </div>
                        <?php foreach($danh_sach_con as $dm): ?>
                            <a href="#khu-vuc-<?= $dm['id'] ?>" class="list-group-item list-group-item-action fw-bold border-bottom-0 ps-4">
                                <i class="fas fa-angle-right text-warning me-2" style="font-size: 0.8rem;"></i> <?= $dm['ten_danh_muc'] ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <?php 
            $co_mon_an_nao_khong = false;
            foreach($categories as $id_dm => $dm): 
                if(isset($menu_items[$id_dm]) && count($menu_items[$id_dm]) > 0):
                    $co_mon_an_nao_khong = true;
            ?>
                <div id="khu-vuc-<?= $id_dm ?>" class="menu-section mb-5">
                    <h2 class="category-title"><?= $dm['ten_danh_muc'] ?></h2>
                    <div class="row g-4">
                        <?php 
                        foreach($menu_items[$id_dm] as $mon): 
                            $img_src = $mon['hinh_anh'];
                            if (!filter_var($img_src, FILTER_VALIDATE_URL) && !empty($img_src)) { $img_src = "uploads/mon_an/" . $img_src; }
                            if (empty($img_src)) { $img_src = "https://via.placeholder.com/400x300?text=No+Image"; }
                            
                            // KIỂM TRA MÓN NÀY CÓ FLASH SALE KHÔNG
                            $is_flash_sale = isset($danh_sach_flash_sale[$mon['id']]);
                        ?>
                            <div class="col-md-6 col-xl-4">
                                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden food-card <?= $is_flash_sale ? 'border border-danger' : '' ?>">
                                    <div class="position-relative">
                                        <img src="<?= $img_src ?>" class="card-img-top object-fit-cover" alt="<?= $mon['ten_mon'] ?>" style="height: 220px;">
                                        
                                        <div class="position-absolute top-0 end-0 m-3 d-flex flex-column align-items-end">
                                            <?php if($is_flash_sale): ?>
                                                <span class="badge bg-danger rounded-pill fs-5 shadow-sm mb-1">
                                                    <?= number_format($danh_sach_flash_sale[$mon['id']]['gia_sale'], 0, ',', '.') ?>đ
                                                </span>
                                                <span class="badge bg-dark text-decoration-line-through opacity-75 rounded-pill fs-7">
                                                    <?= number_format($mon['gia'], 0, ',', '.') ?>đ
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger rounded-pill fs-6 shadow-sm">
                                                    <?= number_format($mon['gia'], 0, ',', '.') ?>đ
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <?php if($is_flash_sale): ?>
                                        <div class="position-absolute top-0 start-0 m-2">
                                            <span class="badge bg-warning text-danger border border-danger fw-bold rounded-pill px-2 py-1 shadow-sm pulse-animation">
                                                <i class="fas fa-bolt"></i> MUA NHANH
                                            </span>
                                        </div>
                                        <?php endif; ?>

                                    </div>
                                    <div class="card-body d-flex flex-column text-center p-4">
                                        <h5 class="card-title fw-bold text-dark mb-3"><?= $mon['ten_mon'] ?></h5>
                                    <!-- BỔ SUNG: Tính tổng số sao của món này và in ra -->
                                    <?php
                                    $idm = $mon['id'];
                                    $sql_sao = "SELECT AVG(d.so_sao) as tb_sao, COUNT(d.id) as luot_dg 
                                                FROM chi_tiet_don_hang c JOIN don_hang d ON c.don_hang_id = d.id 
                                                WHERE c.mon_an_id = $idm AND d.so_sao IS NOT NULL";
                                    $sao_res = $conn->query($sql_sao)->fetch_assoc();
                                    $tb_sao = round($sao_res['tb_sao'] ?? 0, 1);
                                    $luot_dg = $sao_res['luot_dg'] ?? 0;

                                    if ($luot_dg > 0):
                                    ?>
                                        <div class="mb-3 text-warning small fw-bold">
                                            <?= $tb_sao ?> <i class="fas fa-star"></i> 
                                            <span class="text-muted ms-1 fw-normal">(<?= $luot_dg ?> đánh giá)</span>
                                        </div>
                                    <?php else: ?>
                                        <div class="mb-3 text-muted small"><i class="far fa-star"></i> Chưa có đánh giá</div>
                                    <?php endif; ?>
                                    <!-- HẾT PHẦN BỔ SUNG ĐÁNH GIÁ -->
                                        <div class="mt-auto">
                                          <?php if(isset($_SESSION['user_id'])): ?>
                                            <form action="add_to_cart.php" method="POST" class="mt-auto">
                                                <input type="hidden" name="id_mon" value="<?= $mon['id'] ?>">
                                                <button type="submit" class="btn <?= $is_flash_sale ? 'btn-danger' : 'btn-warning text-dark' ?> w-100 fw-bold rounded-pill shadow-sm btn-add-cart py-2 text-uppercase">
                                                    <i class="fas fa-cart-plus me-1"></i> Chọn Món
                                                </button>
                                            </form>
                                          <?php else: ?>
                                            <a href="login.php" class="btn-lock-login mt-auto">
                                            <i class="fas fa-lock"></i> Đăng Nhập Để Đặt
                                            </a>
                                          <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php 
                endif; 
            endforeach; 
            if(!$co_mon_an_nao_khong): 
            ?>
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/10228/10228808.png" width="120" class="opacity-50 mb-3" alt="No Data">
                    <h4 class="text-muted">Thực đơn đang được cập nhật...</h4>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php 
// ========================================================
// TÍNH TOÁN KẾT TOÁN GIỎ HÀNG (VIP ÁP DỤNG TRÊN TỔNG ĐƠN)
// ========================================================
$tong_so_luong = 0; 
$tam_tinh = 0;

if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $id => $item) {
        $tong_so_luong += $item['so_luong'];
        $tam_tinh += ($item['gia'] * $item['so_luong']);
    }
}
?>

<button id="floatingCartBtn" class="btn-floating-cart" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
    <i class="fas fa-shopping-cart fs-4 text-dark"></i>
    <?php if($tong_so_luong > 0): ?>
        <span class="cart-badge"><?= $tong_so_luong ?></span>
    <?php endif; ?>
</button>

<div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel" style="border-left: none; box-shadow: -5px 0 25px rgba(0,0,0,0.1);">
    <div class="offcanvas-header bg-white border-bottom">
        <h5 class="offcanvas-title fw-bold text-dark" id="cartOffcanvasLabel">
            <i class="fas fa-shopping-basket text-warning me-2"></i> Giỏ hàng của bạn
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    
<div class="offcanvas-body p-3 d-flex flex-column" style="background-color: #f4f6f9;">
        <div class="flex-grow-1 overflow-auto pe-1">
            <?php 
            $tong_tien_goc_gio_hang = 0; 
            if($tong_so_luong > 0): 
                foreach($_SESSION['cart'] as $id => $item): 
                    $is_sale = isset($item['is_flash_sale']) && $item['is_flash_sale'] == 1;
                    $gia_goc_cua_mon = isset($item['gia_goc']) ? $item['gia_goc'] : $item['gia'];
                    $tong_tien_goc_gio_hang += ($gia_goc_cua_mon * $item['so_luong']);
            ?>
                    <div class="cart-item-card p-3 mb-3 bg-white rounded-3 shadow-sm border-0 position-relative">
                        <a href="update_cart.php?id=<?= $id ?>&action=remove" class="position-absolute top-0 end-0 p-3 text-danger opacity-50 btn-remove-item">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                        
                        <div class="mb-2 pe-4">
                            <h6 class="fw-bold text-dark mb-1 lh-base"><?= $item['ten_mon'] ?></h6>
                            <?php if($is_sale): ?>
                                <span class="badge bg-danger rounded-pill shadow-sm" style="font-size: 0.65rem;"><i class="fas fa-bolt text-warning"></i> Flash Sale</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-end mt-2">
                            <div>
                                <?php if($is_sale): ?>
                                    <div class="text-muted small mb-1">
                                        <del><?= number_format($gia_goc_cua_mon, 0, ',', '.') ?>đ</del> 
                                        <strong class="text-danger ms-1"><?= number_format($item['gia'], 0, ',', '.') ?>đ / phần</strong>
                                    </div>
                                <?php else: ?>
                                    <div class="text-muted small mb-1 fw-bold"><?= number_format($item['gia'], 0, ',', '.') ?>đ / phần</div>
                                <?php endif; ?>
                                
                                <div class="fw-bold text-danger fs-6">
                                    <?= number_format($item['gia'] * $item['so_luong'], 0, ',', '.') ?>đ
                                </div>
                            </div>
                            
                            <div class="qty-control-box shadow-sm">
                                <a href="update_cart.php?id=<?= $id ?>&action=decrease" class="cart-qty-btn minus">-</a>
                                <input type="number" class="cart-qty-input" value="<?= $item['so_luong'] ?>" min="1" onchange="updateCustomQuantity('<?= $id ?>', this.value)">
                                <a href="update_cart.php?id=<?= $id ?>&action=increase" class="cart-qty-btn plus">+</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 mt-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" width="100" class="opacity-50 mb-3" alt="Empty">
                    <h6 class="text-muted fw-bold">Giỏ hàng đang trống!</h6>
                </div>
            <?php endif; ?>
        </div>

      <div class="mt-auto pt-3">
            <div class="bg-white p-4 rounded-4 shadow-lg border-0 position-relative z-1">
                <?php if($tong_so_luong > 0): ?>
                    <form action="checkout.php" method="POST">
                        
                        <div class="alert alert-warning border-0 p-3 mb-3 d-flex align-items-center rounded-3">
                            <div class="fs-1 me-3 text-warning">
                                <i class="<?= $loai_hinh_dang_chon == 'tai_quan' ? 'fas fa-store' : 'fas fa-motorcycle' ?>"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">
                                    <?= $loai_hinh_dang_chon == 'tai_quan' ? 'Ăn Tại Quán' : 'Mua Mang Về' ?>
                                </h6>
                                <p class="mb-0 small text-dark opacity-75">
                                    <?= $loai_hinh_dang_chon == 'tai_quan' ? "Vị trí: $ten_ban_dang_ngoi" : 'Nhập địa chỉ giao ở bước sau' ?>
                                </p>
                            </div>
                        </div>
                        
                        <input type="hidden" name="hinh_thuc_an_gio_hang" value="<?= $loai_hinh_dang_chon ?>">
                        <?php if($loai_hinh_dang_chon == 'tai_quan'): ?>
                            <input type="hidden" name="so_nguoi_gio_hang" value="<?= isset($_SESSION['so_nguoi_hien_tai']) ? $_SESSION['so_nguoi_hien_tai'] : 1 ?>">
                            <input type="hidden" name="id_ban_gio_hang" value="<?= isset($_SESSION['id_ban_hien_tai']) ? $_SESSION['id_ban_hien_tai'] : 0 ?>">
                        <?php endif; ?>

                        <?php if($tong_tien_goc_gio_hang > $tam_tinh): ?>
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-3 text-center fw-bold small mt-2 mb-3 border border-success border-opacity-25">
                            <i class="fas fa-piggy-bank me-1"></i> Đã giảm: <?= number_format($tong_tien_goc_gio_hang - $tam_tinh, 0, ',', '.') ?>đ
                        </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between align-items-end mb-3">
                            <span class="fs-6 fw-bold text-secondary">Tổng thanh toán:</span>
                            <span class="fs-3 fw-bold text-danger lh-1"><?= number_format($tam_tinh, 0, ',', '.') ?>đ</span>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 py-3 fw-bold rounded-pill fs-5 shadow-sm" style="transition: transform 0.2s;">
                            CHỐT ĐƠN NGAY <i class="fas fa-check-circle ms-2"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <div class="d-flex justify-content-between align-items-end mb-3">
                        <span class="fs-6 fw-bold text-secondary">Tổng thanh toán:</span>
                        <span class="fs-3 fw-bold text-secondary lh-1">0đ</span>
                    </div>
                    <button class="btn btn-secondary w-100 py-3 fw-bold rounded-pill fs-5 opacity-50" disabled>GIỎ HÀNG TRỐNG</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalChonBan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-warning border-0 rounded-top-4">
        <h5 class="modal-title fw-bold text-dark"><i class="fas fa-map-marker-alt me-2"></i> Chọn Vị Trí Của Bạn</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="menu.php" method="POST">
          <div class="modal-body p-4 bg-light">
              <p class="text-center text-muted fw-bold mb-4">Bạn muốn thưởng thức bữa ăn như thế nào?</p>
              
              <div class="row g-3 mb-4">
                  <div class="col-6">
                      <input type="radio" class="btn-check" name="hinh_thuc_an" id="radioMangVe" value="mang_ve" autocomplete="off" <?= $loai_hinh_dang_chon == 'mang_ve' ? 'checked' : '' ?> onchange="toggleKhuVucBan(this.value)">
                      <label class="btn btn-outline-danger w-100 p-3 rounded-4 fw-bold" for="radioMangVe">
                          <i class="fas fa-motorcycle fs-2 d-block mb-2"></i> MANG VỀ
                      </label>
                  </div>
                  <div class="col-6">
                      <input type="radio" class="btn-check" name="hinh_thuc_an" id="radioTaiQuan" value="tai_quan" autocomplete="off" <?= $loai_hinh_dang_chon == 'tai_quan' ? 'checked' : '' ?> onchange="toggleKhuVucBan(this.value)">
                      <label class="btn btn-outline-danger w-100 p-3 rounded-4 fw-bold" for="radioTaiQuan">
                          <i class="fas fa-store fs-2 d-block mb-2"></i> TẠI QUÁN
                      </label>
                  </div>
              </div>

              <div id="khu_vuc_chon_ban" class="card border-0 shadow-sm rounded-4 p-4 text-center" style="display: <?= $loai_hinh_dang_chon == 'tai_quan' ? 'block' : 'none' ?>; animation: fadeIn 0.3s;">
                  <i class="fas fa-magic text-warning fs-1 mb-2"></i>
                  <p class="text-muted small fw-bold mb-3">Hệ thống sẽ tự động quét và xếp bàn có không gian phù hợp nhất cho bạn.</p>
                  <label class="form-label fw-bold text-dark fs-5">Bàn của bạn gồm mấy người?</label>
                  <input type="number" name="so_nguoi_chon" id="input_nguoi" class="form-control form-control-lg border-secondary text-center fw-bold text-danger fs-3 mx-auto" 
                         min="1" max="50" style="max-width: 150px;" value="<?= isset($_SESSION['so_nguoi_hien_tai']) ? $_SESSION['so_nguoi_hien_tai'] : 2 ?>">
              </div>
          </div>
          <div class="modal-footer border-0 rounded-bottom-4 justify-content-center bg-white py-3">
              <button type="submit" name="btn_xac_nhan_vi_tri" class="btn btn-warning fw-bold fs-5 rounded-pill px-5 shadow-sm">XÁC NHẬN</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>

<?php if(isset($_SESSION['thong_bao_cart'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({ icon: 'success', title: 'Thông báo', text: '<?= $_SESSION['thong_bao_cart']; ?>', confirmButtonColor: '#28a745' });
        });
    </script>
    <?php unset($_SESSION['thong_bao_cart']); ?>
<?php endif; ?>

<script>
function toggleKhuVucBan(val) {
    var khuVuc = document.getElementById('khu_vuc_chon_ban');
    var inputNguoi = document.getElementById('input_nguoi');
    if(val === 'tai_quan') {
        khuVuc.style.display = 'block';
        inputNguoi.setAttribute('required', 'required');
    } else {
        khuVuc.style.display = 'none';
        inputNguoi.removeAttribute('required');
    }
}
document.getElementById('btn-chon-vi-tri').addEventListener('mouseover', function() { this.classList.remove('bg-opacity-50'); this.classList.add('bg-opacity-100'); });
document.getElementById('btn-chon-vi-tri').addEventListener('mouseout', function() { this.classList.remove('bg-opacity-100'); this.classList.add('bg-opacity-50'); });

// AJAX GIỎ HÀNG
async function updateCartAJAX(url) {
    try {
        let response = await fetch(url); let htmlText = await response.text();
        let parser = new DOMParser(); let newDoc = parser.parseFromString(htmlText, 'text/html');
        document.querySelector('#cartOffcanvas .offcanvas-body').innerHTML = newDoc.querySelector('#cartOffcanvas .offcanvas-body').innerHTML;
        document.querySelector('#floatingCartBtn').innerHTML = newDoc.querySelector('#floatingCartBtn').innerHTML;
        bindCartEvents();
    } catch (error) { console.error(error); }
}

function bindCartEvents() {
    document.querySelectorAll('.cart-qty-btn, .btn-remove-item').forEach(btn => {
        btn.addEventListener('click', function(e) { e.preventDefault(); updateCartAJAX(this.href); });
    });
}

function updateCustomQuantity(id, newQty) {
    newQty = parseInt(newQty); if (isNaN(newQty) || newQty < 1) newQty = 1;
    updateCartAJAX(`update_cart.php?id=${id}&action=set&qty=${newQty}`);
}

document.addEventListener("DOMContentLoaded", function() {
    bindCartEvents();
    document.querySelectorAll('form[action="add_to_cart.php"]').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            let response = await fetch('add_to_cart.php', { method: 'POST', body: formData });
            let htmlText = await response.text();
            let parser = new DOMParser(); let newDoc = parser.parseFromString(htmlText, 'text/html');
            document.querySelector('#cartOffcanvas .offcanvas-body').innerHTML = newDoc.querySelector('#cartOffcanvas .offcanvas-body').innerHTML;
            document.querySelector('#floatingCartBtn').innerHTML = newDoc.querySelector('#floatingCartBtn').innerHTML;
            bindCartEvents();
            bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('cartOffcanvas')).show();
        });
    });

    // Ẩn/Hiện nút túi xách khi mở giỏ
    var myOffcanvas = document.getElementById('cartOffcanvas');
    var floatingBtn = document.getElementById('floatingCartBtn');
    myOffcanvas.addEventListener('show.bs.offcanvas', function () { floatingBtn.style.transform = 'scale(0)'; });
    myOffcanvas.addEventListener('hidden.bs.offcanvas', function () { floatingBtn.style.transform = 'scale(1)'; });
});

// SCRIPT ĐỒNG HỒ ĐẾM NGƯỢC
document.addEventListener("DOMContentLoaded", function() {
    let countdownEl = document.getElementById('countdown');
    if (countdownEl) {
        let endTime = parseInt(countdownEl.getAttribute('data-endtime'));
        if (endTime > 0) {
            let x = setInterval(function() {
                let now = new Date().getTime();
                let distance = endTime - now;

                if (distance < 0) {
                    clearInterval(x);
                    countdownEl.innerHTML = "ĐÃ KẾT THÚC";
                    setTimeout(() => window.location.reload(), 2000); 
                    return;
                }

                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                hours = hours < 10 ? "0" + hours : hours;
                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                countdownEl.innerHTML = hours + ":" + minutes + ":" + seconds;
            }, 1000);
        } else {
            countdownEl.innerHTML = "ĐÃ KẾT THÚC";
        }
    }
});
</script>
<style>@keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }</style>
<?php ob_end_flush(); ?>