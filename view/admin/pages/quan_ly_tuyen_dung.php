<?php
// ========================================================
// XỬ LÝ CẬP NHẬT TRẠNG THÁI ỨNG VIÊN
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cap_nhat_tt_uv'])) {
    $id_uv = (int)$_POST['id_uv'];
    $trang_thai = $conn->real_escape_string($_POST['trang_thai']);
    
    $conn->query("UPDATE ung_vien SET trang_thai = '$trang_thai' WHERE id = $id_uv");
    
    $_SESSION['thong_bao'] = "Đã cập nhật trạng thái ứng viên thành công!";
    header("Location: dashboard.php?page=quan_ly_tuyen_dung");
    exit;
}

// ========================================================
// XỬ LÝ XÓA HỒ SƠ
// ========================================================
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_xoa = (int)$_GET['id'];
    
    // Lấy tên file CV để xóa khỏi ổ cứng (Tránh rác máy chủ)
    $cv_query = $conn->query("SELECT file_cv FROM ung_vien WHERE id = $id_xoa")->fetch_assoc();
    if($cv_query && !empty($cv_query['file_cv'])) {
        $file_path = "../../public/uploads/cv/" . $cv_query['file_cv'];
        if(file_exists($file_path)) { unlink($file_path); }
    }
    
    $conn->query("DELETE FROM ung_vien WHERE id = $id_xoa");
    $_SESSION['thong_bao'] = "Đã xóa hồ sơ ứng viên!";
    header("Location: dashboard.php?page=quan_ly_tuyen_dung");
    exit;
}

// ========================================================
// LẤY DANH SÁCH ỨNG VIÊN MỚI NHẤT LÊN ĐẦU
// ========================================================
$ung_vien_list = $conn->query("SELECT * FROM ung_vien ORDER BY ngay_nop DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="text-dark fw-bold m-0"><i class="fas fa-id-badge me-2 text-danger"></i> Quản Lý Tuyển Dụng</h4>
        <p class="text-muted small mt-1 mb-0">Xem xét hồ sơ và liên hệ phỏng vấn nhân sự mới.</p>
    </div>
</div>

<?php if(isset($_SESSION['thong_bao'])): ?>
    <div class="alert alert-success shadow-sm fw-bold">
        <i class="fas fa-check-circle me-1"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Ngày nộp</th>
                        <th>Thông tin Ứng viên</th>
                        <th>Cửa hàng ứng tuyển</th>
                        <th>File CV</th>
                        <th>Trạng thái</th>
                        <th class="text-center pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($ung_vien_list && $ung_vien_list->num_rows > 0): 
                        while($uv = $ung_vien_list->fetch_assoc()): 
                            // Định dạng trạng thái
                            $badge_color = 'bg-primary';
                            if($uv['trang_thai'] == 'Mới') $badge_color = 'bg-danger';
                            if($uv['trang_thai'] == 'Đang xem xét') $badge_color = 'bg-warning text-dark';
                            if($uv['trang_thai'] == 'Hẹn phỏng vấn') $badge_color = 'bg-success';
                            if($uv['trang_thai'] == 'Từ chối') $badge_color = 'bg-secondary';
                    ?>
                    <tr>
                        <td class="ps-4 text-muted small">
                            <?= date('d/m/Y', strtotime($uv['ngay_nop'])) ?><br>
                            <?= date('H:i', strtotime($uv['ngay_nop'])) ?>
                        </td>
                        <td>
                            <div class="fw-bold text-dark fs-6"><?= $uv['ho_ten'] ?> <i class="fas <?= $uv['gioi_tinh'] == 'Nam' ? 'fa-mars text-primary' : 'fa-venus text-danger' ?> ms-1"></i></div>
                            <div class="text-muted small mt-1"><i class="fas fa-phone-alt me-1"></i> <?= $uv['dien_thoai'] ?></div>
                        </td>
                        <td>
                            <!-- Cắt ngắn chuỗi cửa hàng nếu quá dài -->
                            <div class="text-truncate" style="max-width: 250px;" title="<?= $uv['cua_hang_ung_tuyen'] ?>">
                                <i class="fas fa-store text-danger me-1"></i> <?= $uv['cua_hang_ung_tuyen'] ?>
                            </div>
                        </td>
                        <td>
                            <?php if(!empty($uv['file_cv'])): ?>
                                <!-- Link mở CV sang tab mới -->
                                <a href="../../public/uploads/cv/<?= $uv['file_cv'] ?>" target="_blank" class="btn btn-sm btn-outline-danger fw-bold rounded-pill">
                                    <i class="fas fa-file-pdf me-1"></i> Xem CV
                                </a>
                            <?php else: ?>
                                <span class="text-muted small">Không đính kèm</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $badge_color ?> px-2 py-1"><?= $uv['trang_thai'] ?></span>
                        </td>
                        <td class="text-center pe-4">
                            <!-- Nút mở Modal xem chi tiết -->
                            <button class="btn btn-sm btn-info text-white fw-bold rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#chiTietModal_<?= $uv['id'] ?>">
                                Duyệt <i class="fas fa-eye ms-1"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- ========================================== -->
                    <!-- MODAL CHI TIẾT & CHUYỂN TRẠNG THÁI -->
                    <!-- ========================================== -->
                    <div class="modal fade" id="chiTietModal_<?= $uv['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header bg-danger text-white border-0">
                                    <h5 class="modal-title fw-bold"><i class="fas fa-user-tie me-2"></i> Chi tiết Ứng viên: <?= $uv['ho_ten'] ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4 bg-light">
                                    <div class="row g-4">
                                        <!-- Cột Trái: Thông tin -->
                                        <div class="col-md-7">
                                            <div class="bg-white p-3 rounded-3 shadow-sm h-100 border">
                                                <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">THÔNG TIN CÁ NHÂN</h6>
                                                <p class="mb-2"><strong>Giới tính:</strong> <?= $uv['gioi_tinh'] ?></p>
                                                <p class="mb-2"><strong>Năm sinh:</strong> <?= $uv['nam_sinh'] ?></p>
                                                <p class="mb-2"><strong>Điện thoại:</strong> <a href="tel:<?= $uv['dien_thoai'] ?>" class="text-primary fw-bold text-decoration-none"><?= $uv['dien_thoai'] ?></a></p>
                                                <p class="mb-3"><strong>Email:</strong> <?= $uv['email'] ?: 'Không có' ?></p>
                                                
                                                <h6 class="fw-bold text-danger border-bottom pb-2 mb-3 mt-4">NGUYỆN VỌNG</h6>
                                                <p class="mb-2"><strong>Cửa hàng ứng tuyển:</strong><br><span class="text-muted"><?= str_replace(', ', '<br>• ', '• '.$uv['cua_hang_ung_tuyen']) ?></span></p>
                                                
                                                <p class="mb-2 mt-3"><strong>Giới thiệu bản thân:</strong></p>
                                                <div class="p-2 bg-light border rounded text-muted small" style="min-height: 80px;">
                                                    <?= nl2br($uv['noi_dung']) ?: 'Ứng viên không viết gì thêm.' ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Cột Phải: Trạng thái & CV -->
                                        <div class="col-md-5">
                                            <div class="bg-white p-3 rounded-3 shadow-sm h-100 border text-center">
                                                
                                                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">TÀI LIỆU (CV)</h6>
                                                <?php if(!empty($uv['file_cv'])): ?>
                                                    <i class="fas fa-file-invoice fa-4x text-danger mb-3 mt-2"></i><br>
                                                    <a href="../../public/uploads/cv/<?= $uv['file_cv'] ?>" target="_blank" class="btn btn-outline-danger w-100 fw-bold mb-4">
                                                        <i class="fas fa-download me-1"></i> Tải / Xem CV ngay
                                                    </a>
                                                <?php else: ?>
                                                    <i class="fas fa-folder-open fa-4x text-muted opacity-25 mb-3 mt-2"></i>
                                                    <p class="text-muted fw-bold mb-4">Không nộp CV</p>
                                                <?php endif; ?>

                                                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 mt-4">CẬP NHẬT TIẾN ĐỘ</h6>
                                                <form action="dashboard.php?page=quan_ly_tuyen_dung" method="POST">
                                                    <input type="hidden" name="id_uv" value="<?= $uv['id'] ?>">
                                                    <select name="trang_thai" class="form-select border-2 border-primary mb-3 fw-bold">
                                                        <option value="Mới" <?= $uv['trang_thai']=='Mới'?'selected':'' ?>>🔴 Hồ sơ mới (Chưa xem)</option>
                                                        <option value="Đang xem xét" <?= $uv['trang_thai']=='Đang xem xét'?'selected':'' ?>>🟡 Đang xem xét CV</option>
                                                        <option value="Hẹn phỏng vấn" <?= $uv['trang_thai']=='Hẹn phỏng vấn'?'selected':'' ?>>🟢 Hẹn phỏng vấn</option>
                                                        <option value="Từ chối" <?= $uv['trang_thai']=='Từ chối'?'selected':'' ?>>⚫ Từ chối / Không đạt</option>
                                                    </select>
                                                    <div class="d-flex gap-2">
                                                        <button type="submit" name="cap_nhat_tt_uv" class="btn btn-primary w-100 fw-bold">LƯU TRẠNG THÁI</button>
                                                        <a href="dashboard.php?page=quan_ly_tuyen_dung&action=delete&id=<?= $uv['id'] ?>" class="btn btn-danger px-3" title="Xóa hồ sơ" onclick="return confirm('Xóa vĩnh viễn hồ sơ này?');"><i class="fas fa-trash"></i></a>
                                                    </div>
                                                </form>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- KẾT THÚC MODAL -->

                    <?php endwhile; else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted"><img src="https://cdn-icons-png.flaticon.com/512/3585/3585596.png" width="60" class="mb-3 opacity-50"><br>Chưa có ai nộp hồ sơ ứng tuyển.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>