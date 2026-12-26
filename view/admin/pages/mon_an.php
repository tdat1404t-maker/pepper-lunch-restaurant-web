<?php
// CHẶN STAFF (Nhân viên) vào trang Quản lý Thực Đơn
if ($_SESSION['role'] == 'staff') {
    echo "<div class='alert alert-danger text-center mt-5 p-5'><h3><i class='fas fa-ban text-danger fa-3x mb-3'></i><br>TRUY CẬP BỊ TỪ CHỐI</h3><p>Bạn không có quyền Thêm/Sửa/Xóa Thực Đơn!</p></div>";
    exit;
}
// ========================================================
// 1. XỬ LÝ THÊM MÓN ĂN MỚI
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_them_mon'])) {
    $ten_mon = $conn->real_escape_string($_POST['ten_mon']);
    $id_danh_muc = (int)$_POST['id_danh_muc'];
    $gia = (int)$_POST['gia'];
    $trang_thai = (int)$_POST['trang_thai'];
    
    $hinh_anh = '';
    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
        $folder_luu = '../../public/uploads/mon_an/';
        $ten_file = time() . '_' . basename($_FILES['hinh_anh']['name']);
        if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $folder_luu . $ten_file)) {
            $hinh_anh = $ten_file; 
        }
    }

    $sql_insert = "INSERT INTO mon_an (ten_mon, id_danh_muc, gia, trang_thai, hinh_anh) 
                   VALUES ('$ten_mon', $id_danh_muc, $gia, $trang_thai, '$hinh_anh')";
    if ($conn->query($sql_insert)) {
        $_SESSION['thong_bao'] = "Thêm món ăn thành công!";
    } else {
        $_SESSION['loi'] = "Lỗi: " . $conn->error;
    }
    header("Location: dashboard.php?page=mon_an");
    exit;
}

// ========================================================
// 2. XỬ LÝ SỬA (CẬP NHẬT) MÓN ĂN
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_sua_mon'])) {
    $id_mon = (int)$_POST['id_mon'];
    $ten_mon = $conn->real_escape_string($_POST['ten_mon']);
    $id_danh_muc = (int)$_POST['id_danh_muc'];
    $gia = (int)$_POST['gia'];
    $trang_thai = (int)$_POST['trang_thai'];
    
    // Câu lệnh Update cơ bản (chưa tính hình ảnh)
    $sql_update = "UPDATE mon_an SET ten_mon='$ten_mon', id_danh_muc=$id_danh_muc, gia=$gia, trang_thai=$trang_thai";
    
    // Nếu admin tải hình ảnh MỚI lên thì mới cập nhật hình
    if (isset($_FILES['hinh_anh_sua']) && $_FILES['hinh_anh_sua']['error'] == 0) {
        $folder_luu = '../../public/uploads/mon_an/';
        $ten_file = time() . '_sua_' . basename($_FILES['hinh_anh_sua']['name']);
        if (move_uploaded_file($_FILES['hinh_anh_sua']['tmp_name'], $folder_luu . $ten_file)) {
            // Nối thêm lệnh cập nhật ảnh vào chuỗi SQL
            $sql_update .= ", hinh_anh='$ten_file'";
        }
    }
    
    $sql_update .= " WHERE id = $id_mon";
    
    if ($conn->query($sql_update)) {
        $_SESSION['thong_bao'] = "Cập nhật món ăn thành công!";
    } else {
        $_SESSION['loi'] = "Lỗi cập nhật: " . $conn->error;
    }
    header("Location: dashboard.php?page=mon_an");
    exit;
}

// ========================================================
// 3. XỬ LÝ XÓA MÓN ĂN
// ========================================================
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_xoa = (int)$_GET['id'];
    $conn->query("DELETE FROM mon_an WHERE id = $id_xoa");
    $_SESSION['thong_bao'] = "Đã xóa món ăn khỏi hệ thống!";
    header("Location: dashboard.php?page=mon_an");
    exit;
}

// ========================================================
// LẤY DỮ LIỆU HIỂN THỊ
// ========================================================
$danh_muc_grouped = [];
$res_dm = $conn->query("SELECT * FROM danh_muc ORDER BY nhom_chinh ASC, id ASC");
if ($res_dm) {
    while($row = $res_dm->fetch_assoc()) {
        $nhom = $row['nhom_chinh']; 
        $danh_muc_grouped[$nhom][] = $row;
    }
}

$sql_mon_an = "SELECT m.*, d.ten_danh_muc, d.nhom_chinh 
               FROM mon_an m 
               LEFT JOIN danh_muc d ON m.id_danh_muc = d.id 
               ORDER BY m.id DESC";
$mon_an_list = $conn->query($sql_mon_an);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="text-dark fw-bold m-0"><i class="fas fa-utensils me-2 text-danger"></i> Quản lý Thực Đơn</h4>
        <p class="text-muted small mt-1 mb-0">Thêm, sửa, xóa các món ăn và phân loại danh mục.</p>
    </div>
    <button class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addMonAnModal">
        <i class="fas fa-plus me-1"></i> Thêm Món Mới
    </button>
</div>

<?php if(isset($_SESSION['thong_bao'])): ?>
    <div class="alert alert-success shadow-sm"><i class="fas fa-check-circle me-1"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?></div>
<?php endif; ?>
<?php if(isset($_SESSION['loi'])): ?>
    <div class="alert alert-danger shadow-sm"><i class="fas fa-exclamation-triangle me-1"></i> <?= $_SESSION['loi']; unset($_SESSION['loi']); ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">ID</th>
                        <th width="10%">Hình ảnh</th>
                        <th width="25%">Tên Món Ăn</th>
                        <th width="20%">Phân Loại (Nhóm)</th>
                        <th width="15%">Giá Bán</th>
                        <th width="15%">Trạng Thái</th>
                        <th class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if($mon_an_list && $mon_an_list->num_rows > 0): 
                        $stt = 1; 
                        while($row = $mon_an_list->fetch_assoc()): 
                            
                            $img_src = $row['hinh_anh'];
                            if (!filter_var($img_src, FILTER_VALIDATE_URL) && !empty($img_src)) {
                                $img_src = "/pepper/public/uploads/mon_an/" . $img_src;
                            }
                            if (empty($img_src)) { $img_src = "https://via.placeholder.com/80x80?text=No+Image"; }
                            
                            $badge_color = 'bg-secondary';
                            if(strpos($row['nhom_chinh'], 'MÓN CHÍNH') !== false) $badge_color = 'bg-danger';
                            if(strpos($row['nhom_chinh'], 'MÓN PHỤ') !== false) $badge_color = 'bg-warning text-dark';
                            if(strpos($row['nhom_chinh'], 'NƯỚC UỐNG') !== false) $badge_color = 'bg-info text-dark';
                        ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?= $stt++ ?></td>
                            <td>
                                <img src="<?= $img_src ?>" alt="img" class="rounded-3 shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                            </td>
                            <td class="fw-bold text-dark fs-6"><?= $row['ten_mon'] ?></td>
                            <td>
                                <span class="badge <?= $badge_color ?> mb-1"><?= $row['nhom_chinh'] ?? 'Chưa phân loại' ?></span><br>
                                <small class="text-muted fw-bold"><i class="fas fa-angle-right me-1"></i><?= $row['ten_danh_muc'] ?? 'Không rõ' ?></small>
                            </td>
                            <td class="fw-bold text-danger"><?= number_format($row['gia'], 0, ',', '.') ?>đ</td>
                            <td>
                                <?php if($row['trang_thai'] == 1): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success"><i class="fas fa-circle me-1" style="font-size: 8px;"></i> Đang bán</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger"><i class="fas fa-circle me-1" style="font-size: 8px;"></i> Tạm hết</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <!-- NÚT SỬA: Chứa các thuộc tính data-... để Javascript móc dữ liệu truyền vào Form Modal -->
                                <button type="button" 
                                        class="btn btn-sm btn-light text-primary border shadow-sm me-1 btn-edit-mon" 
                                        title="Sửa"
                                        data-id="<?= $row['id'] ?>"
                                        data-ten="<?= htmlspecialchars($row['ten_mon']) ?>"
                                        data-gia="<?= $row['gia'] ?>"
                                        data-danh-muc="<?= $row['id_danh_muc'] ?>"
                                        data-trang-thai="<?= $row['trang_thai'] ?>"
                                        data-hinh="<?= $img_src ?>"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editMonAnModal">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <a href="dashboard.php?page=mon_an&action=delete&id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-light text-danger border shadow-sm" 
                                   title="Xóa"
                                   onclick="return confirm('Xóa món [<?= $row['ten_mon'] ?>] vĩnh viễn?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">Chưa có món ăn nào trong thực đơn.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- 1. MODAL THÊM MÓN ĂN -->
<!-- ======================================================== -->
<div class="modal fade" id="addMonAnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-primary text-white border-0 rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-hamburger me-2"></i> Thêm Món Ăn Mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="dashboard.php?page=mon_an" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Tên món ăn <span class="text-danger">*</span></label>
                            <input type="text" name="ten_mon" class="form-control form-control-lg bg-light border-0" required placeholder="VD: Bò bít tết sốt tiêu...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Phân loại Menu <span class="text-danger">*</span></label>
                            <select name="id_danh_muc" class="form-select form-select-lg bg-light border-0" required>
                                <option value="">-- Chọn nhóm món ăn --</option>
                                <?php foreach($danh_muc_grouped as $nhom_chinh => $danh_sach_con): ?>
                                    <optgroup label="--- <?= $nhom_chinh ?> ---">
                                        <?php foreach($danh_sach_con as $dm): ?>
                                            <option value="<?= $dm['id'] ?>">🔹 <?= $dm['ten_danh_muc'] ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="gia" class="form-control form-control-lg bg-light border-0" required min="0" placeholder="VD: 55000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Trạng thái bán</label>
                            <select name="trang_thai" class="form-select form-select-lg bg-light border-0">
                                <option value="1">🟢 Sẵn sàng phục vụ</option>
                                <option value="0">🔴 Tạm hết / Ẩn khỏi Menu</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">Tải hình ảnh lên</label>
                            <input type="file" name="hinh_anh" class="form-control form-control-lg bg-light border-0" accept="image/*">
                            <small class="text-muted mt-1 d-block"><i class="fas fa-info-circle"></i> Kích thước chuẩn: 800x600px. Hỗ trợ JPG, PNG, WEBP.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 rounded-bottom-4">
                    <button type="button" class="btn btn-secondary px-4 fw-bold rounded-pill" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="btn_them_mon" class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm"><i class="fas fa-save me-1"></i> Lưu Món Ăn</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- 2. MODAL SỬA MÓN ĂN -->
<!-- ======================================================== -->
<div class="modal fade" id="editMonAnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-warning text-dark border-0 rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i> Cập Nhật Món Ăn</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="dashboard.php?page=mon_an" method="POST" enctype="multipart/form-data">
                <!-- ID Ẩn dùng để gửi lên Server cập nhật -->
                <input type="hidden" name="id_mon" id="edit_id_mon">
                
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Tên món ăn <span class="text-danger">*</span></label>
                            <input type="text" name="ten_mon" id="edit_ten_mon" class="form-control form-control-lg bg-light border-0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Phân loại Menu <span class="text-danger">*</span></label>
                            <select name="id_danh_muc" id="edit_danh_muc" class="form-select form-select-lg bg-light border-0" required>
                                <?php foreach($danh_muc_grouped as $nhom_chinh => $danh_sach_con): ?>
                                    <optgroup label="--- <?= $nhom_chinh ?> ---">
                                        <?php foreach($danh_sach_con as $dm): ?>
                                            <option value="<?= $dm['id'] ?>">🔹 <?= $dm['ten_danh_muc'] ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="gia" id="edit_gia" class="form-control form-control-lg bg-light border-0" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Trạng thái bán</label>
                            <select name="trang_thai" id="edit_trang_thai" class="form-select form-select-lg bg-light border-0">
                                <option value="1">🟢 Sẵn sàng phục vụ</option>
                                <option value="0">🔴 Tạm hết / Ẩn khỏi Menu</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">Hình ảnh hiện tại</label>
                            <div class="mb-2">
                                <img id="edit_hinh_anh_preview" src="" alt="Hình món ăn" class="rounded-3 shadow-sm border" style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                            <label class="form-label fw-bold text-secondary mt-2">Chọn ảnh mới (Để trống nếu không muốn đổi)</label>
                            <input type="file" name="hinh_anh_sua" class="form-control form-control-lg bg-light border-0" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 rounded-bottom-4">
                    <button type="button" class="btn btn-secondary px-4 fw-bold rounded-pill" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="btn_sua_mon" class="btn btn-warning px-4 fw-bold rounded-pill shadow-sm"><i class="fas fa-save me-1"></i> Lưu Cập Nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- SCRIPT XỬ LÝ ĐỔ DỮ LIỆU TỪ BẢNG VÀO FORM SỬA -->
<!-- ======================================================== -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const editButtons = document.querySelectorAll('.btn-edit-mon');
    
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Lấy dữ liệu từ các thuộc tính data-... trên nút Sửa
            const id = this.getAttribute('data-id');
            const ten = this.getAttribute('data-ten');
            const gia = this.getAttribute('data-gia');
            const danhMuc = this.getAttribute('data-danh-muc');
            const trangThai = this.getAttribute('data-trang-thai');
            const hinhAnh = this.getAttribute('data-hinh');
            
            // Đổ dữ liệu vào Form trong Modal Sửa
            document.getElementById('edit_id_mon').value = id;
            document.getElementById('edit_ten_mon').value = ten;
            document.getElementById('edit_gia').value = gia;
            document.getElementById('edit_danh_muc').value = danhMuc;
            document.getElementById('edit_trang_thai').value = trangThai;
            document.getElementById('edit_hinh_anh_preview').src = hinhAnh;
        });
    });
});
</script>