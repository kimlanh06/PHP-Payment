
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        .container {
            width: 400px;
            margin: 80px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            background: #2878d0;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>THANH TOÁN</h2>

    <form action="process.php" method="POST">

        <label>Số tiền:</label>
        <input type="number" name="amount"
               placeholder="Nhập số tiền" min="1"
               step="any" required>

        <label>Phương thức thanh toán:</label>
        <select name="payment">
            <option value="visa">Visa</option>
            <option value="momo">Momo</option>
            <option value="paypal">PayPal</option>
        </select>

        <button type="submit">Thanh toán</button>

    </form>
</div>

</body>
</html>
