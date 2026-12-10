
<?php
session_start();

$result = $_SESSION['result'] ?? "Chưa có giao dịch nào!";

unset($_SESSION['result']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả thanh toán</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        .container {
            width: 400px;
            margin: 100px auto;
            padding: 25px;
            background: white;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            color: green;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #2878d0;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>KẾT QUẢ THANH TOÁN</h2>

    <p>
        <?= htmlspecialchars($result) ?>
    </p>

    <a href="index.php">Quay lại</a>
</div>

</body>
</html>
