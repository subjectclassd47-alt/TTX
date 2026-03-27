<?php
global $year, $plan_url, $guide_url, $start_time, $end_time;
require_once 'common/common.php';
require_once 'common/basic_function.php';

session_start();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="TS THPT chuyên KHTN">
    <meta property="og:description" content="Tuyển sinh THPT chuyên Khoa học Tự nhiên">
    <meta property="og:image" content="./image/hus_logo.webp">
    <meta property="og:url" content="https://tschuyenkhtn.hus.vnu.edu.vn">

    <title>TS THPT chuyên KHTN</title>
    <link rel="icon" type="image/webp" href="./image/hus_logo.webp">
    <link rel="stylesheet" href="styles/common.css">
</head>

<body>

<div class="center-container">
    <div class="message-box">
        <div id="message-title">
            TUYỂN SINH THPT CHUYÊN KHOA HỌC TỰ NHIÊN NĂM <?php echo $year; ?> <!-- Thay thế năm -->
        </div>
        <div class="message-details">
            <p>- Thí sinh cần đọc kỹ <a href="<?php echo $plan_url; ?>" target="_blank" rel="noopener noreferrer">Kế
                    hoạch tuyển sinh của Nhà trường</a> và <a href="<?php echo $guide_url; ?>" target="_blank"
                                                              rel="noopener noreferrer">Hướng dẫn đăng ký dự thi</a>.
            </p>

            <div class="divider"></div>

            <div style="margin-left: 20px;">
                <p style="margin: 0; text-indent: -20px;">
                    - Thời gian nộp hồ sơ đăng ký dự thi: từ
                    <span class="highlight-blue-bold"><?php echo $start_time; ?></span> đến
                    <span class="highlight-blue-bold"><?php echo $end_time; ?></span>
                </p>
                <p class="highlight-red" style="margin: 0; text-indent: -20px;">
                    &#160; Các hồ sơ đăng ký ngoài thời gian trên sẽ không được hệ thống ghi nhận.
                </p>
            </div>

            <?php
            /// Đăng ký dự thi
            // echo '<div class="button-container">
            //         <button id="agreeButton" class="agree-button">Đăng ký dự thi</button>
            //     </div>' ;
            /// Thông báo hết hạn đăng ký
            echo '<div class="notice-box">';
            echo '  <div class="button-container">
                                <button id="hetthoihan" class="agree-button">ĐÃ HẾT THỜI HẠN ĐĂNG KÝ HỒ SƠ</button>
                            </div>';
            // echo '<p class="center-tag">Thông tin dự thi (gồm <span class="highlight-blue-bold">Số báo danh</span>, <span class="highlight-blue-bold">Phòng thi</span>, <span class="highlight-blue-bold">Địa điểm thi</span>) sẽ được công bố từ ngày <span class="highlight-blue-bold">20/5/2025</span></p>
            // <span class="highlight-red-bold-center">Thí sinh quay lại trang này sau để tra cứu thông tin dự thi của mình.</span>';
            echo '</div>';
            ?>
            <div class="divider"></div>
            <div class="main-actions">
                <div class="upload-section">
                    <p>Tra cứu</p>
                    <div class="upload-links">
                        <?php
                        echo '<a href="loading.php?target=student_status.php" rel="noopener noreferrer">- Trạng thái hồ sơ</a></br>';
                        echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="noplaianh.php" rel="noopener noreferrer" style="color: red"> + Thí sinh nộp lại ảnh bấm vào đây</a></br>';
                        // echo '<a href="." target="_blank" rel="noopener noreferrer" class="disabled">- Thông tin dự thi</a></br>';
                        echo '<a href="loading.php?target=registration_num.php" rel="noopener noreferrer">- Thông tin dự thi</a><br>';

                        // echo '<a href="." rel="noopener noreferrer" class="disabled">- Kết quả thi</a></br>';
                        echo '<a href="loading.php?target=student_score.php" rel="noopener noreferrer">- Kết quả thi</a><br>';

//                        echo '<a href="loading.php?target=ketquaphuckhao.php" rel="noopener noreferrer" class="disabled>- Kết quả phúc khảo</a><br>';

                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        display_footer()
        ?>
    </div>
</div>
<script>
    const targetUrl = 'http://tschuyen.hus.vnu.edu.vn/dk/';
    const button = document.getElementById('agreeButton');
    button.addEventListener('click', function () {
        window.location.href = targetUrl;
    });
</script>
</body>
</html>
