<?php
session_start();
require_once '../config/database.php';

// Lấy danh sách món ăn đã duyệt (8 món nổi bật)
$sql = "SELECT * FROM mon_an WHERE trang_thai = 1 ORDER BY id DESC LIMIT 8";
$result = $conn->query($sql);

// ==========================================================
// XỬ LÝ LẤY BANNER TỪ TRANG CÀI ĐẶT ADMIN
// ==========================================================
$cai_dat_he_thong = $conn->query("SELECT banner_trang_chu FROM cai_dat WHERE id = 1")->fetch_assoc();

// Hình dự phòng nếu Admin chưa tải ảnh lên
$link_banner_index = "images/banner.png"; 

if (!empty($cai_dat_he_thong['banner_trang_chu'])) {
    // Trỏ vào đúng thư mục lưu ảnh upload của Admin
    $link_banner_index = "uploads/banner/" . $cai_dat_he_thong['banner_trang_chu'];
}

// Lấy tin tức
$sql_tin = "SELECT * FROM tin_tuc WHERE trang_thai = 1 ORDER BY ngay_dang DESC LIMIT 10";
$result_tin = $conn->query($sql_tin);
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>
<link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">

<!-- ========================================================== -->
<!-- BANNER CHÍNH CỦA BOSS (ĐÃ FIX ĐỂ NHẬN HÌNH TỪ ADMIN) -->
<!-- ========================================================== -->
<section class="hero-banner" 
         style="height: 104vh; 
                background: url('<?= $link_banner_index ?>') bottom center / cover no-repeat;
                margin-top: 0; 
                position: relative;">
</section>

<!-- ========================================================== -->
<!-- CÁC SECTION BÊN DƯỚI (GIỮ NGUYÊN 100% GIAO DIỆN CỦA BOSS) -->
<!-- ========================================================== -->
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">

<section class="about-section custom-yellow-bg py-5">
    <div class="container-fluid px-lg-5">
        <div class="row align-items-center">
            
            <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
                <div id="pepperSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3500">
                    <div class="carousel-inner px-4">
                        <div class="carousel-item active">
                            <div class="d-flex align-items-center justify-content-center gap-3">
                                <div class="img-left-wrapper"><img src="images/4.jpg" class="img-left shadow" alt="Pic 4"></div>
                                <div class="img-right-wrapper"><img src="images/1.jpg" class="img-right shadow-lg" alt="Pic 1"></div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex align-items-center justify-content-center gap-3">
                                <div class="img-left-wrapper"><img src="images/1.jpg" class="img-left shadow" alt="Pic 1"></div>
                                <div class="img-right-wrapper"><img src="images/2.jpg" class="img-right shadow-lg" alt="Pic 2"></div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex align-items-center justify-content-center gap-3">
                                <div class="img-left-wrapper"><img src="images/2.jpg" class="img-left shadow" alt="Pic 2"></div>
                                <div class="img-right-wrapper"><img src="images/3.jpg" class="img-right shadow-lg" alt="Pic 3"></div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex align-items-center justify-content-center gap-3">
                                <div class="img-left-wrapper"><img src="images/3.jpg" class="img-left shadow" alt="Pic 3"></div>
                                <div class="img-right-wrapper"><img src="images/4.jpg" class="img-right shadow-lg" alt="Pic 4"></div>
                            </div>
                        </div>
                    </div>
                    
                    <button class="carousel-control-prev custom-nav-btn" type="button" data-bs-target="#pepperSlider" data-bs-slide="prev">
                        <i class="fas fa-arrow-left text-dark"></i>
                    </button>
                    <button class="carousel-control-next custom-nav-btn" type="button" data-bs-target="#pepperSlider" data-bs-slide="next">
                        <i class="fas fa-arrow-right text-dark"></i>
                    </button>
                </div>
            </div>

            <div class="col-lg-6 ps-lg-5 pe-lg-5 text-content-box">
                <p class="mb-4 text-dark fs-5 fw-semibold">
                    Pepper Lunch (ペッパーランチ Peppaa-ranchi) là mô hình nhà hàng chuyên về bít tết bắt nguồn từ Nhật Bản vào năm 1994.
                </p>
                <p class="mb-5 text-dark fs-5 fw-semibold">
                    Nhà hàng được sáng lập bởi một đầu bếp người Nhật, ông Kunio Ichinose là người luôn mong muốn được phục vụ những món ăn nhanh, chất lượng mà không cần tốn nhiều thời gian để đào tạo đầu bếp.
                </p>

                <div class="links-group mt-4">
                    <a href="gioi_thieu.php" class="d-flex justify-content-between align-items-center text-dark text-decoration-none border-bottom border-dark border-2 py-3 link-hover">
                        <span class="fw-bold fs-5">Câu chuyện thương hiệu </span>
                        <i class="fas fa-arrow-right text-danger"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="news-section pt-5 pb-3 bg-light">
    <div class="container">
        
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-2">
            <div>
                <h2 class="fw-bold text-uppercase text-danger mb-0"><i class="fas fa-fire me-2"></i>Tin Tức & Ưu Đãi</h2>
                <p class="text-muted small mt-1 mb-0">Cập nhật ngay những chương trình khuyến mãi hấp dẫn nhất từ Pepper Lunch!</p>
            </div>
            <a href="#" class="btn btn-outline-danger btn-sm rounded-pill fw-bold px-3">Xem tất cả <i class="fas fa-arrow-right ms-1"></i></a>
        </div>

        <div class="d-flex flex-nowrap overflow-x-auto gap-4 pb-4 custom-x-scroll px-2">
            <?php if ($result_tin && $result_tin->num_rows > 0): ?>
                <?php while($tin = $result_tin->fetch_assoc()): ?>
                    
                    <div class="news-item-scroll" style="min-width: 320px; max-width: 320px;">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 food-card">
                            
                            <div class="position-relative">
                                <?php $img_src = !empty($tin['hinh_anh']) ? "uploads/tin_tuc/".$tin['hinh_anh'] : "https://via.placeholder.com/400x200?text=Pepper+Lunch"; ?>
                                <img src="<?= $img_src ?>" class="card-img-top object-fit-cover" style="height: 180px;" alt="...">
                                
                                <span class="position-absolute top-0 start-0 m-3 badge <?= $tin['loai_tin'] == 'Khuyến mãi' ? 'bg-danger' : 'bg-primary' ?> fs-6 shadow">
                                    <?= $tin['loai_tin'] ?>
                                </span>
                            </div>
                            
                            <div class="card-body p-4 d-flex flex-column bg-white">
                                <p class="text-muted small mb-2 fw-bold"><i class="far fa-clock me-1"></i> <?= date('d/m/Y', strtotime($tin['ngay_dang'])) ?></p>
                                
                                <h5 class="fw-bold text-dark mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 48px;">
                                    <?= $tin['tieu_de'] ?>
                                </h5>
                                
                                <div class="mt-auto pt-3 border-top">
                                   <!-- ĐÃ THÊM: ?id=<?= $tin['id'] ?> -->
                                   <a href="chi_tiet_tin.php?id=<?= $tin['id'] ?>" class="text-danger fw-bold text-decoration-none stretched-link">Đọc chi tiết <i class="fas fa-angle-double-right ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center w-100 py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="80" class="opacity-25 mb-3">
                    <h5 class="text-muted fw-bold">Hiện chưa có chương trình ưu đãi nào mới!</h5>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<main class="container pt-3 pb-2" id="thuc_don">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h2 class="fw-bold text-uppercase">Thực Đơn Nổi Bật</h2>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-3">
        <?php if ($result->num_rows > 0): ?>
            <?php while($mon = $result->fetch_assoc()): 
                $img_src = $mon['hinh_anh'];
                if (!filter_var($img_src, FILTER_VALIDATE_URL) && !empty($img_src)) {
                    $img_src = "uploads/mon_an/" . $img_src; 
                }
                if (empty($img_src)) { $img_src = "https://via.placeholder.com/400x300?text=No+Image"; }
            ?>
                <div class="col">
                    <div class="card product-card h-100 shadow-sm border-0 rounded-4 overflow-hidden food-card">
                        
                        <img src="<?= $img_src ?>" class="card-img-top object-fit-cover" alt="<?= $mon['ten_mon'] ?>" style="height: 220px;">
                        
                        <div class="card-body text-center d-flex flex-column p-4">
                            <h5 class="card-title fw-bold mb-3 text-dark"><?= $mon['ten_mon'] ?></h5>
                            <p class="product-price mt-auto mb-3 fw-bold text-danger fs-5"><?= number_format($mon['gia'], 0, ',', '.') ?>đ</p>
                            
                           <?php if(isset($_SESSION['user_id'])): ?>
                            <form action="add_to_cart.php" method="POST">
                                <input type="hidden" name="id_mon" value="<?= $mon['id'] ?>">
                                <button type="submit" class="btn btn-warning fw-bold w-100 rounded-pill text-dark shadow-sm btn-add-cart">
                                    <i class="fas fa-cart-plus me-1"></i> Đặt Món
                                </button>
                            </form>
                            <?php else: ?>
                            <a href="login.php" class="btn btn-outline-danger fw-bold w-100 rounded-pill shadow-sm" 
                               onclick="return confirm('Vui lòng đăng nhập để đặt món nhé!');">
                                <i class="fas fa-lock me-1"></i> Đăng Nhập Để Đặt
                            </a>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Chưa có món ăn nào.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<section class="store-locator-section bg-white pt-2 pb-0 mb-0 border-top">
    <div class="container-fluid px-lg-5">
        
        <div class="row g-0 border rounded-4 overflow-hidden shadow-sm">
            
            <div class="col-lg-5 bg-light p-4 p-lg-5 store-list-container custom-scrollbar-y" style="max-height: 600px; overflow-y: auto;">
                
                <h5 class="text-danger fw-bold mb-4 text-uppercase sticky-top bg-light pb-2 pt-1" style="z-index: 10;">NHÀ HÀNG PEPPER LUNCH TẠI TP. HCM</h5>
                <div class="row g-4 mb-5">
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">TTTM Saigon Centre</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>GH L5-04 Lầu 5, 67 Lê Lợi, Quận 1, TP. HCM</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">Thiso Mall – Trường Chinh</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Gian hàng L3-09, Tầng 3, 385 Phan Huy Ích, Gò Vấp, TP. HCM</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">Parc Mall</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Gian hàng L2 tầng 3, 547 – 549 Tạ Quang Bửu, P4, Q8, TP.HCM</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">Estella Place</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>L3-03, Số 88 đường Song Hành, Phường An Phú, Quận 2, TP.HCM</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">Aeon Mall Tân Phú</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Lầu 3, Số 30 Bờ Bao Tân Thắng, Quận Tân Phú, TP.HCM</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                </div>

                <h5 class="text-danger fw-bold mb-4 text-uppercase sticky-top bg-light pb-2 pt-1" style="z-index: 10;">PEPPER LUNCH EXPRESS</h5>
                <div class="row g-4 mb-5">
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">TTTM Menas Mall Saigon Airport</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Tầng 5, Yum Food Village, 60A Trường Sơn, Q.Tân Bình, TP.HCM</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">TTTM Giga Mall Thủ Đức</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>L3-06 Asiana Food Town, Lầu 3, 240 Phạm Văn Đồng, TP. Thủ Đức</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">Express Crescent Mall</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Lầu 5 - TTTM Crescent Mall - 101 Tôn Dật Tiên, Quận 7, TP.HCM</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">Express Aeon Bình Tân</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Khu foodcourt Tầng 2, 1 Đường Số 17A, Bình Tân, TP.HCM</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                </div>

                <h5 class="text-danger fw-bold mb-4 text-uppercase sticky-top bg-light pb-2 pt-1" style="z-index: 10;">PEPPER LUNCH TẠI HÀ NỘI</h5>
                <div class="row g-4">
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">Vincom Center Trần Duy Hưng</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Tầng 5, đường Trần Duy Hưng, Cầu Giấy, Hà Nội</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">TTTM AEON MALL Hà Đông</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Tầng 1, T1-49, KĐT Dương Nội, Hà Đông, Hà Nội</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">Hà Nội Centre</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Tầng B2, 175 Nguyễn Thái Học, Ba Đình, Hà Nội</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                    <div class="col-sm-6 store-item">
                        <h6 class="fw-bold text-dark">Aeon Mall Long Biên</h6>
                        <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt text-danger me-2"></i>Tầng 3 – Số 27 đường Cổ Linh, Long Biên, Hà Nội</p>
                        <p class="small text-danger fw-bold"><i class="fas fa-phone-alt me-2"></i>0869 500 348</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7" style="height: 600px;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.278964348574!2d106.7011400147491!3d10.790085492312218!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317528b495200001%3A0xcb065163ed8e02d8!2sSaigon%20Centre!5e0!3m2!1svi!2s!4v1689000000000!5m2!1svi!2s" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            
        </div>
    </div>
</section>

<!-- ================= GIỎ HÀNG NỔI BÊN NGOÀI (CHỈ HIỆN KHI CÓ MÓN) ================= -->
<?php 
$tong_so_luong = 0;
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $id => $item) { $tong_so_luong += $item['so_luong']; }
}
if($tong_so_luong > 0): 
?>
<a href="menu.php" class="btn-floating-cart text-decoration-none">
    <i class="fas fa-shopping-cart fs-4 text-dark"></i>
    <span class="cart-badge shadow-sm"><?= $tong_so_luong ?></span>
</a>
<?php endif; ?>

<!-- NHÚNG FOOTER VÀ SCRIPT BOOTSTRAP -->
<?php include __DIR__ . '/../view/modules/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var menu = document.querySelector('header') || document.querySelector('.main-navbar');
        
        if(menu) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    menu.classList.add('navbar-scrolled', 'bg-white', 'shadow-sm');
                    menu.classList.remove('bg-transparent');
                } else {
                    menu.classList.remove('navbar-scrolled', 'bg-white', 'shadow-sm');
                    menu.classList.add('bg-transparent');
                }
            });
        }
    });
</script>
<?php ob_end_flush(); ?>