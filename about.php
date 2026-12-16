<?php
// Thông tin cá nhân (Điền thông tin thật của bạn)
$hoTen = "Nguyễn Văn A";
$mssv = "20210001";
$lop = "CNTT-K66";

// Danh sách các dự án đã làm (trong đó có dự án Lập trình Web hiện tại)
$duAn = [
    [
        "ten" => "Chủ đề 6: Hệ Thống Quản Lý Sự Kiện / Câu Lạc Bộ Sinh Viên (Dự án Lập trình Web)",
        "vaiTro" => "Giao diện / Form (View, CSS, Validation) & Phát triển module Quản lý Câu lạc bộ",
        "congNghe" => "HTML5, CSS3, JavaScript, PHP (PDO), MySQL",
        "chucNang" => [
            "Thêm câu lạc bộ mới (thiết kế form nhập liệu, kiểm tra validation dữ liệu).",
            "Chỉnh sửa thông tin câu lạc bộ.",
            "Xóa câu lạc bộ.",
            "Xem danh sách và chi tiết câu lạc bộ.",
            "Quản lý danh sách thành viên và ban tổ chức của câu lạc bộ."
        ]
    ],
    [
        "ten" => "Website Giới thiệu & Tin tức Sinh viên (Dự án Web tĩnh)",
        "vaiTro" => "Thiết kế giao diện Frontend",
        "congNghe" => "HTML, CSS, JavaScript",
        "chucNang" => [
            "Xây dựng bố cục giao diện chuẩn CSS Box Model.",
            "Thiết kế trang chủ, danh sách bài viết và biểu mẫu liên hệ."
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu bản thân - <?= htmlspecialchars($hoTen, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Hồ sơ Cá nhân - Học phần Lập trình Web</h1>

        <h2>1. Thông tin bản thân</h2>
        <div class="card">
            <p><strong>Họ và tên:</strong> <?= htmlspecialchars($hoTen, ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Mã sinh viên:</strong> <?= htmlspecialchars($mssv, ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Lớp:</strong> <?= htmlspecialchars($lop, ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <h2>2. Các dự án đã thực hiện</h2>
        <ul>
            <?php foreach ($duAn as $da): ?>
                <li>
                    <h3><?= htmlspecialchars($da['ten'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><strong>Vai trò đảm nhận:</strong> <?= htmlspecialchars($da['vaiTro'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Công nghệ sử dụng:</strong> <?= htmlspecialchars($da['congNghe'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Chi tiết công việc & chức năng:</strong></p>
                    <ul style="margin-top: 6px; padding-left: 20px; list-style: disc;">
                        <?php foreach ($da['chucNang'] as $cn): ?>
                            <li style="border: none; background: none; padding: 2px 0; margin: 0;">
                                <?= htmlspecialchars($cn, ENT_QUOTES, 'UTF-8') ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php endforeach; ?>
        </ul>

        <h2>3. Hồ sơ môi trường phát triển (PHP & MySQL)</h2>
        <p>Kết quả kiểm tra phiên bản PHP 8.5.13 và MariaDB/MySQL trên localhost:</p>
        <img src="env_version.png" alt="Kiểm tra phiên bản PHP và MySQL" class="env-img">
    </div>
</body>
</html>