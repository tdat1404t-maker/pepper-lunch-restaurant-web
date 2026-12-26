<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config/database.php';

// CHẶN NGƯỜI LẠ: Bắt buộc phải đăng nhập mới xem được lịch sử
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit;
}
$user_id = $_SESSION['user_id'];

// XỬ LÝ KHI KHÁCH GỬI ĐÁNH GIÁ (Lưu vào Database)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_gui_danh_gia'])) {
    $id_don = (int)$_POST['id_don'];
    $so_sao = (int)$_POST['rating'];
    $binh_luan = $conn->real_escape_string($_POST['binh_luan']);
    
    // Lưu đánh giá vào đơn hàng
    $conn->query("UPDATE don_hang SET so_sao = $so_sao, binh_luan = '$binh_luan' WHERE id = $id_don AND tai_khoan_id = $user_id");
    $_SESSION['thong_bao_ls'] = "Cảm ơn bạn đã đánh giá! Pepper Lunch rất vui vì được phục vụ bạn.";
    header("Location: lich_su_don.php"); exit;
}

// LẤY DANH SÁCH ĐƠN HÀNG CỦA KHÁCH NÀY (Mới nhất lên đầu)
$sql_don = "SELECT * FROM don_hang WHERE tai_khoan_id = $user_id ORDER BY ngay_dat DESC";
$danh_sach_don = $conn->query($sql_don);
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>
<link rel="stylesheet" href="css/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- CSS DÀNH RIÊNG CHO THANH TIMELINE VÀ ĐÁNH GIÁ SAO -->
<style>
.timeline-track { position: relative; margin: 40px 0 60px 0; height: 4px; background-color: #e9ecef; border-radius: 4px; }
.timeline-step { position: absolute; top: -15px; text-align: center; width: 30px; margin-left: -15px; }
.timeline-step .icon { 
    width: 35px; height: 35px; background: #fff; border: 3px solid #e9ecef; border-radius: 50%; 
    display: flex; align-items: center; justify-content: center; font-size: 14px; color: #adb5bd; 
    margin: 0 auto; position: relative; z-index: 2; transition: all 0.3s;
}
.timeline-step .text { position: absolute; top: 45px; left: 50%; transform: translateX(-50%); width: 100px; font-size: 0.8rem; font-weight: 700; color: #adb5bd; }

/* Trạng thái Hoàn thành / Active */
.timeline-step.active .icon { border-color: #dc3545; background-color: #dc3545; color: #fff; box-shadow: 0 0 10px rgba(220, 53, 69, 0.4); }
.timeline-step.active .text { color: #dc3545; }

/* Trạng thái Bị Hủy */
.timeline-step.cancel .icon { border-color: #6c757d; background-color: #6c757d; color: #fff; }
.timeline-step.cancel .text { color: #6c757d; }
.timeline-progress { position: absolute; top: 0; left: 0; height: 100%; background-color: #dc3545; border-radius: 4px; transition: width 0.5s ease; }

.order-card { transition: transform 0.2s; border: 1px solid #f1f1f1; }
.order-card:hover { border-color: #ffc107; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

/* CSS Hiệu ứng Đánh giá Ngôi Sao */
.rating-stars { display: flex; flex-direction: row-reverse; justify-content: center; gap: 5px; }
.rating-stars input { display: none; }
.rating-stars label { font-size: 2rem; color: #ddd; cursor: pointer; transition: 0.2s; }
.rating-stars input:checked ~ label, .rating-stars label:hover, .rating-stars label:hover ~ label { color: #ffc107; transform: scale(1.1); }
</style>

<main class="container" style="margin-top: 100px; min-height: 70vh; max-width: 900px;">
    
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h2 class="fw-bold text-dark m-0"><i class="fas fa-history text-danger me-2"></i> Lịch Sử Đơn Hàng</h2>
        <a href="menu.php" class="btn btn-warning fw-bold rounded-pill shadow-sm"><i class="fas fa-utensils me-1"></i> Đặt thêm món</a>
    </div>

    <!-- Thông báo đánh giá thành công -->
    <?php if(isset($_SESSION['thong_bao_ls'])): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({ icon: 'success', title: 'Thành Công!', text: '<?= $_SESSION['thong_bao_ls'] ?>', confirmButtonColor: '#28a745' });
            });
        </script>
        <?php unset($_SESSION['thong_bao_ls']); ?>
    <?php endif; ?>

    <?php if($danh_sach_don && $danh_sach_don->num_rows > 0): ?>
        
        <?php while($don = $danh_sach_don->fetch_assoc()): 
            $id_don = $don['id'];
            $tt = $don['trang_thai'];
            
            // XÁC ĐỊNH MỨC ĐỘ THANH TRẠNG THÁI (PROGRESS BAR)
            $progress_width = '0%';
            $step1 = $step2 = $step3 = $step4 = '';
            
            if ($tt == 'cho_xac_nhan') { $progress_width = '0%'; $step1 = 'active'; }
            elseif ($tt == 'dang_chuan_bi') { $progress_width = '33%'; $step1 = 'active'; $step2 = 'active'; }
            elseif ($tt == 'dang_giao') { $progress_width = '66%'; $step1 = 'active'; $step2 = 'active'; $step3 = 'active'; }
            elseif ($tt == 'hoan_thanh') { $progress_width = '100%'; $step1 = 'active'; $step2 = 'active'; $step3 = 'active'; $step4 = 'active'; }
            
            $is_tai_quan = strpos($don['ghi_chu'], '[ĂN TẠI QUÁN') !== false;
            $text_step3 = $is_tai_quan ? "Lên Món" : "Giao Hàng";
            $icon_step3 = $is_tai_quan ? "fa-concierge-bell" : "fa-motorcycle";

            $ghi_chu_sach = preg_replace('/\[.*?\]\s*/', '', $don['ghi_chu']);
            
            // LẤY CHI TIẾT CÁC MÓN TRONG ĐƠN NÀY
            $chitiet = $conn->query("SELECT c.*, m.ten_mon, m.hinh_anh FROM chi_tiet_don_hang c JOIN mon_an m ON c.mon_an_id = m.id WHERE c.don_hang_id = $id_don");
        ?>
        
        <div class="card bg-white rounded-4 shadow-sm mb-4 order-card overflow-hidden">
            
            <div class="card-header bg-light border-bottom p-3 d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge <?= $is_tai_quan ? 'bg-danger' : 'bg-warning text-dark' ?> rounded-pill px-3 py-2 me-2">
                        <i class="<?= $is_tai_quan ? 'fas fa-store' : 'fas fa-shopping-bag' ?> me-1"></i> <?= $is_tai_quan ? 'ĂN TẠI QUÁN' : 'MANG VỀ' ?>
                    </span>
                    <span class="fw-bold text-dark">Mã: #<?= $don['ma_don_hang'] ?></span>
                </div>
                <div class="text-muted small fw-bold">
                    <i class="fas fa-calendar-alt me-1"></i> <?= date('H:i - d/m/Y', strtotime($don['ngay_dat'])) ?>
                </div>
            </div>

            <div class="card-body p-4">
                
                <!-- TIMELINE THEO DÕI TRẠNG THÁI -->
                <?php if ($tt != 'da_huy'): ?>
                    <div class="timeline-track mx-4">
                        <div class="timeline-progress" style="width: <?= $progress_width ?>;"></div>
                        <div class="timeline-step <?= $step1 ?>" style="left: 0%;">
                            <div class="icon"><i class="fas fa-file-signature"></i></div><div class="text">Đã đặt</div>
                        </div>
                        <div class="timeline-step <?= $step2 ?>" style="left: 33%;">
                            <div class="icon"><i class="fas fa-fire"></i></div><div class="text">Bếp đang nấu</div>
                        </div>
                        <div class="timeline-step <?= $step3 ?>" style="left: 66%;">
                            <div class="icon"><i class="fas <?= $icon_step3 ?>"></i></div><div class="text"><?= $text_step3 ?></div>
                        </div>
                        <div class="timeline-step <?= $step4 ?>" style="left: 100%;">
                            <div class="icon"><i class="fas fa-check"></i></div><div class="text">Hoàn thành</div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="timeline-track mx-4 bg-danger bg-opacity-25">
                        <div class="timeline-progress bg-secondary" style="width: 100%;"></div>
                        <div class="timeline-step cancel" style="left: 50%;">
                            <div class="icon"><i class="fas fa-times"></i></div><div class="text text-danger">ĐƠN ĐÃ HỦY</div>
                        </div>
                    </div>
                <?php endif; ?>

                <hr class="border-secondary opacity-10 my-4">

                <!-- CHI TIẾT MÓN ĂN -->
                <?php while($mon = $chitiet->fetch_assoc()): 
                    $img = !empty($mon['hinh_anh']) ? "uploads/mon_an/" . $mon['hinh_anh'] : "https://via.placeholder.com/80";
                ?>
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= $img ?>" class="rounded-3 shadow-sm" width="60" height="60" style="object-fit: cover;">
                        <div class="ms-3 flex-grow-1">
                            <h6 class="fw-bold text-dark mb-1"><?= $mon['ten_mon'] ?></h6>
                            <div class="text-muted small">x<?= $mon['so_luong'] ?></div>
                        </div>
                        <div class="fw-bold text-danger fs-6"><?= number_format($mon['thanh_tien'], 0, ',', '.') ?>đ</div>
                    </div>
                <?php endwhile; ?>
                
                <!-- QUÀ TẶNG VOUCHER -->
                <?php if(strpos($don['ghi_chu'], '[QUÀ VOUCHER:') !== false): 
                    preg_match('/\[QUÀ VOUCHER: (.*?)\]/', $don['ghi_chu'], $m_qua);
                    $ten_qua = isset($m_qua[1]) ? str_replace('Trúng Vòng Quay: ', '', $m_qua[1]) : 'Quà tặng';
                ?>
                    <div class="d-flex justify-content-between align-items-center mt-2 p-2 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3">
                        <div><i class="fas fa-gift text-success me-2"></i> <span class="fw-bold text-success"><?= $ten_qua ?></span> <span class="badge bg-success ms-1">x1</span></div>
                        <span class="text-success fw-bold">0đ</span>
                    </div>
                <?php endif; ?>

                <?php if(!empty(trim($ghi_chu_sach))): ?>
                    <div class="mt-3 text-muted small fst-italic"><i class="fas fa-pen me-1"></i> Ghi chú: <?= $ghi_chu_sach ?></div>
                <?php endif; ?>
            </div>

            <!-- ======================================================== -->
            <!-- FOOTER CARD TỔNG TIỀN & TÍNH NĂNG ĐÁNH GIÁ (NẰM Ở ĐÂY) -->
            <!-- ======================================================== -->
            <div class="card-footer bg-white border-top p-3">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="small fw-bold text-secondary">Thanh toán: <?= $don['phuong_thuc_thanh_toan'] == 'tien_mat' ? 'Tiền mặt' : 'Chuyển khoản' ?></div>
                    <div class="text-end">
                        <span class="text-muted small fw-bold me-2">Thành tiền:</span>
                        <span class="text-danger fw-bold fs-4"><?= number_format($don['tong_tien'], 0, ',', '.') ?>đ</span>
                    </div>
                </div>

                <!-- CHỨC NĂNG ĐÁNH GIÁ (CHỈ HIỆN KHI ĐƠN ĐÃ HOÀN THÀNH) -->
                <?php if ($tt == 'hoan_thanh'): ?>
                    <?php if (empty($don['so_sao'])): ?>
                        
                        <!-- CHƯA ĐÁNH GIÁ -> HIỆN NÚT BẬT FORM -->
                        <button class="btn btn-warning w-100 fw-bold rounded-pill text-dark shadow-sm py-2" data-bs-toggle="collapse" data-bs-target="#reviewForm<?= $id_don ?>">
                            <i class="fas fa-star text-white me-1"></i> ĐÁNH GIÁ ĐƠN HÀNG
                        </button>
                        
                        <!-- FORM ĐÁNH GIÁ (Bị ẩn, bấm nút trên mới sổ ra) -->
                        <div class="collapse mt-3" id="reviewForm<?= $id_don ?>">
                            <div class="bg-light p-3 rounded-4 border">
                                <form action="lich_su_don.php" method="POST">
                                    <input type="hidden" name="id_don" value="<?= $id_don ?>">
                                    <div class="text-center mb-3">
                                        <p class="fw-bold mb-2 text-dark">Bạn cảm thấy bữa ăn thế nào?</p>
                                        <!-- Code Ngôi sao radio để khách chấm điểm -->
                                        <div class="rating-stars">
                                            <input type="radio" name="rating" id="star5_<?= $id_don ?>" value="5" required><label for="star5_<?= $id_don ?>"><i class="fas fa-star"></i></label>
                                            <input type="radio" name="rating" id="star4_<?= $id_don ?>" value="4"><label for="star4_<?= $id_don ?>"><i class="fas fa-star"></i></label>
                                            <input type="radio" name="rating" id="star3_<?= $id_don ?>" value="3"><label for="star3_<?= $id_don ?>"><i class="fas fa-star"></i></label>
                                            <input type="radio" name="rating" id="star2_<?= $id_don ?>" value="2"><label for="star2_<?= $id_don ?>"><i class="fas fa-star"></i></label>
                                            <input type="radio" name="rating" id="star1_<?= $id_don ?>" value="1"><label for="star1_<?= $id_don ?>"><i class="fas fa-star"></i></label>
                                        </div>
                                    </div>
                                    <textarea name="binh_luan" class="form-control mb-3 rounded-3" rows="2" placeholder="Chia sẻ trải nghiệm của bạn nhé... (Tùy chọn)"></textarea>
                                    <button type="submit" name="btn_gui_danh_gia" class="btn btn-dark w-100 fw-bold rounded-pill">GỬI ĐÁNH GIÁ</button>
                                </form>
                            </div>
                        </div>

                    <?php else: ?>
                        
                        <!-- NẾU ĐÃ ĐÁNH GIÁ RỒI -> IN LỜI KHEN RA (CHỖ MÀ BOSS HỎI ĐÂY NÈ) -->
                        <div class="bg-warning bg-opacity-10 border border-warning rounded-4 p-3 text-center mt-3">
                            <div class="text-warning fs-5 mb-1">
                                <?php for($i=1; $i<=5; $i++) echo ($i <= $don['so_sao']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                            </div>
                            <?php if(!empty($don['binh_luan'])): ?>
                                <span class="text-dark fw-bold fst-italic small">"<?= htmlspecialchars($don['binh_luan']) ?>"</span>
                            <?php endif; ?>
                            <div class="text-success small fw-bold mt-1"><i class="fas fa-check-circle me-1"></i> Đã gửi đánh giá</div>
                        </div>

                    <?php endif; ?>
                <?php endif; ?>

            </div>
        </div>

        <?php endwhile; ?>
    <?php else: ?>
        <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-light mt-4">
            <img src="https://cdn-icons-png.flaticon.com/512/2833/2833095.png" width="120" class="opacity-50 mb-3">
            <h4 class="fw-bold text-secondary">Bạn chưa có đơn hàng nào!</h4>
            <p class="text-muted mb-4">Hãy đặt món để trải nghiệm hương vị Bít tết xèo xèo nhé.</p>
            <a href="menu.php" class="btn btn-danger fw-bold rounded-pill px-5 py-3 shadow">ĐẶT MÓN NGAY</a>
        </div>
    <?php endif; ?>

</main>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>
<?php ob_end_flush(); ?>