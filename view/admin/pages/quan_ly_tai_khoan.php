<?php
$my_role = $_SESSION['role'];
$my_id = $_SESSION['user_id'];

if ($my_role == 'staff' || $my_role == 'user') {
    echo "<div class='alert alert-danger text-center mt-5 p-5'><h3><i class='fas fa-ban text-danger fa-3x mb-3'></i><br>TRUY CẬP BỊ TỪ CHỐI</h3></div>"; exit;
}

function can_touch($my_role, $target_role) {
    if ($my_role == 'admin') return true; 
    if ($my_role == 'manager' && in_array($target_role, ['leader', 'staff', 'user'])) return true;
    if ($my_role == 'leader' && in_array($target_role, ['staff', 'user'])) return true;
    return false; 
}

// 1. THÊM TÀI KHOẢN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_them_tk'])) {
    $ho_ten = $conn->real_escape_string($_POST['ho_ten']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if (!can_touch($my_role, $role)) {
        $_SESSION['loi'] = "Lỗi Phân Quyền: Bạn không có quyền tạo chức vụ [$role]!";
    } else {
        $check = $conn->query("SELECT id FROM tai_khoan WHERE username = '$username'");
        if ($check->num_rows > 0) { $_SESSION['loi'] = "Tên đăng nhập đã tồn tại!"; } 
        else {
            $conn->query("INSERT INTO tai_khoan (username, password, ho_ten, role, tong_diem, hang_thanh_vien, status) VALUES ('$username', '$password', '$ho_ten', '$role', 0, 'Đồng', 'active')");
            $_SESSION['thong_bao'] = "Thêm tài khoản thành công!";
        }
    }
    header("Location: dashboard.php?page=quan_ly_tai_khoan"); exit;
}

// 2. CẬP NHẬT TÀI KHOẢN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_sua_tk'])) {
    $id_tk = (int)$_POST['id_tk'];
    $target = $conn->query("SELECT role FROM tai_khoan WHERE id = $id_tk")->fetch_assoc();
    $target_role_old = $target['role'];
    
    $ho_ten = $conn->real_escape_string($_POST['ho_ten']);
    $role_new = $_POST['role'];
    $tong_diem = (int)$_POST['tong_diem'];
    
    if ($id_tk == $my_id) { $role_new = $my_role; } 
    
    if ($target_role_old == 'admin') {
        $_SESSION['loi'] = "Báo Động Đỏ: BẠN KHÔNG THỂ SỬA TÀI KHOẢN ADMIN TỐI CAO!";
    } elseif ($my_id != $id_tk && (!can_touch($my_role, $target_role_old) || !can_touch($my_role, $role_new))) {
        $_SESSION['loi'] = "Lỗi Phân Quyền!";
    } else {
        $hang_moi = 'Đồng';
        if ($tong_diem >= 10 && $tong_diem < 30) $hang_moi = 'Bạc';
        elseif ($tong_diem >= 30 && $tong_diem < 100) $hang_moi = 'Vàng';
        elseif ($tong_diem >= 100) $hang_moi = 'Kim Cương';

        $sql_update = "UPDATE tai_khoan SET ho_ten='$ho_ten', role='$role_new', tong_diem=$tong_diem, hang_thanh_vien='$hang_moi' WHERE id=$id_tk";
        if(!empty($_POST['password'])) {
            $password = $_POST['password'];
            $sql_update = "UPDATE tai_khoan SET ho_ten='$ho_ten', password='$password', role='$role_new', tong_diem=$tong_diem, hang_thanh_vien='$hang_moi' WHERE id=$id_tk";
        }
        $conn->query($sql_update);
        $_SESSION['thong_bao'] = "Cập nhật tài khoản thành công!";
    }
    header("Location: dashboard.php?page=quan_ly_tai_khoan"); exit;
}

// 3. XÓA TÀI KHOẢN
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_xoa = (int)$_GET['id'];
    $target = $conn->query("SELECT role FROM tai_khoan WHERE id = $id_xoa")->fetch_assoc();
    if ($target['role'] == 'admin') { $_SESSION['loi'] = "KHÔNG THỂ XÓA ADMIN TỐI CAO!"; } 
    elseif ($id_xoa == $my_id) { $_SESSION['loi'] = "Bạn không thể xóa chính mình!"; } 
    elseif (!can_touch($my_role, $target['role'])) { $_SESSION['loi'] = "Lỗi Phân Quyền!"; } 
    else {
        $conn->query("DELETE FROM tai_khoan WHERE id = $id_xoa");
        $_SESSION['thong_bao'] = "Đã xóa tài khoản thành công!";
    }
    header("Location: dashboard.php?page=quan_ly_tai_khoan"); exit;
}

// ========================================================
// 4. XỬ LÝ KHÓA (BAN) / MỞ KHÓA TÀI KHOẢN
// ========================================================
if (isset($_GET['action']) && in_array($_GET['action'], ['ban', 'unban']) && isset($_GET['id'])) {
    $id_ban = (int)$_GET['id'];
    $action = $_GET['action'];
    
    $target = $conn->query("SELECT role FROM tai_khoan WHERE id = $id_ban")->fetch_assoc();
    
    if ($target['role'] == 'admin') {
        $_SESSION['loi'] = "Vuốt râu hùm à? KHÔNG THỂ KHÓA TÀI KHOẢN ADMIN!";
    } elseif ($id_ban == $my_id) {
        $_SESSION['loi'] = "Bạn không thể tự khóa chính mình!";
    } elseif (!can_touch($my_role, $target['role'])) {
        $_SESSION['loi'] = "Bạn không đủ quyền hạn để khóa tài khoản này!";
    } else {
        $new_status = ($action == 'ban') ? 'banned' : 'active';
        $conn->query("UPDATE tai_khoan SET status = '$new_status' WHERE id = $id_ban");
        $_SESSION['thong_bao'] = ($action == 'ban') ? "Đã KHÓA (Ban) tài khoản thành công!" : "Đã MỞ KHÓA tài khoản!";
    }
    header("Location: dashboard.php?page=quan_ly_tai_khoan"); exit;
}

$khach_hang = $conn->query("SELECT * FROM tai_khoan WHERE role = 'user' ORDER BY id DESC");
$nhan_su = $conn->query("SELECT * FROM tai_khoan WHERE role IN ('admin', 'manager', 'leader', 'staff') ORDER BY CASE role WHEN 'admin' THEN 1 WHEN 'manager' THEN 2 WHEN 'leader' THEN 3 WHEN 'staff' THEN 4 END ASC, id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="text-dark fw-bold m-0"><i class="fas fa-users-cog me-2 text-primary"></i> Quản Lý Tài Khoản</h4>
        <p class="text-muted small mt-1 mb-0">Phân quyền: <span class="fw-bold text-danger">ADMIN</span> > MANAGER > LEADER > STAFF</p>
    </div>
    <button class="btn btn-primary fw-bold shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addAccountModal">
        <i class="fas fa-plus me-1"></i> Tạo Tài Khoản Mới
    </button>
</div>

<?php if(isset($_SESSION['thong_bao'])): ?>
    <div class="alert alert-success shadow-sm fw-bold"><i class="fas fa-check-circle me-1"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?></div>
<?php endif; ?>
<?php if(isset($_SESSION['loi'])): ?>
    <div class="alert alert-danger shadow-sm fw-bold"><i class="fas fa-shield-alt me-2"></i> <?= $_SESSION['loi']; unset($_SESSION['loi']); ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
        <ul class="nav nav-pills gap-2" id="accountTabs" role="tablist">
            <li class="nav-item"><button class="nav-link active fw-bold rounded-pill" data-bs-toggle="tab" data-bs-target="#tab-nhan-su" type="button"><i class="fas fa-id-card-alt me-1"></i> Nhân Sự</button></li>
            <li class="nav-item"><button class="nav-link fw-bold rounded-pill" data-bs-toggle="tab" data-bs-target="#tab-khach-hang" type="button"><i class="fas fa-users me-1"></i> Khách Hàng</button></li>
        </ul>
    </div>
    
    <div class="card-body p-0 mt-3 tab-content">
        <!-- TAB NHÂN SỰ -->
        <div class="tab-pane fade show active" id="tab-nhan-su">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th class="ps-4">STT</th><th>Họ Tên / Username</th><th>Chức vụ / Trạng thái</th><th class="text-center pe-4">Thao tác</th></tr></thead>
                    <tbody>
                        <?php if($nhan_su && $nhan_su->num_rows > 0): $stt_nhan_su = 1; while($tk = $nhan_su->fetch_assoc()): 
                            $role_badge = '';
                            if($tk['role'] == 'admin') $role_badge = '<span class="badge bg-dark text-warning px-3 py-1 rounded-pill"><i class="fas fa-chess-king me-1"></i> FOUNDER</span>';
                            if($tk['role'] == 'manager') $role_badge = '<span class="badge bg-danger px-3 py-1 rounded-pill"><i class="fas fa-crown me-1"></i> Manager</span>';
                            if($tk['role'] == 'leader') $role_badge = '<span class="badge bg-warning text-dark px-3 py-1 rounded-pill"><i class="fas fa-star me-1"></i> Leader</span>';
                            if($tk['role'] == 'staff') $role_badge = '<span class="badge bg-info text-dark px-3 py-1 rounded-pill"><i class="fas fa-user-tag me-1"></i> Staff</span>';
                            
                            // Giao diện Khóa
                            $banned_class = (isset($tk['status']) && $tk['status'] == 'banned') ? 'opacity-50 bg-light' : '';
                            $disable_actions = !can_touch($my_role, $tk['role']);
                        ?>
                        <tr class="<?= $banned_class ?>">
                            <td class="ps-4 fw-bold text-muted"><?= $stt_nhan_su++ ?></td>
                            <td>
                                <div class="fw-bold text-dark fs-6">
                                    <?= $tk['ho_ten'] ?> 
                                    <?= (isset($tk['status']) && $tk['status'] == 'banned') ? '<span class="badge bg-danger ms-2"><i class="fas fa-ban"></i> Đã Khóa</span>' : '' ?>
                                </div>
                                <div class="text-muted small mt-1">@<?= $tk['username'] ?></div>
                            </td>
                            <td><?= $role_badge ?></td>
                            <td class="text-center pe-4">
                                <?php if($tk['role'] == 'admin'): ?>
                                    <span class="badge bg-light text-muted border py-2 px-3"><i class="fas fa-shield-alt me-1"></i> Tối Cao</span>
                                <?php elseif(!$disable_actions || $tk['id'] == $my_id): ?>
                                    <button class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 btn-edit-account" data-id="<?= $tk['id'] ?>" data-name="<?= $tk['ho_ten'] ?>" data-user="<?= $tk['username'] ?>" data-role="<?= $tk['role'] ?>" data-point="<?= $tk['tong_diem'] ?>" data-bs-toggle="modal" data-bs-target="#editAccountModal">Sửa</button>
                                <?php endif; ?>

                                <?php if(!$disable_actions && $tk['id'] != $my_id && $tk['role'] != 'admin'): ?>
                                    <!-- NÚT KHÓA / MỞ KHÓA -->
                                    <?php if(isset($tk['status']) && $tk['status'] == 'banned'): ?>
                                        <a href="dashboard.php?page=quan_ly_tai_khoan&action=unban&id=<?= $tk['id'] ?>" class="btn btn-sm btn-success rounded-pill px-3 ms-1 fw-bold" onclick="return confirm('Mở khóa cho nhân sự này?');"><i class="fas fa-unlock me-1"></i> Mở</a>
                                    <?php else: ?>
                                        <a href="dashboard.php?page=quan_ly_tai_khoan&action=ban&id=<?= $tk['id'] ?>" class="btn btn-sm btn-dark rounded-pill px-3 ms-1 fw-bold" onclick="return confirm('Khóa (Ban) nhân sự này?');"><i class="fas fa-lock me-1"></i> Khóa</a>
                                    <?php endif; ?>
                                    <a href="dashboard.php?page=quan_ly_tai_khoan&action=delete&id=<?= $tk['id'] ?>" class="btn btn-sm btn-danger rounded-pill px-3 ms-1 fw-bold" onclick="return confirm('Xóa nhân sự này?');"><i class="fas fa-trash"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB KHÁCH HÀNG -->
        <div class="tab-pane fade" id="tab-khach-hang">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th class="ps-4">STT</th><th>Họ Tên / Username</th><th>Điểm Tích Lũy</th><th>Hạng / Trạng thái</th><th class="text-center pe-4">Thao tác</th></tr></thead>
                    <tbody>
                        <?php if($khach_hang && $khach_hang->num_rows > 0): $stt_khach_hang = 1; while($kh = $khach_hang->fetch_assoc()): 
                            $banned_class = (isset($kh['status']) && $kh['status'] == 'banned') ? 'opacity-50 bg-light' : '';
                        ?>
                        <tr class="<?= $banned_class ?>">
                            <td class="ps-4 fw-bold text-muted"><?= $stt_khach_hang++ ?></td>
                            <td>
                                <div class="fw-bold text-dark fs-6"><?= $kh['ho_ten'] ?></div>
                                <div class="text-muted small mt-1">@<?= $kh['username'] ?></div>
                            </td>
                            <td class="fw-bold text-warning fs-5"><?= $kh['tong_diem'] ?></td>
                            <td>
                                <span class="badge bg-dark px-3 py-1 rounded-pill mb-1"><i class="fas fa-gem me-1 text-warning"></i> VIP <?= $kh['hang_thanh_vien'] ?></span><br>
                                <?= (isset($kh['status']) && $kh['status'] == 'banned') ? '<span class="badge bg-danger"><i class="fas fa-ban"></i> Đã Khóa</span>' : '<span class="badge bg-success">Hoạt động</span>' ?>
                            </td>
                            <td class="text-center pe-4">
                                <button class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 btn-edit-account" data-id="<?= $kh['id'] ?>" data-name="<?= $kh['ho_ten'] ?>" data-user="<?= $kh['username'] ?>" data-role="<?= $kh['role'] ?>" data-point="<?= $kh['tong_diem'] ?>" data-bs-toggle="modal" data-bs-target="#editAccountModal">Sửa</button>
                                
                                <!-- NÚT KHÓA KHÁCH HÀNG -->
                                <?php if(isset($kh['status']) && $kh['status'] == 'banned'): ?>
                                    <a href="dashboard.php?page=quan_ly_tai_khoan&action=unban&id=<?= $kh['id'] ?>" class="btn btn-sm btn-success rounded-pill px-3 ms-1 fw-bold"><i class="fas fa-unlock me-1"></i> Mở</a>
                                <?php else: ?>
                                    <a href="dashboard.php?page=quan_ly_tai_khoan&action=ban&id=<?= $kh['id'] ?>" class="btn btn-sm btn-dark rounded-pill px-3 ms-1 fw-bold"><i class="fas fa-lock me-1"></i> Khóa</a>
                                <?php endif; ?>
                                
                                <a href="dashboard.php?page=quan_ly_tai_khoan&action=delete&id=<?= $kh['id'] ?>" class="btn btn-sm btn-danger rounded-pill px-3 ms-1 fw-bold" onclick="return confirm('Xóa khách hàng này?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- CÁC MODAL THÊM/SỬA (GIỮ NGUYÊN NHƯ CŨ) -->
<div class="modal fade" id="addAccountModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content border-0 shadow-lg rounded-4"><div class="modal-header bg-primary text-white border-0 rounded-top-4"><h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i> Tạo Tài Khoản</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><form action="dashboard.php?page=quan_ly_tai_khoan" method="POST"><div class="modal-body p-4"><div class="mb-3"><label class="fw-bold">Họ và Tên</label><input type="text" name="ho_ten" class="form-control bg-light" required></div><div class="mb-3"><label class="fw-bold">Username (Email)</label><input type="text" name="username" class="form-control bg-light" required></div><div class="mb-3"><label class="fw-bold">Mật Khẩu</label><input type="password" name="password" class="form-control bg-light" required></div><div class="mb-3"><label class="fw-bold text-danger">Chức vụ (Phân quyền)</label><select name="role" class="form-select border-danger fw-bold"><?php if($my_role == 'admin'): ?><option value="manager">🔴 Cửa Hàng Trưởng (Manager)</option><?php endif; ?><?php if($my_role == 'admin' || $my_role == 'manager'): ?><option value="leader">🟡 Quản Lý Ca (Leader)</option><?php endif; ?><option value="staff">🔵 Nhân Viên (Staff)</option><option value="user">⚫ Khách Hàng (User)</option></select></div></div><div class="modal-footer border-0 bg-light"><button type="submit" name="btn_them_tk" class="btn btn-primary px-4 fw-bold rounded-pill">LƯU LẠI</button></div></form></div></div>
</div>

<div class="modal fade" id="editAccountModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content border-0 shadow-lg rounded-4"><div class="modal-header bg-warning text-dark border-0 rounded-top-4"><h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i> Chỉnh Sửa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form action="dashboard.php?page=quan_ly_tai_khoan" method="POST"><input type="hidden" name="id_tk" id="edit_id"><div class="modal-body p-4"><div class="mb-3"><label class="fw-bold">Username</label><input type="text" id="edit_user" class="form-control bg-light text-muted" readonly></div><div class="mb-3"><label class="fw-bold">Họ và Tên</label><input type="text" name="ho_ten" id="edit_name" class="form-control bg-light" required></div><div class="mb-3"><label class="fw-bold">Đổi Mật Khẩu</label><input type="password" name="password" class="form-control bg-light"></div><div class="row g-2"><div class="col-6"><label class="fw-bold text-danger">Chức vụ</label><select name="role" id="edit_role" class="form-select border-danger"><?php if($my_role == 'admin'): ?><option value="manager">CH Trưởng</option><?php endif; ?><?php if($my_role == 'admin' || $my_role == 'manager'): ?><option value="leader">Quản Lý Ca</option><?php endif; ?><option value="staff">Nhân Viên</option><option value="user">Khách Hàng</option></select></div><div class="col-6"><label class="fw-bold text-warning">Sửa Điểm VIP</label><input type="number" name="tong_diem" id="edit_point" class="form-control border-warning fw-bold text-dark" min="0"></div></div></div><div class="modal-footer border-0 bg-light"><button type="submit" name="btn_sua_tk" class="btn btn-warning px-4 fw-bold rounded-pill">CẬP NHẬT</button></div></form></div></div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.btn-edit-account').forEach(btn => {
        btn.addEventListener('click', function() {
            let targetRole = this.getAttribute('data-role');
            let targetId = this.getAttribute('data-id');
            let myId = "<?= $my_id ?>"; 
            let roleSelect = document.getElementById('edit_role');
            
            document.getElementById('edit_id').value = targetId;
            document.getElementById('edit_user').value = this.getAttribute('data-user');
            document.getElementById('edit_name').value = this.getAttribute('data-name');
            document.getElementById('edit_point').value = this.getAttribute('data-point');
            
            if (targetRole === 'user' || targetId === myId) {
                roleSelect.value = targetRole;
                roleSelect.style.pointerEvents = 'none'; 
                roleSelect.style.backgroundColor = '#e9ecef'; 
            } else {
                roleSelect.value = targetRole;
                roleSelect.style.pointerEvents = 'auto'; 
                roleSelect.style.backgroundColor = '#fff';
            }
        });
    });
});
</script>