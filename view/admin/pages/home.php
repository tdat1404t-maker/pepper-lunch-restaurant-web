<?php
// LẤY SỐ LIỆU CHO 4 THẺ TỔNG QUAN
$tong_mon = $conn->query("SELECT COUNT(*) as tong FROM mon_an")->fetch_assoc()['tong'] ?? 0;
$tong_don = $conn->query("SELECT COUNT(*) as tong FROM don_hang")->fetch_assoc()['tong'] ?? 0;
$don_cho = $conn->query("SELECT COUNT(*) as tong FROM don_hang WHERE trang_thai = 'cho_xac_nhan'")->fetch_assoc()['tong'] ?? 0;
$doanh_thu = $conn->query("SELECT SUM(tong_tien) as tong FROM don_hang WHERE trang_thai = 'hoan_thanh'")->fetch_assoc()['tong'] ?? 0;

// LẤY DỮ LIỆU DOANH THU 7 NGÀY GẦN NHẤT CHO BIỂU ĐỒ
$chart_labels = [];
$chart_data =[];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days")); 
    $chart_labels[] = date('d/m', strtotime($date)); 
    $sql_chart = "SELECT SUM(tong_tien) as total FROM don_hang WHERE DATE(ngay_dat) = '$date' AND trang_thai = 'hoan_thanh'";
    $res = $conn->query($sql_chart)->fetch_assoc();
    $chart_data[] = $res['total'] ? (int)$res['total'] : 0;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="text-dark fw-bold m-0"><i class="fas fa-chart-line me-2"></i> Tổng quan hệ thống</h4>
</div>

<div class="row g-3 mb-4"> 
    <div class="col-md-3">
        <div class="card text-white bg-primary border-0 rounded-1 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase small fw-bold mb-1"><i class="fas fa-money-bill-wave"></i> Doanh thu</div>
                        <div class="fs-4 fw-bold"><?= number_format($doanh_thu, 0, ',', '.') ?>đ</div>
                    </div>
                    <i class="fas fa-wallet fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success border-0 rounded-1 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase small fw-bold mb-1"><i class="fas fa-bell"></i> Đơn chờ duyệt</div>
                        <div class="fs-4 fw-bold"><?= $don_cho ?></div>
                    </div>
                    <i class="fas fa-clipboard-list fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning border-0 rounded-1 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase small fw-bold mb-1"><i class="fas fa-shopping-cart"></i> Tổng đơn</div>
                        <div class="fs-4 fw-bold"><?= $tong_don ?></div>
                    </div>
                    <i class="fas fa-boxes fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-danger border-0 rounded-1 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase small fw-bold mb-1"><i class="fas fa-utensils"></i> Tổng món ăn</div>
                        <div class="fs-4 fw-bold"><?= $tong_mon ?></div>
                    </div>
                    <i class="fas fa-hamburger fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold py-3 border-bottom">
                <i class="fas fa-chart-bar text-primary me-1"></i> Biểu đồ doanh thu 7 ngày qua
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>

   <!-- Cột Tóm tắt nhanh (Chiếm 4 phần) -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100 rounded-4">
            <div class="card-header bg-white fw-bold py-3 border-bottom d-flex justify-content-between align-items-center rounded-top-4">
                <span><i class="fas fa-history text-danger me-1"></i> Đơn hàng vừa chốt</span>
                <a href="dashboard.php?page=don_hang" class="badge bg-primary text-decoration-none">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush rounded-bottom-4">
                    <?php
                    // LẤY 5 ĐƠN HÀNG MỚI NHẤT TỪ DATABASE
                    $sql_hoat_dong = "SELECT ma_don_hang, ten_khach_hang, tong_tien, ngay_dat, trang_thai 
                                      FROM don_hang 
                                      ORDER BY ngay_dat DESC LIMIT 5";
                    $hoat_dong = $conn->query($sql_hoat_dong);

                    if($hoat_dong && $hoat_dong->num_rows > 0): 
                        while($hd = $hoat_dong->fetch_assoc()):
                            
                            // Tạo icon và màu sắc cho từng trạng thái
                            $icon_status = '';
                            $color_status = '';
                            switch($hd['trang_thai']) {
                                case 'cho_xac_nhan': $icon_status = 'fa-clock'; $color_status = 'text-warning'; break;
                                case 'dang_chuan_bi': $icon_status = 'fa-fire'; $color_status = 'text-info'; break;
                                case 'dang_giao': $icon_status = 'fa-motorcycle'; $color_status = 'text-primary'; break;
                                case 'hoan_thanh': $icon_status = 'fa-check-circle'; $color_status = 'text-success'; break;
                                case 'da_huy': $icon_status = 'fa-times-circle'; $color_status = 'text-danger'; break;
                            }

                            // Tính thời gian trôi qua (Ví dụ: 5 phút trước)
                            $thoi_gian_dat = strtotime($hd['ngay_dat']);
                            $thoi_gian_hien_tai = time();
                            $phut_truoc = round(abs($thoi_gian_hien_tai - $thoi_gian_dat) / 60);
                            
                            if ($phut_truoc < 60) {
                                $time_text = $phut_truoc . ' phút trước';
                            } elseif ($phut_truoc < 1440) {
                                $time_text = round($phut_truoc / 60) . ' giờ trước';
                            } else {
                                $time_text = date('d/m', $thoi_gian_dat);
                            }
                    ?>
                        
                        <li class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- Chấm màu trạng thái -->
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas <?= $icon_status ?> <?= $color_status ?> fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold text-dark"><?= htmlspecialchars($hd['ten_khach_hang']) ?></h6>
                                    <small class="text-muted"><i class="fas fa-receipt me-1"></i><?= $hd['ma_don_hang'] ?> • <?= $time_text ?></small>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-danger d-block"><?= number_format($hd['tong_tien'], 0, ',', '.') ?>đ</span>
                            </div>
                        </li>

                    <?php endwhile; else: ?>
                        <li class="list-group-item px-4 py-5 text-center text-muted">
                            <i class="fas fa-box-open fa-2x opacity-50 mb-2"></i><br>
                            Hôm nay chưa có đơn hàng nào.
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar', 
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets:[{
                label: 'Doanh thu (VNĐ)',
                data: <?= json_encode($chart_data) ?>,
                backgroundColor: 'rgba(52, 152, 219, 0.7)', 
                borderColor: 'rgba(41, 128, 185, 1)', 
                borderWidth: 1, borderRadius: 4 
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: function(value) { return value.toLocaleString('vi-VN') + ' đ'; } }
                }
            }
        }
    });
</script>