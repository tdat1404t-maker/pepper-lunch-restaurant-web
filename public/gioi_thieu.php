<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config/database.php';
?>

<?php include __DIR__ . '/../view/modules/header.php'; ?>

<!-- GỌI FILE CSS CHUNG VÀO ĐÂY -->
<link rel="stylesheet" href="css/style.css">

<!-- BANNER CHÍNH -->
<div class="about-hero mb-5">
    <div class="position-relative text-center text-white z-1 px-3">
        <h1 class="display-3 fw-bold mb-3 text-warning">Về Chúng Tôi</h1>
        <p class="fs-4">Khám phá hành trình tạo nên hương vị bít tết độc bản.</p>
    </div>
</div>

<main class="container my-5">
    
    <!-- PHẦN 1: GIỚI THIỆU CHUNG -->
    <div class="row justify-content-center mb-5 pb-4">
        <div class="col-lg-8 text-center">
            <h2 class="about-heading about-heading-center">Giới thiệu về Pepper Lunch</h2>
            <p class="about-text text-center mt-4">
                <b>Pepper Lunch</b> (ペッパーランチ Peppaa-ranchi) là mô hình nhà hàng chuyên về bít tết bắt nguồn từ Nhật Bản vào năm 1994. Nhà hàng được sáng lập bởi một đầu bếp người Nhật, <b>ông Kunio Ichinose</b> - người luôn mong muốn được phục vụ những món ăn nhanh, chất lượng hảo hạng mà không cần tốn nhiều thời gian để đào tạo đầu bếp phức tạp.
            </p>
        </div>
        <div class="col-lg-10 mt-4">
            <img src="images/ichinose.png" alt="Đầu bếp Kunio Ichinose" class="about-img" style="height: 500px; object-position: top;">
        </div>
    </div>

    <!-- PHẦN 2: CÂU CHUYỆN THƯƠNG HIỆU -->
    <div class="row align-items-center mb-5 pb-5">
        <div class="col-lg-6 pe-lg-5 mb-4 mb-lg-0">
            <h2 class="about-heading">Câu chuyện thương hiệu</h2>
            <p class="about-text mt-3">
                Pepper Lunch được thành lập bởi một đầu bếp được đào tạo bài bản, ông Kunio Ichinose. Ông tình cờ phát hiện ra một chiếc đĩa sắt được mệnh danh là <b>"chiếc đĩa ma thuật"</b> có khả năng làm nóng lên nhiệt độ cực cao chỉ trong thời gian cực ngắn. 
            </p>
            <p class="about-text">
                Khi ông dùng nó để phục vụ thịt bò xắt mỏng và cơm, món ăn trở nên hấp dẫn đến mức ông quyết định đưa nó vào thực đơn với tên gọi <b>"Cơm Bò Tiêu" (Beef Pepper Rice)</b>. Tầm nhìn của Ichinose là mang đến món bít tết ngon, phục vụ nhanh chóng với mức giá hợp lý cho những ai muốn ăn thịt mỗi ngày. Niềm đam mê mãnh liệt ấy đã trở thành động lực để Pepper Lunch mở rộng nhanh chóng khắp Châu Á và toàn thế giới.
            </p>
        </div>
        <div class="col-lg-6">
            <img src="images/com-bo-my-tieu-den-202302121550.png" alt="Bò xèo" class="about-img" style="height: 400px;">
        </div>
    </div>

    <!-- PHẦN 3: BẠN LÀ BẾP TRƯỞNG -->
    <div class="row align-items-center mb-5 pb-5 flex-column-reverse flex-lg-row">
        <div class="col-lg-6 mt-4 mt-lg-0">
            <img src="https://images.unsplash.com/photo-1558030006-450675393462?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Gia vị" class="about-img" style="height: 400px;">
        </div>
        <div class="col-lg-6 ps-lg-5">
            <h2 class="about-heading">Tại Pepper Lunch, bạn là Bếp Trưởng</h2>
            <p class="about-text mt-3">
                Chúng tôi mời bạn trải nghiệm niềm vui tự tay nấu bữa ăn theo ý thích của riêng mình! Các nguyên liệu tươi ngon nhất được chúng tôi sắp xếp trên chiếc <b>chảo sắt nóng rực (teppan)</b> độc quyền. 
            </p>
            <p class="about-text">
                Bạn sẽ được đắm chìm trong trải nghiệm ẩm thực trọn vẹn khi tự tay làm xèo xèo thức ăn của mình. Để tạo ra một sự biến tấu khác biệt, hãy thử kết hợp với các loại nước sốt được pha chế tinh tế của chúng tôi để tạo ra một hương vị mang đậm dấu ấn của riêng bạn!
            </p>
        </div>
    </div>

    <!-- PHẦN 4: BÍ QUYẾT LÀ GÌ? -->
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 pe-lg-5 mb-4 mb-lg-0">
            <h2 class="about-heading">Bí Quyết Nằm Ở Đâu?</h2>
            <p class="about-text mt-3">
                Với thiết kế độc đáo và được cấp bằng sáng chế tại Nhật Bản, chiếc đĩa sắt (hay còn gọi là teppan) chính là công thức thành công của Pepper Lunch. 
            </p>
            <p class="about-text">
                Sử dụng một loại bếp điện từ đặc biệt, đĩa sắt có thể <b>đạt đến nhiệt độ 260°C chỉ trong 70 giây</b> và duy trì độ nóng ở mức khoảng 80°C trong hơn 20 phút. Thịt được nướng ở khoảng nhiệt độ này luôn giữ được độ mềm, ngọt và mọng nước. Đĩa sắt cũng giúp giữ ấm thức ăn lâu hơn để thực khách có thể thưởng thức trọn vẹn hương vị của món ăn từ miếng đầu tiên đến miếng cuối cùng.
            </p>
            <a href="menu.php" class="btn btn-warning btn-lg rounded-pill fw-bold mt-3 px-4 shadow-sm">Khám Phá Thực Đơn Ngay <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
        <div class="col-lg-6">
            <img src="images/up-to-260.png" alt="Bí quyết chảo nóng" class="about-img" style="height: 400px;">
        </div>
    </div>

</main>

<?php include __DIR__ . '/../view/modules/footer.php'; ?>
<?php ob_end_flush(); ?>