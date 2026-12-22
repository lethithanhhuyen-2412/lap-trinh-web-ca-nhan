<?php
// Khởi tạo biến lưu giá trị và thông báo lỗi
$fullname = $email = $subject = $message = "";
$errors = [];
$successMsg = "";

// Xử lý khi người dùng bấm nút Gửi liên hệ
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Lấy dữ liệu và làm sạch cơ bản
    $fullname = trim($_POST["fullname"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $subject  = $_POST["subject"] ?? "Hỗ trợ kỹ thuật";
    $message  = trim($_POST["message"] ?? "");

    // 1. Kiểm tra Họ tên không rỗng
    if ($fullname === "") {
        $errors["fullname"] = "Họ tên không được để trống.";
    }

    // 2. Kiểm tra Email đúng định dạng
    if ($email === "") {
        $errors["email"] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email không đúng định dạng.";
    }

    // 3. Kiểm tra Nội dung (không rỗng và từ 10 đến 500 ký tự)
    $msgLen = mb_strlen($message, "UTF-8");
    if ($message === "") {
        $errors["message"] = "Nội dung không được để trống.";
    } elseif ($msgLen < 10 || $msgLen > 500) {
        $errors["message"] = "Nội dung phải từ 10 đến 500 ký tự.";
    }

    // 4. Upload ảnh đại diện (3 kiểm tra bắt buộc)
    if (!isset($_FILES["avatar"]) || $_FILES["avatar"]["error"] === UPLOAD_ERR_NO_FILE) {
        // Kiểm tra 1: Đã chọn file chưa
        $errors["avatar"] = "Vui lòng chọn ảnh đại diện.";
    } elseif ($_FILES["avatar"]["error"] !== UPLOAD_ERR_OK) {
        $errors["avatar"] = "Có lỗi xảy ra khi tải ảnh lên.";
    } else {
        $fileTmp  = $_FILES["avatar"]["tmp_name"];
        $fileName = $_FILES["avatar"]["name"];
        $fileSize = $_FILES["avatar"]["size"];
        $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExt = ["jpg", "jpeg", "png", "gif", "webp"];
        $maxSize    = 2 * 1024 * 1024; // 2MB

        // Kiểm tra 2: Đúng định dạng ảnh chưa
        if (!in_array($ext, $allowedExt)) {
            $errors["avatar"] = "Chỉ chấp nhận file ảnh (JPG, JPEG, PNG, GIF, WEBP).";
        }
        // Kiểm tra 3: Dung lượng <= 2MB
        elseif ($fileSize > $maxSize) {
            $errors["avatar"] = "Dung lượng ảnh không được vượt quá 2MB.";
        }
    }

    // 5. Nếu không có lỗi -> Lưu file ảnh và hiển thị thông báo thành công
    if (empty($errors)) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Đặt tên file mới tránh trùng lặp
        $newFileName = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", basename($_FILES["avatar"]["name"]));
        $targetPath  = $uploadDir . $newFileName;

        if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetPath)) {
            $successMsg = "Gửi liên hệ thành công! Ảnh đại diện đã được lưu.";
            // Reset dữ liệu sau khi gửi thành công
            $fullname = $email = $message = "";
            $subject = "Hỗ trợ kỹ thuật";
        } else {
            $errors["avatar"] = "Không thể lưu ảnh vào thư mục uploads/.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Liên Hệ (PHP)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }
        h2 {
            text-align: center;
            color: #1f4e79;
            margin: 0 0 5px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #333;
            font-size: 14px;
        }
        input[type="text"],
        input[type="email"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
            font-family: inherit;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #1d70b8;
        }
        .input-error {
            border-color: #d9534f !important;
        }
        .error-msg {
            color: #d9534f;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        .success-msg {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #1d70b8;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #155a96;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Liên hệ</h2>
    <p class="subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <?php if ($successMsg !== ""): ?>
        <div class="success-msg"><?= htmlspecialchars($successMsg) ?></div>
    <?php endif; ?>

    <!-- Bắt buộc có enctype="multipart/form-data" để upload file -->
    <form action="" method="POST" enctype="multipart/form-data" novalidate>
        <!-- Họ tên -->
        <div class="form-group">
            <label for="fullname">Họ tên</label>
            <input type="text" id="fullname" name="fullname"
                   value="<?= htmlspecialchars($fullname) ?>"
                   class="<?= isset($errors['fullname']) ? 'input-error' : '' ?>"
                   placeholder="Nhập họ tên...">
            <?php if (isset($errors["fullname"])): ?>
                <span class="error-msg"><?= $errors["fullname"] ?></span>
            <?php endif; ?>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($email) ?>"
                   class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
                   placeholder="example@edu.vn">
            <?php if (isset($errors["email"])): ?>
                <span class="error-msg"><?= $errors["email"] ?></span>
            <?php endif; ?>
        </div>

        <!-- Chủ đề -->
        <div class="form-group">
            <label for="subject">Chủ đề</label>
            <select id="subject" name="subject">
                <option value="Hỗ trợ kỹ thuật" <?= $subject === "Hỗ trợ kỹ thuật" ? "selected" : "" ?>>Hỗ trợ kỹ thuật</option>
                <option value="Tư vấn dịch vụ" <?= $subject === "Tư vấn dịch vụ" ? "selected" : "" ?>>Tư vấn dịch vụ</option>
                <option value="Góp ý / Khiếu nại" <?= $subject === "Góp ý / Khiếu nại" ? "selected" : "" ?>>Góp ý / Khiếu nại</option>
            </select>
        </div>

        <!-- Upload ảnh đại diện -->
        <div class="form-group">
            <label for="avatar">Ảnh đại diện</label>
            <input type="file" id="avatar" name="avatar"
                   accept="image/*"
                   class="<?= isset($errors['avatar']) ? 'input-error' : '' ?>">
            <?php if (isset($errors["avatar"])): ?>
                <span class="error-msg"><?= $errors["avatar"] ?></span>
            <?php endif; ?>
        </div>

        <!-- Nội dung -->
        <div class="form-group">
            <label for="message">Nội dung</label>
            <textarea id="message" name="message" rows="4"
                      class="<?= isset($errors['message']) ? 'input-error' : '' ?>"
                      placeholder="Nhập nội dung liên hệ..."><?= htmlspecialchars($message) ?></textarea>
            <?php if (isset($errors["message"])): ?>
                <span class="error-msg"><?= $errors["message"] ?></span>
            <?php endif; ?>
        </div>

        <button type="submit">Gửi liên hệ</button>
    </form>
</div>

</body>
</html>