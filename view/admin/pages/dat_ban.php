<?php
// 1. XỬ LÝ THÊM BÀN MỚI
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_them_ban'])) {
    $ten_ban = $conn->real_escape_string(trim($_POST['ten_ban']));
    $so_cho = (int)$_POST['so_cho'];
    $conn->query("INSERT INTO ban_an (ten_ban, so_cho, trang_thai) VALUES ('$ten_ban', $so_cho, 0)");
    $_SESSION['thong_bao'] = "Thêm bàn mới thành công!";
    header("Location: dashboard.php?page=dat_ban"); exit;
}

// 2. XỬ LÝ SỬA BÀN (Bổ sung quyền ép Trạng thái)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_sua_ban'])) {
    $id_ban = (int)$_POST['id_ban'];
    $ten_ban = $conn->real_escape_string(trim($_POST['ten_ban']));
    $so_cho = (int)$_POST['so_cho'];
    $trang_thai = (int)$_POST['trang_thai']; // Lấy thêm trạng thái từ Form
    
    $conn->query("UPDATE ban_an SET ten_ban='$ten_ban', so_cho=$so_cho, trang_thai=$trang_thai WHERE id=$id_ban");
    $_SESSION['thong_bao'] = "Cập nhật thông tin bàn thành công!";
    header("Location: dashboard.php?page=dat_ban"); exit;
}

// 3. XỬ LÝ XÓA BÀN VÀ DỌN BÀN NHANH
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_thao_tac = (int)$_GET['id'];
    
    // NẾU LÀ LỆNH DỌN BÀN NHANH (RESET)
    if ($_GET['action'] == 'reset') {
        $conn->query("UPDATE ban_an SET trang_thai = 0 WHERE id = $id_thao_tac");
        $_SESSION['thong_bao'] = "Đã dọn bàn về trạng thái TRỐNG!";
        header("Location: dashboard.php?page=dat_ban"); exit;
    }
    
    // NẾU LÀ LỆNH XÓA BÀN (DELETE)
    if ($_GET['action'] == 'delete') {
        $check = $conn->query("SELECT trang_thai FROM ban_an WHERE id = $id_thao_tac");
        if($check && $check->num_rows > 0) {
            if($check->fetch_assoc()['trang_thai'] == 0) {
                $conn->query("DELETE FROM ban_an WHERE id = $id_thao_tac");
                $_SESSION['thong_bao'] = "Đã dẹp bàn thành công!";
            } else {
                $_SESSION['loi'] = "Không thể xóa bàn đang có khách hoặc đã đặt! Vui lòng Dọn bàn (Cây chổi) trước.";
            }
        }
        header("Location: dashboard.php?page=dat_ban"); exit;
    }
}

// ========================================================
// 4. XỬ LÝ DUYỆT PHIẾU ĐẶT BÀN TỪ WEB VÀO
// ========================================================
// A. Duyệt & Xếp Bàn
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_xep_ban'])) {
    $id_phieu = (int)$_POST['id_phieu'];
    $id_ban_chon = (int)$_POST['id_ban_chon'];

    // Lấy tên bàn vừa chọn
    $ten_ban_chon = $conn->query("SELECT ten_ban FROM ban_an WHERE id = $id_ban_chon")->fetch_assoc()['ten_ban'];

    // Cập nhật trạng thái Phiếu Đặt -> Đã Duyệt và lưu dấu vết tên bàn
    $conn->query("UPDATE phieu_dat_ban SET trang_thai = 'da_duyet', ghi_chu = CONCAT(ghi_chu, '\n[Quán đã xếp: ', '$ten_ban_chon', ']') WHERE id = $id_phieu");
    
    // ĐỒNG BỘ: Khóa cái bàn đó trên sơ đồ (Trạng thái = 2: Đã đặt)
    $conn->query("UPDATE ban_an SET trang_thai = 2 WHERE id = $id_ban_chon");

    $_SESSION['thong_bao'] = "Đã duyệt phiếu và Khóa bàn [$ten_ban_chon] thành công!";
    header("Location: dashboard.php?page=dat_ban&tab=yeu_cau"); exit;
}

// B. Từ chối / Hoàn thành phiếu
if (isset($_GET['action_phieu']) && isset($_GET['id_phieu'])) {
    $id_phieu = (int)$_GET['id_phieu'];
    
    if ($_GET['action_phieu'] == 'tu_choi') {
        $conn->query("UPDATE phieu_dat_ban SET trang_thai = 'tu_choi' WHERE id = $id_phieu");
        $_SESSION['loi'] = "Đã từ chối yêu cầu đặt bàn!";
        
    } elseif ($_GET['action_phieu'] == 'hoan_thanh') {
        // [CẬP NHẬT LOGIC]: Tự động DỌN BÀN khi hoàn tất phiếu đặt chỗ
        $phieu = $conn->query("SELECT ghi_chu FROM phieu_dat_ban WHERE id = $id_phieu")->fetch_assoc();
        if ($phieu && preg_match('/\[Quán đã xếp:\s*([^\]]+)\]/', $phieu['ghi_chu'], $matches)) {
            $ten_ban_cu = $conn->real_escape_string(trim($matches[1]));
            // Ép trạng thái bàn về 0 (Trống)
            $conn->query("UPDATE ban_an SET trang_thai = 0 WHERE TRIM(ten_ban) = '$ten_ban_cu'");
        }
        
        $conn->query("UPDATE phieu_dat_ban SET trang_thai = 'hoan_thanh' WHERE id = $id_phieu");
        $_SESSION['thong_bao'] = "Đã hoàn tất phiếu và tự động dọn bàn về trạng thái TRỐNG!";
    }
    header("Location: dashboard.php?page=dat_ban&tab=yeu_cau"); exit;
}

// ========================================================
// 5. TRUY VẤN DỮ LIỆU ĐỂ HIỂN THỊ
// ========================================================
// Lấy danh sách phiếu chờ duyệt (Sắp xếp: Chờ duyệt lên đầu -> Đã duyệt -> Khác)
$phieu_list = $conn->query("SELECT * FROM phieu_dat_ban ORDER BY CASE trang_thai WHEN 'cho_duyet' THEN 1 WHEN 'da_duyet' THEN 2 ELSE 3 END, ngay_den ASC, gio_den ASC");
$so_phieu_cho = $conn->query("SELECT COUNT(id) as c FROM phieu_dat_ban WHERE trang_thai = 'cho_duyet'")->fetch_assoc()['c'];

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'so_do';

// Lấy danh sách Sơ đồ Bàn
$ban_list = $conn->query("SELECT * FROM ban_an ORDER BY so_cho ASC, id ASC");
$tong_ban = 0; $ban_trong = 0; $ban_co_khach = 0; $ban_array = [];
if($ban_list && $ban_list->num_rows > 0) {
    while($b = $ban_list->fetch_assoc()) {
        $ban_array[] = $b;
        $tong_ban++;
        if($b['trang_thai'] == 0) $ban_trong++; else $ban_co_khach++;
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="text-dark fw-bold m-0"><i class="fas fa-chair me-2 text-primary"></i> Sơ Đồ Bàn Ăn</h4>
        <p class="text-muted small mt-1 mb-0">Quản lý không gian quán và trạng thái chỗ ngồi.</p>
    </div>
    <button class="btn btn-primary fw-bold shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addBanModal">
        <i class="fas fa-plus me-1"></i> Setup Bàn Mới
    </button>
</div>

<?php if(isset($_SESSION['thong_bao'])): ?>
    <div class="alert alert-success shadow-sm fw-bold"><i class="fas fa-check-circle me-1"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?></div>
<?php endif; ?>
<?php if(isset($_SESSION['loi'])): ?>
    <div class="alert alert-danger shadow-sm fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> <?= $_SESSION['loi']; unset($_SESSION['loi']); ?></div>
<?php endif; ?>


<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
        <ul class="nav nav-pills gap-2" id="banTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link <?= $active_tab == 'so_do' ? 'active' : '' ?> fw-bold rounded-pill" data-bs-toggle="tab" data-bs-target="#tab-so-do" type="button" onclick="history.replaceState(null, null, '?page=dat_ban&tab=so_do');">
                    <i class="fas fa-th-large me-1"></i> Sơ Đồ Bàn Ăn
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link <?= $active_tab == 'yeu_cau' ? 'active' : '' ?> fw-bold rounded-pill position-relative" data-bs-toggle="tab" data-bs-target="#tab-yeu-cau" type="button" onclick="history.replaceState(null, null, '?page=dat_ban&tab=yeu_cau');">
                    <i class="fas fa-clipboard-list me-1"></i> Yêu Cầu Đặt Chỗ
                    <?php if($so_phieu_cho > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light"><?= $so_phieu_cho ?></span>
                    <?php endif; ?>
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body bg-light p-4 rounded-bottom-4 tab-content mt-2">
        
        <div class="tab-pane fade <?= $active_tab == 'so_do' ? 'show active' : '' ?>" id="tab-so-do">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 bg-white text-center py-3 border-bottom border-primary border-4">
                        <h6 class="text-muted fw-bold text-uppercase mb-1">TỔNG SỐ BÀN</h6>
                        <h3 class="fw-bold text-dark mb-0"><?= $tong_ban ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 bg-white text-center py-3 border-bottom border-success border-4">
                        <h6 class="text-muted fw-bold text-uppercase mb-1">BÀN TRỐNG</h6>
                        <h3 class="fw-bold text-success mb-0"><?= $ban_trong ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 bg-white text-center py-3 border-bottom border-danger border-4">
                        <h6 class="text-muted fw-bold text-uppercase mb-1">ĐANG PHỤC VỤ / ĐÃ ĐẶT</h6>
                        <h3 class="fw-bold text-danger mb-0"><?= $ban_co_khach ?></h3>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <div class="row g-4">
                    <?php if(count($ban_array) > 0): foreach($ban_array as $ban): 
                        // 1. Màu sắc cho TRẠNG THÁI bàn (Trống / Có khách / Đã đặt)
                        if($ban['trang_thai'] == 0) {
                            $mau_nen = 'table-empty'; 
                            $icon = 'fas fa-check';
                            $chu = 'TRỐNG';
                        } elseif ($ban['trang_thai'] == 1) {
                            $mau_nen = 'table-occupied'; 
                            $icon = 'fas fa-utensils';
                            $chu = 'CÓ KHÁCH';
                        } else {
                            $mau_nen = 'table-booked'; 
                            $icon = 'fas fa-clock';
                            $chu = 'ĐÃ ĐẶT';
                        }

                        // 2. Màu sắc riêng cho SỐ CHỖ NGỒI
                        $badge_cho = 'bg-secondary';
                        if ($ban['so_cho'] == 2) $badge_cho = 'bg-info text-dark';
                        elseif ($ban['so_cho'] == 4) $badge_cho = 'bg-primary text-white';
                        elseif ($ban['so_cho'] == 6) $badge_cho = 'bg-success text-white';
                        elseif ($ban['so_cho'] == 8) $badge_cho = 'bg-warning text-dark';
                        elseif ($ban['so_cho'] >= 10) $badge_cho = 'bg-dark text-white';
                    ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6">
                        <div class="table-card <?= $mau_nen ?> text-center p-3 h-100 position-relative d-flex flex-column align-items-center justify-content-center shadow-sm rounded-4 border">
                            
                            <a href="#" class="position-absolute top-0 start-0 p-2 text-warning btn-edit-ban" 
                               data-bs-toggle="modal" data-bs-target="#editBanModal" 
                               data-id="<?= $ban['id'] ?>" data-ten="<?= $ban['ten_ban'] ?>" data-cho="<?= $ban['so_cho'] ?>" data-trangthai="<?= $ban['trang_thai'] ?>" title="Sửa thông tin bàn">
                                <i class="fas fa-edit fs-5"></i>
                            </a>

                            <?php if($ban['trang_thai'] == 0): ?>
                                <a href="dashboard.php?page=dat_ban&action=delete&id=<?= $ban['id'] ?>" class="position-absolute top-0 end-0 p-2 text-secondary hover-danger" title="Dẹp bàn này" onclick="return confirm('Bạn có chắc chắn muốn dẹp [<?= $ban['ten_ban'] ?>] không?');">
                                    <i class="fas fa-times-circle fs-5"></i>
                                </a>
                            <?php else: ?>
                                <a href="dashboard.php?page=dat_ban&action=reset&id=<?= $ban['id'] ?>" class="position-absolute top-0 end-0 p-2 text-success" title="Dọn bàn (Ép về Trống)" onclick="return confirm('Xác nhận dọn bàn [<?= $ban['ten_ban'] ?>] về trạng thái TRỐNG?');">
                                    <i class="fas fa-broom fs-5"></i>
                                </a>
                            <?php endif; ?>

                            <div class="table-icon-circle mb-3 mx-auto mt-3">
                                <i class="<?= $icon ?> fs-2"></i>
                            </div>
                            
                            <h6 class="fw-bold text-dark mb-2"><?= $ban['ten_ban'] ?></h6>
                            
                            <div class="mb-3">
                                <span class="badge <?= $badge_cho ?> px-3 py-1 shadow-sm" style="font-size: 0.8rem;">
                                    <i class="fas fa-users me-1"></i> <?= $ban['so_cho'] ?> Chỗ
                                </span>
                            </div>
                            
                            <div class="badge rounded-pill px-3 py-2 mt-auto w-100 shadow-sm <?= ($ban['trang_thai'] == 0) ? 'bg-success' : (($ban['trang_thai'] == 1) ? 'bg-danger' : 'bg-warning text-dark') ?>">
                                <?= $chu ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php endforeach; else: ?>
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-store-slash fa-4x text-muted opacity-50 mb-3"></i>
                            <h5 class="text-muted fw-bold">Quán chưa được setup bàn nào!</h5>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

       <!-- ======================================================== -->
        <!-- DANH SÁCH YÊU CẦU ĐẶT BÀN TỪ WEB (FIX ÉP KHUNG) -->
        <!-- ======================================================== -->
        <div class="tab-pane fade <?= $active_tab == 'yeu_cau' ? 'show active' : '' ?>" id="tab-yeu-cau">
            <div class="table-responsive bg-white rounded-4 shadow-sm border border-light">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3" style="width: 25%;">Khách Hàng</th>
                            <th class="text-nowrap" style="width: 15%;">Ngày Giờ Đặt</th>
                            <th class="text-center text-nowrap" style="width: 15%;">Số Lượng</th>
                            <th style="width: 20%;">Ghi chú / Yêu cầu</th>
                            <th class="text-center text-nowrap" style="width: 15%;">Trạng Thái</th>
                            <th class="text-center text-nowrap pe-4" style="width: 10%;">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($phieu_list && $phieu_list->num_rows > 0): while($p = $phieu_list->fetch_assoc()): 
                            $badge_tt = '';
                            if($p['trang_thai'] == 'cho_duyet') $badge_tt = '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> Chờ duyệt</span>';
                            elseif($p['trang_thai'] == 'da_duyet') $badge_tt = '<span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> Đã Xếp Bàn</span>';
                            elseif($p['trang_thai'] == 'hoan_thanh') $badge_tt = '<span class="badge bg-primary px-3 py-2 rounded-pill"><i class="fas fa-concierge-bell me-1"></i> Đã Phục vụ</span>';
                            else $badge_tt = '<span class="badge bg-secondary px-3 py-2 rounded-pill"><i class="fas fa-times me-1"></i> Đã Hủy</span>';
                        ?>
                        <tr>
                            <!-- 1. CỘT KHÁCH HÀNG -->
                            <td class="ps-4 py-3 text-nowrap">
                                <div class="fw-bold text-dark fs-6"><?= $p['ten_khach'] ?></div>
                                <div class="text-muted small mt-1"><i class="fas fa-phone-alt me-1"></i> <a href="tel:<?= $p['sdt'] ?>" class="text-decoration-none text-muted"><?= $p['sdt'] ?></a></div>
                            </td>
                            
                            <!-- 2. CỘT NGÀY GIỜ -->
                            <td class="text-nowrap">
                                <div class="fw-bold text-danger mb-1"><?= date('d/m/Y', strtotime($p['ngay_den'])) ?></div>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger"><i class="fas fa-clock me-1"></i> <?= date('H:i', strtotime($p['gio_den'])) ?></span>
                            </td>
                            
                            <!-- 3. CỘT SỐ LƯỢNG -->
                            <td class="text-center text-nowrap">
                                <span class="fs-5 fw-bold text-primary"><?= $p['so_nguoi'] ?> <i class="fas fa-user small ms-1"></i></span>
                            </td>
                            
                            <!-- 4. CỘT GHI CHÚ -->
                            <td class="text-muted small">
                                <?php
                                $ghi_chu_hien_thi = trim($p['ghi_chu']);
                                if(empty($ghi_chu_hien_thi)) {
                                    echo '<span class="text-black-50 fst-italic">Không có</span>';
                                } else {
                                    // Bọc nó trong một div d-inline-block để nó không bị kéo dài ra toàn bộ cột
                                    $ghi_chu_hien_thi = str_replace('[Quán đã xếp:', '<div class="badge bg-success bg-opacity-10 text-success border border-success mt-1 d-inline-block text-start"><i class="fas fa-check-circle me-1"></i> Đã xếp:', $ghi_chu_hien_thi);
                                    $ghi_chu_hien_thi = str_replace(']', '</div>', $ghi_chu_hien_thi);
                                    echo '<i>' . nl2br($ghi_chu_hien_thi) . '</i>';
                                }
                                ?>
                            </td>
                            
                            <!-- 5. CỘT TRẠNG THÁI -->
                            <td class="text-center text-nowrap"><?= $badge_tt ?></td>
                            
                            <!-- 6. CỘT THAO TÁC -->
                            <td class="text-end pe-4 text-nowrap">
                                <?php if($p['trang_thai'] == 'cho_duyet'): ?>
                                    <button class="btn btn-sm btn-success fw-bold rounded-pill shadow-sm mb-1 btn-xep-ban" 
                                            data-id="<?= $p['id'] ?>" data-ten="<?= $p['ten_khach'] ?>" data-so="<?= $p['so_nguoi'] ?>"
                                            data-bs-toggle="modal" data-bs-target="#xepBanModal" style="min-width: 95px;">
                                        Xếp Bàn
                                    </button>
                                    <a href="dashboard.php?page=dat_ban&tab=yeu_cau&action_phieu=tu_choi&id_phieu=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger fw-bold rounded-pill ms-1 mb-1">Từ chối</a>
                                
                                <?php elseif($p['trang_thai'] == 'da_duyet'): ?>
                                    <a href="dashboard.php?page=dat_ban&tab=yeu_cau&action_phieu=hoan_thanh&id_phieu=<?= $p['id'] ?>" class="btn btn-sm btn-primary fw-bold rounded-pill shadow-sm" style="min-width: 100px;"><i class="fas fa-check-double me-1"></i> Hoàn tất</a>
                                
                                <?php else: ?>
                                    <span class="text-muted small fw-bold bg-light px-3 py-2 rounded-pill d-inline-block border"><i class="fas fa-lock me-1"></i> Đã khóa</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/2833/2833095.png" width="80" class="mb-3 opacity-50">
                                    <h5 class="text-muted fw-bold">Chưa có yêu cầu đặt bàn nào từ khách hàng!</h5>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="addBanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-primary text-white border-0 rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i> Thêm Bàn Mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="dashboard.php?page=dat_ban" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Tên Bàn / Số Bàn <span class="text-danger">*</span></label>
                        <input type="text" name="ten_ban" class="form-control form-control-lg bg-light border-0" required placeholder="VD: Bàn số 1">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold text-secondary">Số chỗ ngồi <span class="text-danger">*</span></label>
                        <select name="so_cho" class="form-select form-select-lg bg-light border-0" required>
                            <option value="2">2 người (Cặp đôi)</option>
                            <option value="4" selected>4 người (Gia đình nhỏ)</option>
                            <option value="6">6 người (Gia đình lớn)</option>
                            <option value="8">8 người (Hội nhóm)</option>
                            <option value="10">10 người (Tiệc)</option>
                            <option value="12">12 người (VIP)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 rounded-bottom-4">
                    <button type="submit" name="btn_them_ban" class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm">Lưu Bàn</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editBanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-warning text-dark border-0 rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i> Sửa Thông Tin Bàn</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="dashboard.php?page=dat_ban" method="POST">
                <input type="hidden" name="id_ban" id="edit_id_ban">
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Tên Bàn <span class="text-danger">*</span></label>
                        <input type="text" name="ten_ban" id="edit_ten_ban" class="form-control form-control-lg bg-light border-0" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Số chỗ ngồi <span class="text-danger">*</span></label>
                        <select name="so_cho" id="edit_so_cho" class="form-select form-select-lg bg-light border-0" required>
                            <option value="2">2 người</option>
                            <option value="4">4 người</option>
                            <option value="6">6 người</option>
                            <option value="8">8 người</option>
                            <option value="10">10 người</option>
                            <option value="12">12 người</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold text-secondary">Trạng thái hiện tại <span class="text-danger">*</span></label>
                        <select name="trang_thai" id="edit_trang_thai" class="form-select form-select-lg bg-light border-0" required>
                            <option value="0" class="text-success fw-bold">🟢 Trống</option>
                            <option value="1" class="text-danger fw-bold">🔴 Đang phục vụ</option>
                            <option value="2" class="text-warning fw-bold">🟡 Đã đặt</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 rounded-bottom-4">
                    <button type="submit" name="btn_sua_ban" class="btn btn-warning px-4 fw-bold rounded-pill shadow-sm">Lưu Cập Nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="xepBanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-success text-white border-0 rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-clipboard-check me-2"></i> Duyệt Yêu Cầu & Xếp Bàn</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="dashboard.php?page=dat_ban" method="POST">
                <input type="hidden" name="id_phieu" id="xep_id_phieu">
                <div class="modal-body p-4">
                    <div class="alert alert-info border-info border-opacity-25 bg-info bg-opacity-10 mb-4 rounded-3 shadow-sm">
                        <i class="fas fa-user-circle me-2"></i> Khách hàng: <b id="xep_ten_khach" class="text-primary fs-6"></b><br>
                        <i class="fas fa-users me-2 mt-2"></i> Số lượng: <b id="xep_so_nguoi" class="text-danger fs-5"></b> người.
                    </div>
                    
                    <label class="form-label fw-bold text-secondary">Chọn bàn đang TRỐNG để gán <span class="text-danger">*</span></label>
                    <select name="id_ban_chon" class="form-select form-select-lg bg-light border-0 fw-bold text-dark shadow-sm" required>
                        <option value="">-- Click để chọn Bàn trống --</option>
                        <?php 
                        foreach($ban_array as $ban) {
                            if($ban['trang_thai'] == 0) {
                                echo "<option value='{$ban['id']}'>🟢 {$ban['ten_ban']} (Cho {$ban['so_cho']} người)</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="modal-footer bg-light border-0 rounded-bottom-4">
                    <button type="submit" name="btn_xep_ban" class="btn btn-success px-4 fw-bold rounded-pill shadow-sm w-100 py-3 fs-5">XÁC NHẬN XẾP BÀN NÀY</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // Đổ dữ liệu vào Modal Xếp Bàn
    document.querySelectorAll('.btn-xep-ban').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('xep_id_phieu').value = this.getAttribute('data-id');
            document.getElementById('xep_ten_khach').innerText = this.getAttribute('data-ten');
            document.getElementById('xep_so_nguoi').innerText = this.getAttribute('data-so');
        });
    });

    // Đổ dữ liệu vào Modal Sửa Bàn
    document.querySelectorAll('.btn-edit-ban').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_id_ban').value = this.getAttribute('data-id');
            document.getElementById('edit_ten_ban').value = this.getAttribute('data-ten');
            document.getElementById('edit_so_cho').value = this.getAttribute('data-cho');
            document.getElementById('edit_trang_thai').value = this.getAttribute('data-trangthai');
        });
    });
});
</script>