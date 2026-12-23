<?php
function tinhDiem($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

function phanLoai($diem) {
    if ($diem >= 8) {
        return "Giỏi";
    } elseif ($diem >= 6.5) {
        return "Khá";
    } elseif ($diem >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function chuanHoaChuoi($value) {
    return preg_replace('/\s+/', ' ', trim((string)$value));
}

function chuanHoaDiem($value) {
    return str_replace(',', '.', trim((string)$value));
}

$sinhVien = [
    ["name" => "Trần Thị Khánh Linh", "class" => "CNTT1", "A11" => 8, "A12" => 9,   "A2" => 8.5],
    ["name" => "Nguyễn Phương Thu",   "class" => "CNTT1", "A11" => 7, "A12" => 6.5, "A2" => 7],
    ["name" => "Lê Thị Dậu",          "class" => "CNTT2", "A11" => 5, "A12" => 5.5, "A2" => 6],
    ["name" => "Phạm Thị Duyên",      "class" => "CNTT2", "A11" => 9, "A12" => 8.5, "A2" => 9.5],
    ["name" => "Hoàng Văn Em",        "class" => "CNTT3", "A11" => 4, "A12" => 3.5, "A2" => 4]
];

$errors = [];
$old = [
    "name"  => "",
    "class" => "",
    "a11"   => "",
    "a12"   => "",
    "a2"    => ""
];
$ketQua = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Lấy và chuẩn hóa dữ liệu đầu vào
    $name  = chuanHoaChuoi($_POST["name"] ?? "");
    $class = strtoupper(chuanHoaChuoi($_POST["class"] ?? ""));
    $a11   = chuanHoaDiem($_POST["a11"] ?? "");
    $a12   = chuanHoaDiem($_POST["a12"] ?? "");
    $a2    = chuanHoaDiem($_POST["a2"] ?? "");

    $old = [
        "name"  => $name,
        "class" => $class,
        "a11"   => $a11,
        "a12"   => $a12,
        "a2"    => $a2
    ];

    if ($name === "") {
        $errors["name"] = "Vui lòng nhập họ và tên.";
    } elseif (mb_strlen($name, "UTF-8") < 2 || mb_strlen($name, "UTF-8") > 50) {
        $errors["name"] = "Họ và tên phải có độ dài từ 2 đến 50 ký tự.";
    }

    if ($class === "") {
        $errors["class"] = "Vui lòng nhập tên lớp.";
    } elseif (mb_strlen($class, "UTF-8") < 2 || mb_strlen($class, "UTF-8") > 20) {
        $errors["class"] = "Tên lớp phải từ 2 đến 20 ký tự.";
    } elseif (!preg_match('/^[A-Z0-9_-]+$/', $class)) {
        $errors["class"] = "Tên lớp chỉ được chứa chữ cái không dấu, số, '-' hoặc '_'.";
    }

    $cacDiem = [
        "a11" => ["label" => "Điểm A11", "val" => $a11],
        "a12" => ["label" => "Điểm A12", "val" => $a12],
        "a2"  => ["label" => "Điểm A2",  "val" => $a2]
    ];

    foreach ($cacDiem as $key => $item) {
        if ($item["val"] === "") {
            $errors[$key] = "Vui lòng nhập {$item['label']}.";
        } elseif (!is_numeric($item["val"])) {
            $errors[$key] = "{$item['label']} phải là một số hợp lệ.";
        } elseif ($item["val"] < 0 || $item["val"] > 10) {
            $errors[$key] = "{$item['label']} phải nằm trong khoảng từ 0 đến 10.";
        }
    }

    if (empty($errors)) {
        $a11Float = (float)$a11;
        $a12Float = (float)$a12;
        $a2Float  = (float)$a2;

        $diemTK  = tinhDiem($a11Float, $a12Float, $a2Float);
        $xepLoai = phanLoai($diemTK);

        $ketQua = [
            "name"    => $name,
            "class"   => $class,
            "a11"     => $a11Float,
            "a12"     => $a12Float,
            "a2"      => $a2Float,
            "diemTK"  => round($diemTK, 2),
            "xepLoai" => $xepLoai
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập PHP - Buổi 3</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 0 auto; }
        th, td { border: 1px solid #333; padding: 8px 12px; text-align: center; }
        .form-container { width: 420px; margin: 20px auto; text-align: left; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 4px; }
        .form-group input { width: 100%; padding: 6px; box-sizing: border-box; }
        .error { color: #d93025; font-size: 0.9em; margin-top: 4px; display: block; }
        .result-box { width: 420px; margin: 15px auto; padding: 12px; border: 1px solid #188038; background: #e6f4ea; text-align: left; }
    </style>
</head>
<body>

<div align="center">

    <h3>Danh sách 5 sinh viên</h3>
    <table>
        <tr>
            <th>Họ và tên</th>
            <th>Lớp</th>
            <th>A11 (30%)</th>
            <th>A12 (30%)</th>
            <th>A2 (40%)</th>
            <th>Tổng kết</th>
            <th>Phân loại</th>
        </tr>
        <?php foreach ($sinhVien as $sv): 
            $tongKet = tinhDiem($sv["A11"], $sv["A12"], $sv["A2"]);
            $loai    = phanLoai($tongKet);
        ?>
        <tr>
            <td><?= e($sv["name"]) ?></td>
            <td><?= e($sv["class"]) ?></td>
            <td><?= e($sv["A11"]) ?></td>
            <td><?= e($sv["A12"]) ?></td>
            <td><?= e($sv["A2"]) ?></td>
            <td><?= e($tongKet) ?></td>
            <td><?= e($loai) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>

    <h3>Nhập thông tin sinh viên</h3>
    <div class="form-container">
        <form method="POST" novalidate>
            <div class="form-group">
                <label for="name">Họ và tên:</label>
                <input type="text" id="name" name="name" value="<?= e($old['name']) ?>">
                <?php if (isset($errors["name"])): ?>
                    <span class="error"><?= e($errors["name"]) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="class">Lớp:</label>
                <input type="text" id="class" name="class" value="<?= e($old['class']) ?>">
                <?php if (isset($errors["class"])): ?>
                    <span class="error"><?= e($errors["class"]) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="a11">Điểm A11 (30%):</label>
                <input type="text" id="a11" name="a11" value="<?= e($old['a11']) ?>">
                <?php if (isset($errors["a11"])): ?>
                    <span class="error"><?= e($errors["a11"]) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="a12">Điểm A12 (30%):</label>
                <input type="text" id="a12" name="a12" value="<?= e($old['a12']) ?>">
                <?php if (isset($errors["a12"])): ?>
                    <span class="error"><?= e($errors["a12"]) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="a2">Điểm A2 (40%):</label>
                <input type="text" id="a2" name="a2" value="<?= e($old['a2']) ?>">
                <?php if (isset($errors["a2"])): ?>
                    <span class="error"><?= e($errors["a2"]) ?></span>
                <?php endif; ?>
            </div>

            <button type="submit">Tính điểm</button>
        </form>
    </div>

    <?php if ($ketQua !== null): ?>
        <div class="result-box">
            <b>Kết quả:</b><br>
            Họ và tên: <?= e($ketQua["name"]) ?><br>
            Lớp: <?= e($ketQua["class"]) ?><br>
            Điểm tổng kết: <?= e($ketQua["diemTK"]) ?><br>
            Phân loại: <?= e($ketQua["xepLoai"]) ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>