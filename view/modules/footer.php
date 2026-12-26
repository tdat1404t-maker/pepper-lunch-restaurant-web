<?php
// Gọi thông tin cài đặt hệ thống từ Database
if (!isset($conn)) { require_once __DIR__ . '/../../config/database.php'; }

$cai_dat = $conn->query("SELECT * FROM cai_dat WHERE id = 1");
$thong_tin = [];
if ($cai_dat && $cai_dat->num_rows > 0) {
    $thong_tin = $cai_dat->fetch_assoc();
} else {
    // Dữ liệu dự phòng nếu bảng cài đặt bị trống
    $thong_tin = [
        'ten_nha_hang' => 'Pepper Restaurant',
        'sdt_hotline' => '0869 500 348',
        'dia_chi' => 'Đang cập nhật...',
        'email' => 'cskh@pepper-lunch.vn',
        'gio_mo_cua' => '09:00 - 22:00'
    ];
}
?>

<!-- ================= BẮT ĐẦU FOOTER ================= -->
<footer class="footer-custom text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row gy-5">
            
            <!-- CỘT 1: THƯƠNG HIỆU & MẠNG XÃ HỘI -->
            <div class="col-lg-4 col-md-6 pe-lg-5">
                <!-- IN TÊN NHÀ HÀNG TỪ DATABASE -->
                <h3 class="fw-bold text-warning mb-3 text-uppercase"><i class="fas fa-fire me-2"></i><?= htmlspecialchars($thong_tin['ten_nha_hang']) ?></h3>
                <p class="text-muted" style="line-height: 1.8; text-align: justify;">
                    Trải nghiệm nghệ thuật bít tết Nhật Bản trên chiếc chảo sắt nóng Teppan độc quyền. Tự tay làm xèo xèo thức ăn và thưởng thức trọn vẹn hương vị tinh hoa!
                </p>
                <div class="social-links mt-4">
                    <a href="#" class="btn btn-outline-light rounded-circle text-white me-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-light rounded-circle text-white me-2"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light rounded-circle text-white me-2"><i class="fab fa-tiktok"></i></a>
                    <a href="#" class="btn btn-outline-light rounded-circle text-white"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- CỘT 2: KHÁM PHÁ (MENU LINK) -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold text-white mb-4 position-relative footer-heading">Khám Phá</h5>
                <ul class="list-unstyled footer-links">
                    <li class="mb-3"><a href="index.php" class="text-muted text-decoration-none"><i class="fas fa-angle-right text-warning me-2"></i> Trang chủ</a></li>
                    <li class="mb-3"><a href="gioi_thieu.php" class="text-muted text-decoration-none"><i class="fas fa-angle-right text-warning me-2"></i> Về chúng tôi</a></li>
                    <li class="mb-3"><a href="menu.php" class="text-muted text-decoration-none"><i class="fas fa-angle-right text-warning me-2"></i> Thực đơn</a></li>
                    <li class="mb-3"><a href="khuyen_mai.php" class="text-muted text-decoration-none"><i class="fas fa-angle-right text-warning me-2"></i> Khuyến mãi</a></li>
                    <li class="mb-3"><a href="tuyen_dung.php" class="text-muted text-decoration-none"><i class="fas fa-angle-right text-warning me-2"></i> Tuyển dụng</a></li>
                </ul>
            </div>

            <!-- CỘT 3: THÔNG TIN LIÊN HỆ TỪ CÀI ĐẶT DATABASE -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold text-white mb-4 position-relative footer-heading">Liên Hệ</h5>
                <ul class="list-unstyled text-muted">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="fas fa-map-marker-alt text-warning mt-1 me-3 fs-5"></i>
                        <span><?= htmlspecialchars($thong_tin['dia_chi']) ?></span>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="fas fa-phone-alt text-warning mt-1 me-3 fs-5"></i>
                        <span>Hotline: <strong class="text-white fs-6"><?= htmlspecialchars($thong_tin['sdt_hotline']) ?></strong></span>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="fas fa-envelope text-warning mt-1 me-3 fs-5"></i>
                        <span><?= htmlspecialchars($thong_tin['email']) ?></span>
                    </li>
                    <li class="d-flex align-items-start">
                        <i class="fas fa-clock text-warning mt-1 me-3 fs-5"></i>
                        <span>Giờ mở cửa: <?= htmlspecialchars($thong_tin['gio_mo_cua']) ?></span>
                    </li>
                </ul>
            </div>

            <!-- CỘT 4: NHẬN BẢN TIN (NEWSLETTER) -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold text-white mb-4 position-relative footer-heading">Nhận Ưu Đãi</h5>
                <p class="text-muted small mb-3">Nhận ngay voucher 50.000đ khi đăng ký nhận bản tin từ chúng tôi!</p>
                <form action="login.php" method="POST">
                    <div class="input-group">
                        <input type="email" class="form-control bg-dark border-secondary text-white shadow-none" placeholder="Email của bạn..." required>
                        <button class="btn btn-warning fw-bold text-dark px-3" type="submit"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </form>
            </div>

        </div>

        <!-- ĐƯỜNG KẺ NGANG -->
        <hr class="border-secondary mt-5 mb-4" style="opacity: 0.3;">
        
        <!-- BẢN QUYỀN & THANH TOÁN -->
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <p class="text-muted small mb-0">&copy; <?= date('Y') ?> <?= htmlspecialchars($thong_tin['ten_nha_hang']) ?>. Đã đăng ký bản quyền.</p>
            </div>
            <div class="col-md-6 text-center text-md-end text-muted fs-4">
                <i class="fab fa-cc-visa me-3 opacity-50 hover-opacity-100 transition" title="Visa"></i>
                <i class="fab fa-cc-mastercard me-3 opacity-50 hover-opacity-100 transition" title="Mastercard"></i>
                <i class="fab fa-cc-jcb me-3 opacity-50 hover-opacity-100 transition" title="JCB"></i>
                <i class="fab fa-cc-paypal opacity-50 hover-opacity-100 transition" title="PayPal"></i>
            </div>
        </div>
    </div>
</footer>

<!-- SCRIPT CỦA BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>