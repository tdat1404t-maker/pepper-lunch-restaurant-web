<?php
ob_start();
session_start();
require_once '../config/database.php';

// ========================================================
// XỬ LÝ LƯU FORM ỨNG TUYỂN VÀO DATABASE
// ========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_ung_tuyen'])) {
    $ho_ten = $conn->real_escape_string($_POST['ho_ten']);
    $gioi_tinh = $conn->real_escape_string($_POST['gioi_tinh']);
    $dien_thoai = $conn->real_escape_string($_POST['dien_thoai']);
    $email = $conn->real_escape_string($_POST['email']);
    $nam_sinh = (int)$_POST['nam_sinh'];
    $noi_dung = $conn->real_escape_string($_POST['noi_dung']);
    
    // Xử lý danh sách cửa hàng
    $cua_hang_str = '';
    if(!empty($_POST['cua_hang'])) {
        $cua_hang_str = $conn->real_escape_string(implode(', ', $_POST['cua_hang']));
    }

    // ĐÃ FIX: Xử lý Upload File CV (Làm thành KHÔNG BẮT BUỘC)
    $file_name = ''; // Mặc định là chuỗi rỗng nếu không nộp file
    
    // Kiểm tra xem ứng viên CÓ chọn file và file tải lên thành công không
    if(isset($_FILES['file_cv']) && $_FILES['file_cv']['error'] == 0 && $_FILES['file_cv']['size'] > 0) {
        $allowed_ext = ['pdf', 'doc', 'docx', 'jpg', 'png', 'jpeg'];
        $file_info = pathinfo($_FILES['file_cv']['name']);
        $file_ext = strtolower($file_info['extension']);
        
        if(in_array($file_ext, $allowed_ext)) {
            $file_name = time() . '_' . $dien_thoai . '.' . $file_ext;
            $upload_path = 'uploads/cv/' . $file_name; 
            move_uploaded_file($_FILES['file_cv']['tmp_name'], $upload_path);
        } else {
            $_SESSION['loi'] = "Chỉ chấp nhận file định dạng: PDF, WORD, JPG, PNG!";
            header("Location: tuyen_dung.php"); exit;
        }
    }
    // Chú ý: Đã xóa đoạn "else báo lỗi bắt buộc nộp file" ở đây

    // Lưu vào Database (Nếu không có file thì cột file_cv sẽ lưu chuỗi rỗng '')
    $sql = "INSERT INTO ung_vien (ho_ten, gioi_tinh, dien_thoai, email, nam_sinh, cua_hang_ung_tuyen, noi_dung, file_cv) 
            VALUES ('$ho_ten', '$gioi_tinh', '$dien_thoai', '$email', $nam_sinh, '$cua_hang_str', '$noi_dung', '$file_name')";
            
    if($conn->query($sql)) {
        $_SESSION['thong_bao'] = "Nộp hồ sơ thành công! BP. Nhân sự sẽ liên hệ bạn sớm nhất.";
    } else {
        $_SESSION['loi'] = "Lỗi hệ thống: " . $conn->error;
    }
    header("Location: tuyen_dung.php"); exit;
}
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>

<!-- BANNER -->
<div class="hero-recruitment mb-5">
    <div class="hero-overlay text-white text-center">
        <h1 class="display-4 fw-bold text-warning mb-3">GIA NHẬP ĐỘI NGŨ</h1>
        <h2 class="fw-bold">PEPPER LUNCH VIỆT NAM</h2>
        <p class="fs-5 mt-2">Trở thành mảnh ghép quan trọng tạo nên hương vị tuyệt hảo!</p>
    </div>
</div>

<div class="container mb-5" style="max-width: 1000px;">
    
    <?php if(isset($_SESSION['thong_bao'])): ?>
        <div class="alert alert-success shadow-sm fw-bold"><i class="fas fa-check-circle me-2"></i> <?= $_SESSION['thong_bao']; unset($_SESSION['thong_bao']); ?></div>
    <?php endif; ?>
    <?php if(isset($_SESSION['loi'])): ?>
        <div class="alert alert-danger shadow-sm fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> <?= $_SESSION['loi']; unset($_SESSION['loi']); ?></div>
    <?php endif; ?>

    <!-- JOB CARD -->
    <div class="card border-0 shadow-sm rounded-4 job-card mb-5">
        <div class="card-body p-4 p-md-5">
            <h4 class="fw-bold text-danger mb-4">[HCM] Nhà Hàng Pepper Lunch Tuyển Dụng Nhân Viên Nhà Hàng Part-Time</h4>
            
            <div class="row g-3 mb-4 border-bottom pb-4">
                <div class="col-sm-6 text-primary fw-bold"><i class="fas fa-dollar-sign me-2"></i> > 24.500đ/giờ</div>
                <div class="col-sm-6 fw-bold text-dark"><i class="fas fa-users me-2"></i> 30 Người</div>
                <div class="col-sm-6 fw-bold text-dark"><i class="fas fa-map-marker-alt me-2"></i> Hồ Chí Minh</div>
                <div class="col-sm-6 fw-bold text-dark"><i class="fas fa-clock me-2"></i> Part-Time / Full-Time</div>
            </div>

            <!-- NỘI DUNG MÔ TẢ CÔNG VIỆC -->
            <div class="job-details lh-lg">
                <h6 class="fw-bold text-dark mb-3">MÔ TẢ CÔNG VIỆC</h6>
                <ul class="text-muted mb-4">
                    <li>Địa điểm làm việc : Xem danh sách cửa hàng bên dưới form ứng tuyển.</li>
                    <li>Phục vụ : Mang món cho khách, đáp ứng những yêu cầu của khách hàng.</li>
                    <li>Đứng bếp : Trực tiếp nấu món cho khách (Được training trong quá trình làm việc).</li>
                    <li>Lấy order và thu ngân.</li>
                    <li>Thời gian làm việc : Ca sáng (9h-13h) | Ca giữa (11h-15h / 12h-16h) | Ca tối (16h-22h).</li>
                    <li>Thời gian linh hoạt, có thể tự chọn ca làm việc và ngày off trong tuần.</li>
                </ul>

                <h6 class="fw-bold text-dark mb-3">QUYỀN LỢI ĐƯỢC HƯỞNG</h6>
                <ul class="text-muted mb-4">
                    <li>Lương : <span class="fw-bold text-danger">24.500VND / tiếng</span> (Có thể tăng lên 28.500VND/tiếng theo năng lực).</li>
                    <li>Được hưởng incentives theo doanh thu sau khi được kiểm tra đánh giá.</li>
                    <li>Được hỗ trợ tiền gửi xe.</li>
                    <li>Cơ hội tích lũy kinh nghiệm trong môi trường nhà hàng chuyên nghiệp từ Nhật Bản.</li>
                </ul>

                <h6 class="fw-bold text-dark mb-3">YÊU CẦU KHÁC</h6>
                <ul class="text-muted">
                    <li>Năng động, nhanh nhẹn, hòa đồng với tập thể.</li>
                    <li>Có thể làm việc vào những ngày lễ, tết.</li>
                </ul>
            </div>
            
            <div class="text-center mt-5">
                <button class="btn btn-apply-submit fs-5 shadow-sm" data-bs-toggle="modal" data-bs-target="#applyModal">
                    ỨNG TUYỂN NGAY
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL FORM ỨNG TUYỂN HOÀN CHỈNH -->
<!-- ========================================== -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" style="margin-top: 30px;">
        <div class="modal-content border-0 shadow-lg">
            
            <div class="modal-header modal-header-custom p-4">
                <h5 class="modal-title fw-bold">[HCM] Nhà Hàng Pepper Lunch Tuyển Dụng Nhân Viên Nhà Hàng Part-Time</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="tuyen_dung.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4 p-md-5 bg-white" style="max-height: 65vh; overflow-y: auto; overflow-x: hidden;">
                    
                    <!-- Giới tính -->
                    <div class="mb-4 d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gioi_tinh" id="nam" value="Nam" required>
                            <label class="form-check-label fw-bold" for="nam"><i class="fas fa-male text-dark me-1"></i> Nam</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gioi_tinh" id="nu" value="Nữ" checked required>
                            <label class="form-check-label fw-bold" for="nu"><i class="fas fa-female text-dark me-1"></i> Nữ</label>
                        </div>
                    </div>

                    <!-- Thông tin cá nhân -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Họ tên<span class="text-danger">*</span></label>
                            <input type="text" name="ho_ten" class="form-control form-control-lg bg-white border" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Điện thoại<span class="text-danger">*</span></label>
                            <input type="text" name="dien_thoai" class="form-control form-control-lg bg-white border" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg bg-white border">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Năm sinh</label>
                            <select name="nam_sinh" class="form-select form-select-lg bg-white border" required>
                                <option value="">Năm sinh</option>
                                <?php for($i = date('Y') - 16; $i >= 1980; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Danh sách cửa hàng ứng tuyển -->
                    <div class="mb-4">
                        <label class="form-label fw-bold mb-3">Nhà hàng ứng tuyển</label>
                        <div class="p-4 bg-light border-start border-danger border-4 rounded-end">
                            
                            <h6 class="section-title">NHÀ HÀNG PEPPER LUNCH TẠI TP. HCM</h6>
                            <div class="row g-2 mb-4">
                                <?php
                                $stores_hcm = ['Trung Tâm Thương Mại Saigon Centre', 'Estella Place', 'Aeon Mall Tân Phú', 'Thiso Mall – Trường Chinh Phan Huy Ích', 'Parc Mall'];
                                foreach($stores_hcm as $store): ?>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="cua_hang[]" value="<?= $store ?>" id="st_<?= md5($store) ?>">
                                        <label class="form-check-label text-dark" for="st_<?= md5($store) ?>"><?= $store ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <h6 class="section-title">PEPPER LUNCH EXPRESS</h6>
                            <div class="row g-2 mb-4">
                                <?php
                                $stores_ex = ['Trung Tâm Thương Mại Giga Mall Thủ Đức', 'Trung Tâm Thương Mại Menas Mall Saigon Airport', 'Express Crescent Mall', 'Express Aeon Bình Tân'];
                                foreach($stores_ex as $store): ?>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="cua_hang[]" value="<?= $store ?>" id="st_<?= md5($store) ?>">
                                        <label class="form-check-label text-dark" for="st_<?= md5($store) ?>"><?= $store ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- ĐÃ BỔ SUNG PHẦN HÀ NỘI -->
                            <h6 class="section-title">PEPPER LUNCH TẠI HÀ NỘI</h6>
                            <div class="row g-2">
                                <?php
                                $stores_hn = ['Aeon Mall Long Biên', 'Vincom Center Trần Duy Hưng', 'TTTM AEON MALL Hà Đông', 'Hà Nội Centre'];
                                foreach($stores_hn as $store): ?>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="cua_hang[]" value="<?= $store ?>" id="st_<?= md5($store) ?>">
                                        <label class="form-check-label text-dark" for="st_<?= md5($store) ?>"><?= $store ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>

                        </div>
                    </div>

                    <!-- Giới thiệu bản thân -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Nội dung</label>
                        <!-- Đổi placeholder theo đúng hình mẫu -->
                        <textarea name="noi_dung" class="form-control bg-white border" rows="4" placeholder="Giới thiệu về bản thân..."></textarea>
                    </div>

                    <!-- Upload CV (KHÔNG BẮT BUỘC) -->
                    <div class="mb-2">
                        <!-- Đã bỏ dấu sao đỏ (*) ở đây -->
                        <label class="form-label fw-bold">File CV</label> 
                        <div class="upload-box position-relative overflow-hidden">
                            <i class="fas fa-cloud-upload-alt fa-3x text-secondary mb-2 opacity-50"></i>
                            <p class="mb-0 fw-bold text-dark" id="file-name-display"></p>
                            <!-- Chữ hướng dẫn giống y hình mẫu -->
                            <p class="small text-muted mt-2 mb-0">Hỗ trợ tập tin: : PDF, JPG, PNG, WORD</p>
                            <!-- ĐÃ BỎ THUỘC TÍNH required -->
                            <input type="file" name="file_cv" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor: pointer;" onchange="document.getElementById('file-name-display').innerText = this.files[0].name">
                        </div>
                    </div>

                </div>
                
                <!-- FOOTER SUBMIT -->
                <div class="modal-footer justify-content-center border-0 pb-4 bg-white">
                    <button type="submit" name="btn_ung_tuyen" class="btn btn-apply-submit w-auto px-5 shadow-sm">
                        <i class="fas fa-check-circle me-1"></i> Ứng Tuyển
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>
<?php ob_end_flush(); ?>

