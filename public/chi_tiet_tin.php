<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config/database.php';

// Bắt ID từ URL
$id_tin = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Lấy dữ liệu bài viết
$sql = "SELECT * FROM tin_tuc WHERE id = $id_tin AND trang_thai = 1";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    // Nếu không có bài viết -> Đá về trang chủ
    header("Location: index.php"); exit;
}

$tin = $result->fetch_assoc();

// Xử lý hình ảnh
$img_src = !empty($tin['hinh_anh']) ? "uploads/tin_tuc/".$tin['hinh_anh'] : "https://images.unsplash.com/photo-1544148103-0773bf10d330?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80";

// Lấy thêm 3 bài viết khác làm "Tin tức liên quan"
$sql_lien_quan = "SELECT * FROM tin_tuc WHERE trang_thai = 1 AND id != $id_tin ORDER BY ngay_dang DESC LIMIT 3";
$result_lien_quan = $conn->query($sql_lien_quan);
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>
<link rel="stylesheet" href="css/style.css">

<div class="menu-hero" style="background: url('<?= $img_src ?>') center/cover no-repeat; height: 45vh;">
    <div class="position-relative text-center text-white z-1 w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="background: rgba(0,0,0,0.6);">
        <span class="badge <?= $tin['loai_tin'] == 'Khuyến mãi' ? 'bg-danger' : 'bg-primary' ?> fs-6 rounded-pill px-4 py-2 mb-3 shadow-sm border border-white">
            <i class="<?= $tin['loai_tin'] == 'Khuyến mãi' ? 'fas fa-tag' : 'fas fa-newspaper' ?> me-2"></i> <?= $tin['loai_tin'] ?>
        </span>
    </div>
</div>

<main class="container mb-5" style="margin-top: -60px; z-index: 10; position: relative;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-5">
                <div class="card-body p-4 p-md-5 bg-white">
                    
                    <div class="text-center mb-4 pb-4 border-bottom">
                        <h1 class="fw-bold text-dark mb-3 lh-base" style="font-size: 2.2rem;"><?= htmlspecialchars($tin['tieu_de']) ?></h1>
                        <p class="text-muted fw-bold"><i class="far fa-clock text-warning me-1"></i> Đăng lúc: <?= date('H:i - d/m/Y', strtotime($tin['ngay_dang'])) ?> <span class="mx-2">|</span> <i class="fas fa-user-edit text-danger me-1"></i> Bởi: Pepper Restaurant</p>
                        
                        <div class="mt-4">
                            <a href="#" class="btn btn-sm btn-outline-primary rounded-circle mx-1" style="width: 35px; height: 35px; line-height: 22px;"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-info rounded-circle mx-1" style="width: 35px; height: 35px; line-height: 22px;"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-danger rounded-circle mx-1" style="width: 35px; height: 35px; line-height: 22px;"><i class="fas fa-link"></i></a>
                        </div>
                    </div>

                    <div class="mb-5 text-center">
                        <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($tin['tieu_de']) ?>" class="img-fluid rounded-4 shadow-sm w-100" style="max-height: 550px; object-fit: cover;">
                    </div>

                    <div class="blog-content text-dark" style="font-size: 1.15rem; line-height: 1.8; text-align: justify;">
                        <?= nl2br($tin['noi_dung']) ?>
                    </div>
                    
                    <div class="mt-5 text-center">
                        <a href="menu.php" class="btn btn-danger btn-lg rounded-pill fw-bold shadow-sm px-5 py-3 btn-hover-scale">
                            <i class="fas fa-utensils me-2"></i> KHÁM PHÁ THỰC ĐƠN NGAY
                        </a>
                    </div>
                    
                </div>
            </div>

            <?php if($result_lien_quan && $result_lien_quan->num_rows > 0): ?>
            <h4 class="fw-bold text-dark mb-4 border-start border-danger border-5 ps-3">Các tin tức khác</h4>
            <div class="row g-4 mb-5">
                <?php while($lq = $result_lien_quan->fetch_assoc()): 
                    $img_lq = !empty($lq['hinh_anh']) ? "uploads/tin_tuc/".$lq['hinh_anh'] : "https://via.placeholder.com/400x200?text=Pepper+Lunch";
                ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 food-card">
                        <img src="<?= $img_lq ?>" class="card-img-top object-fit-cover" style="height: 150px;">
                        <div class="card-body p-3 bg-white d-flex flex-column">
                            <h6 class="fw-bold text-dark mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= htmlspecialchars($lq['tieu_de']) ?>
                            </h6>
                            <p class="text-muted small mt-auto mb-0"><i class="far fa-clock me-1"></i><?= date('d/m/Y', strtotime($lq['ngay_dang'])) ?></p>
                            <a href="chi_tiet_tin.php?id=<?= $lq['id'] ?>" class="stretched-link"></a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>

        </div>
    </div>
</main>

<style>
/* CSS trang trí riêng cho trang bài viết */
.blog-content p { margin-bottom: 20px; }
.blog-content img { max-width: 100%; height: auto; border-radius: 12px; margin: 20px 0; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
.food-card { transition: transform 0.3s; cursor: pointer; }
.food-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
.btn-hover-scale { transition: transform 0.2s; }
.btn-hover-scale:hover { transform: scale(1.05); }
</style>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>
<?php ob_end_flush(); ?>    