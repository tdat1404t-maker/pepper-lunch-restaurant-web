<?php
// CHỈ ADMIN & MANAGER MỚI ĐƯỢC LÀM KHUYẾN MÃI
if (!in_array($_SESSION['role'], ['admin', 'manager'])) {
    echo "<div class='alert alert-danger text-center mt-5 p-5'><h3><i class='fas fa-ban text-danger fa-3x mb-3'></i><br>TRUY CẬP BỊ TỪ CHỐI</h3></div>"; exit;
}

// ========================================================
// 0. TỰ ĐỘNG TẠO BẢNG NẾU CHƯA CÓ TRONG DATABASE
// ========================================================
// Bảng Flash Sale
$conn->query("CREATE TABLE IF NOT EXISTS `flash_sales` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY, `mon_an_id` int(11) NOT NULL, `gia_sale` int(11) NOT NULL,
  `thoi_gian_bat_dau` datetime NOT NULL, `thoi_gian_ket_thuc` datetime NOT NULL, `trang_thai` int(1) NOT NULL DEFAULT 1, `da_ban` int(11) DEFAULT 0, `so_luong_gioi_han` int(11) DEFAULT 100
)");
// Bảng Tin Tức
$conn->query("CREATE TABLE IF NOT EXISTS `tin_tuc` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY, `tieu_de` varchar(255), `hinh_anh` varchar(255), `noi_dung` text, `loai_tin` varchar(50), `trang_thai` int(1) DEFAULT 1, `ngay_dang` timestamp DEFAULT CURRENT_TIMESTAMP
)");


// ========================================================
// PHẦN A: XỬ LÝ LOGIC FLASH SALE (GIỜ VÀNG GIÁ SỐC)
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_them_sale'])) {
    $mon_an_id = (int)$_POST['mon_an_id']; 
    $gia_sale = (int)$_POST['gia_sale'];
    $so_luong = (int)$_POST['so_luong_gioi_han']; // Lấy số lượng giới hạn
    
    // Biến đổi chữ 'T' của HTML thành dấu cách để MySQL hiểu được giờ
    $t_bd = str_replace('T', ' ', $_POST['thoi_gian_bat_dau']) . ':00'; 
    $t_kt = str_replace('T', ' ', $_POST['thoi_gian_ket_thuc']) . ':00';

    if (strtotime($t_kt) <= strtotime($t_bd)) { 
        $_SESSION['loi'] = "Thời gian kết thúc Flash Sale bị sai!"; 
    } else {
        $sql_flash = "INSERT INTO flash_sales (mon_an_id, gia_sale, thoi_gian_bat_dau, thoi_gian_ket_thuc, so_luong_gioi_han, da_ban, trang_thai) 
                      VALUES ($mon_an_id, $gia_sale, '$t_bd', '$t_kt', $so_luong, 0, 1)";
        if($conn->query($sql_flash)) {
            $_SESSION['thong_bao'] = "Đã lên lịch Flash Sale!";
        } else {
            $_SESSION['loi'] = "Lỗi Database: " . $conn->error; // Bắt lỗi ngầm
        }
    }
    header("Location: dashboard.php?page=khuyen_mai"); exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_get = (int)$_GET['id'];
    if ($_GET['action'] == 'delete_sale') {
        $conn->query("DELETE FROM flash_sales WHERE id = $id_get");
        $_SESSION['thong_bao'] = "Đã xóa Flash Sale!";
    } elseif ($_GET['action'] == 'toggle_sale') {
        $conn->query("UPDATE flash_sales SET trang_thai = 1 - trang_thai WHERE id = $id_get");
        $_SESSION['thong_bao'] = "Đã đổi trạng thái Flash Sale!";
    }
    if(in_array($_GET['action'], ['delete_sale', 'toggle_sale'])) { header("Location: dashboard.php?page=khuyen_mai"); exit; }
}


// ========================================================
// PHẦN B: XỬ LÝ LOGIC TIN TỨC / BÀI VIẾT
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_them_tin'])) {
    $tieu_de = $conn->real_escape_string($_POST['tieu_de']);
    $loai_tin = $conn->real_escape_string($_POST['loai_tin']);
    $trang_thai = (int)$_POST['trang_thai'];
    $noi_dung = $conn->real_escape_string($_POST['noi_dung']);
    
    $hinh_anh = '';
    if(isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
        $hinh_anh = time() . '_' . $_FILES['hinh_anh']['name'];
        move_uploaded_file($_FILES['hinh_anh']['tmp_name'], '../../public/uploads/tin_tuc/' . $hinh_anh);
    }
    $conn->query("INSERT INTO tin_tuc (tieu_de, hinh_anh, noi_dung, loai_tin, trang_thai) VALUES ('$tieu_de', '$hinh_anh', '$noi_dung', '$loai_tin', $trang_thai)");
    $_SESSION['thong_bao'] = "Đã đăng bài viết mới thành công!";
    header("Location: dashboard.php?page=khuyen_mai"); exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_sua_tin'])) {
    $id_tin = (int)$_POST['id_tin']; $tieu_de = $conn->real_escape_string($_POST['tieu_de']);
    $loai_tin = $conn->real_escape_string($_POST['loai_tin']); $trang_thai = (int)$_POST['trang_thai']; $noi_dung = $conn->real_escape_string($_POST['noi_dung']);
    
    $sql_update = "UPDATE tin_tuc SET tieu_de='$tieu_de', loai_tin='$loai_tin', trang_thai=$trang_thai, noi_dung='$noi_dung' WHERE id=$id_tin";
    if(isset($_FILES['hinh_anh_moi']) && $_FILES['hinh_anh_moi']['error'] == 0) {
        $hinh_anh_moi = time() . '_edit_' . $_FILES['hinh_anh_moi']['name'];
        move_uploaded_file($_FILES['hinh_anh_moi']['tmp_name'], '../../public/uploads/tin_tuc/' . $hinh_anh_moi);
        $old_img = $conn->query("SELECT hinh_anh FROM tin_tuc WHERE id = $id_tin")->fetch_assoc();
        if($old_img && !empty($old_img['hinh_anh'])) {
            $old_path = "../../public/uploads/tin_tuc/" . $old_img['hinh_anh'];
            if(file_exists($old_path)) unlink($old_path);
        }
        $sql_update = "UPDATE tin_tuc SET tieu_de='$tieu_de', hinh_anh='$hinh_anh_moi', loai_tin='$loai_tin', trang_thai=$trang_thai, noi_dung='$noi_dung' WHERE id=$id_tin";
    }
    $conn->query($sql_update);
    $_SESSION['thong_bao'] = "Cập nhật bài viết thành công!";
    header("Location: dashboard.php?page=khuyen_mai"); exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'delete_tin' && isset($_GET['id'])) {
    $id_xoa = (int)$_GET['id'];
    $tin = $conn->query("SELECT hinh_anh FROM tin_tuc WHERE id = $id_xoa")->fetch_assoc();
    if($tin && !empty($tin['hinh_anh'])) {
        $file_path = "../../public/uploads/tin_tuc/" . $tin['hinh_anh'];
        if(file_exists($file_path)) unlink($file_path);
    }
    $conn->query("DELETE FROM tin_tuc WHERE id = $id_xoa");
    $_SESSION['thong_bao'] = "Đã xóa bài viết!";
    header("Location: dashboard.php?page=khuyen_mai"); exit;
}

// ========================================================
// LẤY DỮ LIỆU HIỂN THỊ
// ========================================================
$list_mon = $conn->query("SELECT id, ten_mon, gia, hinh_anh FROM mon_an WHERE trang_thai = 1 ORDER BY ten_mon ASC");
$list_sales = $conn->query("SELECT fs.*, m.ten_mon, m.gia as gia_goc, m.hinh_anh FROM flash_sales fs JOIN mon_an m ON fs.mon_an_id = m.id ORDER BY fs.id DESC");
$danh_sach_tin = $conn->query("SELECT * FROM tin_tuc ORDER BY ngay_dang DESC");
?>

<!-- HEADER TRANG -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="text-dark fw-bold m-0"><i class="fas fa-bullhorn me-2 text-danger"></i> Quản lý Tin Tức & Khuyến Mãi</h4>
        <p class="text-muted small mt-1 mb-0">Quản lý bài viết và các chương trình Giờ Vàng giá sốc.</p>
    </div>
</div>

<?php if(isset($_SESSION['thong_bao'])): ?>
    <div class="alert alert-success shadow-sm fw-bold"><i class="fas fa-check-circle me-1"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?></div>
<?php endif; ?>
<?php if(isset($_SESSION['loi'])): ?>
    <div class="alert alert-danger shadow-sm fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> <?= $_SESSION['loi']; unset($_SESSION['loi']); ?></div>
<?php endif; ?>

<!-- ======================================================== -->
<!-- TABS GIAO DIỆN CHÍNH -->
<!-- ======================================================== -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
        <!-- Nút Tabs -->
        <ul class="nav nav-pills gap-2" id="promoTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active fw-bold rounded-pill" id="tab-tin-btn" data-bs-toggle="tab" data-bs-target="#tab-tin-tuc" type="button"><i class="fas fa-newspaper me-1"></i> Bản Tin & Khuyến Mãi</button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill" id="tab-flash-btn" data-bs-toggle="tab" data-bs-target="#tab-flash-sale" type="button"><i class="fas fa-bolt me-1 text-warning"></i> Giờ Vàng (Flash Sale)</button>
            </li>
        </ul>
        
        <!-- Nhóm Nút Thêm Mới -->
        <div id="btn-group-tin-tuc">
            <button class="btn btn-danger fw-bold shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addNewsModal"><i class="fas fa-plus me-1"></i> Đăng Bài Mới</button>
        </div>
        <div id="btn-group-flash-sale" style="display: none;">
            <button class="btn btn-warning text-dark fw-bold shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addSaleModal"><i class="fas fa-plus me-1"></i> Tạo Flash Sale</button>
        </div>
    </div>
    
    <div class="card-body p-4 bg-light tab-content">
        
        <!-- TAB 1: TIN TỨC BÀI VIẾT -->
        <div class="tab-pane fade show active" id="tab-tin-tuc">
            <div class="row g-4">
                <?php if($danh_sach_tin && $danh_sach_tin->num_rows > 0): while($tin = $danh_sach_tin->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="position-relative">
                            <?php $img_src = !empty($tin['hinh_anh']) ? "../../public/uploads/tin_tuc/".$tin['hinh_anh'] : "https://via.placeholder.com/400x200?text=No+Image"; ?>
                            <img src="<?= $img_src ?>" class="card-img-top object-fit-cover" style="height: 180px;">
                            <span class="position-absolute top-0 start-0 m-2 badge <?= $tin['loai_tin'] == 'Khuyến mãi' ? 'bg-danger' : 'bg-primary' ?> fs-6 shadow"><?= $tin['loai_tin'] ?></span>
                            <span class="position-absolute top-0 end-0 m-2 badge <?= $tin['trang_thai'] == 1 ? 'bg-success' : 'bg-secondary' ?> shadow"><i class="fas <?= $tin['trang_thai'] == 1 ? 'fa-eye' : 'fa-eye-slash' ?>"></i> <?= $tin['trang_thai'] == 1 ? 'Đang hiện' : 'Đang ẩn' ?></span>
                        </div>
                        <div class="card-body d-flex flex-column p-4 bg-white">
                            <h5 class="fw-bold text-dark mb-2 text-truncate" title="<?= htmlspecialchars($tin['tieu_de']) ?>"><?= $tin['tieu_de'] ?></h5>
                            <p class="text-muted small mb-3"><i class="fas fa-calendar-alt me-1"></i> <?= date('d/m/Y H:i', strtotime($tin['ngay_dang'])) ?></p>
                            <p class="text-muted small mb-4" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= $tin['noi_dung'] ?>
                            </p>
                            <div class="mt-auto d-flex justify-content-between align-items-center border-top pt-3">
                                <button class="btn btn-outline-dark btn-sm fw-bold rounded-pill px-3 btn-edit-news" data-id="<?= $tin['id'] ?>" data-tieu_de="<?= htmlspecialchars($tin['tieu_de']) ?>" data-loai_tin="<?= $tin['loai_tin'] ?>" data-trang_thai="<?= $tin['trang_thai'] ?>" data-noi_dung="<?= htmlspecialchars($tin['noi_dung']) ?>" data-bs-toggle="modal" data-bs-target="#editNewsModal"><i class="fas fa-edit"></i> Sửa bài</button>
                                <a href="dashboard.php?page=khuyen_mai&action=delete_tin&id=<?= $tin['id'] ?>" class="btn btn-danger btn-sm rounded-pill px-3" onclick="return confirm('Xóa bài viết này?');"><i class="fas fa-trash"></i> Xóa</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                    <div class="col-12 text-center py-5"><i class="fas fa-newspaper fa-4x text-muted opacity-25 mb-3"></i><h5 class="text-muted fw-bold">Chưa có bài viết nào!</h5></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- TAB 2: FLASH SALE -->
        <div class="tab-pane fade" id="tab-flash-sale">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 bg-white">
                            <thead class="table-light">
                                <tr><th class="ps-4">Món Ăn</th><th>Giá Gốc -> Giá Sale</th><th>Thời Gian Diễn Ra</th><th>Trạng Thái</th><th class="text-center pe-4">Thao Tác</th></tr>
                            </thead>
                            <tbody>
                                <?php if($list_sales && $list_sales->num_rows > 0): $now = time(); while($s = $list_sales->fetch_assoc()): 
                                    $start = strtotime($s['thoi_gian_bat_dau']); $end = strtotime($s['thoi_gian_ket_thuc']);
                                    $badge = '';
                                    if ($s['trang_thai'] == 0) $badge = '<span class="badge bg-secondary">Tạm Tắt</span>';
                                    elseif ($now < $start) $badge = '<span class="badge bg-info text-dark">Sắp diễn ra</span>';
                                    elseif ($now > $end) $badge = '<span class="badge bg-dark">Đã kết thúc</span>';
                                    else $badge = '<span class="badge bg-danger flash-pulse"><i class="fas fa-bolt"></i> Đang Sale!</span>';
                                    
                                    $img = $s['hinh_anh'];
                                    if (!filter_var($img, FILTER_VALIDATE_URL) && !empty($img)) $img = "/pepper/public/uploads/mon_an/" . $img;
                                    if (empty($img)) $img = "https://via.placeholder.com/80";
                                ?>
                                <tr>
                                    <td class="ps-4 py-3"><div class="d-flex align-items-center"><img src="<?= $img ?>" class="rounded-3 shadow-sm me-3" width="50" height="50" style="object-fit:cover;"><div class="fw-bold text-dark fs-6"><?= $s['ten_mon'] ?></div></div></td>
                                    <td><del class="text-muted small me-2"><?= number_format($s['gia_goc'], 0, ',', '.') ?>đ</del><span class="fw-bold text-danger fs-5"><?= number_format($s['gia_sale'], 0, ',', '.') ?>đ</span><span class="badge bg-warning text-dark ms-2">-<?= round((($s['gia_goc'] - $s['gia_sale'])/$s['gia_goc'])*100) ?>%</span></td>
                                    <td class="small fw-bold text-secondary"><div><i class="fas fa-play-circle text-success me-1"></i> <?= date('H:i d/m/y', $start) ?></div><div class="mt-1"><i class="fas fa-stop-circle text-danger me-1"></i> <?= date('H:i d/m/y', $end) ?></div></td>
                                    <td><?= $badge ?></td>
                                    <td class="text-center pe-4">
                                        <a href="dashboard.php?page=khuyen_mai&action=toggle_sale&id=<?= $s['id'] ?>" class="btn btn-sm btn-light border shadow-sm"><i class="fas fa-power-off <?= $s['trang_thai'] == 1 ? 'text-success' : 'text-secondary' ?>"></i></a>
                                        <a href="dashboard.php?page=khuyen_mai&action=delete_sale&id=<?= $s['id'] ?>" class="btn btn-sm btn-light text-danger border shadow-sm ms-1" onclick="return confirm('Xóa Flash Sale này?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; else: ?>
                                    <tr><td colspan="5" class="text-center py-5 text-muted"><img src="https://cdn-icons-png.flaticon.com/512/3594/3594132.png" width="80" class="mb-3 opacity-50"><br>Chưa có chương trình Flash Sale nào.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ========================================== -->
<!-- CÁC MODAL (POP-UP) CHỨA FORM THÊM/SỬA      -->
<!-- ========================================== -->

<!-- MODAL THÊM TIN TỨC -->
<div class="modal fade" id="addNewsModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content border-0 shadow-lg rounded-4"><div class="modal-header bg-danger text-white border-0 rounded-top-4"><h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i> Đăng Bài Viết Mới</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><form action="dashboard.php?page=khuyen_mai" method="POST" enctype="multipart/form-data"><div class="modal-body p-4"><div class="mb-3"><label class="fw-bold text-secondary">Tiêu đề bài viết</label><input type="text" name="tieu_de" class="form-control bg-light border-0" required></div><div class="row g-3 mb-3"><div class="col-md-6"><label class="fw-bold text-secondary">Loại bản tin</label><select name="loai_tin" class="form-select bg-light border-0"><option value="Khuyến mãi">Khuyến Mãi</option><option value="Tin tức">Tin tức nhà hàng</option></select></div><div class="col-md-6"><label class="fw-bold text-secondary">Trạng thái</label><select name="trang_thai" class="form-select bg-light border-0"><option value="1">Hiển thị ngay</option><option value="0">Lưu nháp</option></select></div></div><div class="mb-3"><label class="fw-bold text-secondary">Hình ảnh Banner</label><input type="file" name="hinh_anh" class="form-control bg-light border-0" accept="image/*"></div><div class="mb-2"><label class="fw-bold text-secondary">Nội dung chi tiết</label><textarea name="noi_dung" class="form-control bg-light border-0" rows="6" required></textarea></div></div><div class="modal-footer bg-light border-0 rounded-bottom-4"><button type="submit" name="btn_them_tin" class="btn btn-danger px-4 fw-bold rounded-pill">ĐĂNG BÀI</button></div></form></div></div></div>

<!-- MODAL SỬA TIN TỨC -->
<div class="modal fade" id="editNewsModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content border-0 shadow-lg rounded-4"><div class="modal-header bg-dark text-white border-0 rounded-top-4"><h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i> Chỉnh Sửa Bài Viết</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><form action="dashboard.php?page=khuyen_mai" method="POST" enctype="multipart/form-data"><input type="hidden" name="id_tin" id="edit_id_tin"><div class="modal-body p-4"><div class="mb-3"><label class="fw-bold text-secondary">Tiêu đề</label><input type="text" name="tieu_de" id="edit_tieu_de" class="form-control bg-light border-0" required></div><div class="row g-3 mb-3"><div class="col-md-6"><label class="fw-bold text-secondary">Loại bản tin</label><select name="loai_tin" id="edit_loai_tin" class="form-select bg-light border-0"><option value="Khuyến mãi">Khuyến Mãi</option><option value="Tin tức">Tin tức</option></select></div><div class="col-md-6"><label class="fw-bold text-secondary">Trạng thái</label><select name="trang_thai" id="edit_trang_thai" class="form-select bg-light border-0"><option value="1">Hiển thị</option><option value="0">Lưu nháp</option></select></div></div><div class="mb-3"><label class="fw-bold text-secondary">Đổi Banner mới</label><input type="file" name="hinh_anh_moi" class="form-control bg-light border-0" accept="image/*"></div><div class="mb-2"><label class="fw-bold text-secondary">Nội dung</label><textarea name="noi_dung" id="edit_noi_dung" class="form-control bg-light border-0" rows="8" required></textarea></div></div><div class="modal-footer bg-light border-0 rounded-bottom-4"><button type="submit" name="btn_sua_tin" class="btn btn-dark px-4 fw-bold rounded-pill">CẬP NHẬT</button></div></form></div></div></div>

<!-- MODAL TẠO FLASH SALE -->
<div class="modal fade" id="addSaleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            
            <div class="modal-header bg-warning text-dark border-0 rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-bolt me-2"></i> Tạo Giờ Vàng Giá Sốc</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form action="dashboard.php?page=khuyen_mai" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-4">
                        
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">Chọn Món Ăn</label>
                            <select name="mon_an_id" id="mon_an_select" class="form-select bg-light border-0" required onchange="capNhatGiaGoc()">
                                <option value="" data-gia="0">-- Bấm để chọn món --</option>
                                <?php $list_mon->data_seek(0); while($m = $list_mon->fetch_assoc()): ?>
                                    <option value="<?= $m['id'] ?>" data-gia="<?= $m['gia'] ?>">🍔 <?= $m['ten_mon'] ?> (Gốc: <?= number_format($m['gia']) ?>đ)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Giá hiện tại</label>
                            <input type="text" id="hien_thi_gia_goc" class="form-control bg-light text-muted" readonly value="0đ">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-danger">GIÁ FLASH SALE</label>
                            <input type="number" name="gia_sale" class="form-control border-danger fw-bold text-danger" required min="1">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold text-primary">SỐ LƯỢNG BÁN (Giới hạn)</label>
                            <input type="number" name="so_luong_gioi_han" class="form-control border-primary fw-bold text-primary" required min="1" value="50" placeholder="VD: 50 phần">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">BẮT ĐẦU</label>
                            <input type="datetime-local" name="thoi_gian_bat_dau" class="form-control bg-light border-0" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">KẾT THÚC</label>
                            <input type="datetime-local" name="thoi_gian_ket_thuc" class="form-control bg-light border-0" required>
                        </div>
                        
                    </div>
                </div>
                
                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="submit" name="btn_them_sale" class="btn btn-warning px-5 py-2 fw-bold rounded-pill text-dark w-100">BẬT FLASH SALE</button>
                </div>
            </form>
            
        </div>
    </div>
</div>

<!-- CSS & JS KÈM THEO -->
<style>
@keyframes pulse { 0% { opacity: 1; transform: scale(1); } 50% { opacity: 0.8; transform: scale(1.05); } 100% { opacity: 1; transform: scale(1); } }
.flash-pulse { animation: pulse 1.5s infinite; }
</style>

<script>
// JS Hiển thị Form Sửa Tin Tức
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.btn-edit-news').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_id_tin').value = this.getAttribute('data-id');
            document.getElementById('edit_tieu_de').value = this.getAttribute('data-tieu_de');
            document.getElementById('edit_loai_tin').value = this.getAttribute('data-loai_tin');
            document.getElementById('edit_trang_thai').value = this.getAttribute('data-trang_thai');
            document.getElementById('edit_noi_dung').value = this.getAttribute('data-noi_dung');
        });
    });

    // Cực kỳ tinh tế: Khi bấm chuyển Tab, tự động ẩn/hiện cái nút Thêm Mới phù hợp trên góc phải
    const tabTinBtn = document.getElementById('tab-tin-btn');
    const tabFlashBtn = document.getElementById('tab-flash-btn');
    const groupTin = document.getElementById('btn-group-tin-tuc');
    const groupFlash = document.getElementById('btn-group-flash-sale');

    tabTinBtn.addEventListener('shown.bs.tab', () => { groupTin.style.display = 'block'; groupFlash.style.display = 'none'; localStorage.setItem('activeTabKhuyenMai', '#tab-tin-tuc'); });
    tabFlashBtn.addEventListener('shown.bs.tab', () => { groupTin.style.display = 'none'; groupFlash.style.display = 'block'; localStorage.setItem('activeTabKhuyenMai', '#tab-flash-sale'); });

    // JS Tự nhớ Tab đang mở khi F5 web
    let activeTab = localStorage.getItem('activeTabKhuyenMai');
    if(activeTab === '#tab-flash-sale') {
        new bootstrap.Tab(tabFlashBtn).show();
    }
});

// JS Hiển thị giá gốc khi tạo Flash sale
function capNhatGiaGoc() {
    var select = document.getElementById("mon_an_select");
    var gia = select.options[select.selectedIndex].getAttribute("data-gia");
    document.getElementById("hien_thi_gia_goc").value = new Intl.NumberFormat('vi-VN').format(gia) + 'đ';
}
</script>