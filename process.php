
<?php
session_start();

// Lớp cha trừu tượng
abstract class Payment {
    abstract public function pay($amount);
}

// Thanh toán bằng Visa
class VisaPayment extends Payment {
    public function pay($amount) {
        return "Thanh toán Visa thành công: $amount VNĐ";
    }
}

// Thanh toán bằng Momo
class MomoPayment extends Payment {
    public function pay($amount) {
        return "Thanh toán Momo thành công: $amount VNĐ";
    }
}

// Thanh toán bằng PayPal
class PaypalPayment extends Payment {
    public function pay($amount) {
        return "Thanh toán PayPal thành công: $amount VNĐ";
    }
}

// Nhận dữ liệu từ form
$amount = $_POST['amount'] ?? 0;
$payment = $_POST['payment'] ?? '';

// Kiểm tra dữ liệu
if (!is_numeric($amount) || $amount <= 0) {
    $_SESSION['result'] = "Số tiền không hợp lệ!";
} else {

    // Chọn phương thức thanh toán
    switch ($payment) {
        case "visa":
            $obj = new VisaPayment();
            break;

        case "momo":
            $obj = new MomoPayment();
            break;

        case "paypal":
            $obj = new PaypalPayment();
            break;

        default:
            $_SESSION['result'] = "Phương thức thanh toán không hợp lệ!";
            header("Location: result.php");
            exit;
    }

    // Gọi phương thức pay()
    $_SESSION['result'] = $obj->pay($amount);
}

header("Location: result.php");
exit;
?>
