<?php
// Hàm tính điểm tổng kết
function tinhDiem($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

// Hàm phân loại sinh viên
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

// Mảng 5 sinh viên
$sinhVien = [
    ["name" => "Trần Thị Khánh Linh", "class" => "CNTT1", "A11" => 8, "A12" => 9,   "A2" => 8.5],
    ["name" => "Nguyễn Phương Thu",   "class" => "CNTT1", "A11" => 7, "A12" => 6.5, "A2" => 7],
    ["name" => "Lê Thị Dậu",     "class" => "CNTT2", "A11" => 5, "A12" => 5.5, "A2" => 6],
    ["name" => "Phạm Thị Duyên",   "class" => "CNTT2", "A11" => 9, "A12" => 8.5, "A2" => 9.5],
    ["name" => "Hoàng Văn Em",  "class" => "CNTT3", "A11" => 4, "A12" => 3.5, "A2" => 4]
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập PHP</title>
</head>
<body>

<div align="center">

    <h3>Danh sách 5 sinh viên</h3>
    <table border="1" cellpadding="8" cellspacing="0">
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
            <td><?= $sv["name"] ?></td>
            <td><?= $sv["class"] ?></td>
            <td><?= $sv["A11"] ?></td>
            <td><?= $sv["A12"] ?></td>
            <td><?= $sv["A2"] ?></td>
            <td><?= $tongKet ?></td>
            <td><?= $loai ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>

    <h3>Nhập thông tin sinh viên</h3>
    <form method="POST">
        <p>Họ và tên: <input type="text" name="name"></p>
        <p>Lớp: <input type="text" name="class"></p>
        <p>Điểm A11 (30%): <input type="text" name="a11"></p>
        <p>Điểm A12 (30%): <input type="text" name="a12"></p>
        <p>Điểm A2 (40%):  <input type="text" name="a2"></p>
        <button type="submit">Tính điểm</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name  = trim($_POST["name"]);
        $class = trim($_POST["class"]);
        $a11   = $_POST["a11"];
        $a12   = $_POST["a12"];
        $a2    = $_POST["a2"];

        if ($name == "" || $class == "") {
            echo "<p>Lỗi: Không được để trống họ và tên hoặc lớp.</p>";
        } elseif (!is_numeric($a11) || !is_numeric($a12) || !is_numeric($a2)) {
            echo "<p>Lỗi: Điểm phải là số.</p>";
        } elseif ($a11 < 0 || $a11 > 10 || $a12 < 0 || $a12 > 10 || $a2 < 0 || $a2 > 10) {
            echo "<p>Lỗi: Điểm phải từ 0 đến 10.</p>";
        } else {
            $diemTK  = tinhDiem($a11, $a12, $a2);
            $xepLoai = phanLoai($diemTK);

            echo "<p><b>Kết quả:</b><br>";
            echo "Họ và tên: $name <br>";
            echo "Điểm tổng kết: $diemTK <br>";
            echo "Phân loại: $xepLoai</p>";
        }
    }
    ?>

</div>

</body>
</html>