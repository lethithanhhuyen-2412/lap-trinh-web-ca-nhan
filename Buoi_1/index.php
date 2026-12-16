<?php
$name = $_GET['name'] ?? 'Lê Thị Thanh Huyền'; // 
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Buổi 1 - Trang PHP đầu tiên</title>
</head>
<body>
    <h1>Xin chào, <?= $name ?>!</h1>
</body>
</html>
```[cite: 11, 12]