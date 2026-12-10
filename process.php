<?php
session_start();

abstract class Payment
{
    abstract public function pay($amount);
}

class VisaPayment extends Payment
{
    public function pay($amount)
    {
        return "Visa thanh toán thành công: " . number_format($amount) . " VNĐ";
    }
}

class MomoPayment extends Payment
{
    public function pay($amount)
    {
        return "MoMo thanh toán thành công: " . number_format($amount) . " VNĐ";
    }
}

class PaypalPayment extends Payment
{
    public function pay($amount)
    {
        return "PayPal thanh toán thành công: " . number_format($amount) . " VNĐ";
    }
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $result = "Không có dữ liệu gửi lên!";
} else {
    $amount = $_POST["amount"] ?? "";
    $payment = $_POST["payment"] ?? "";

    if (!is_numeric($amount) || (float) $amount <= 0) {
        $result = "Số tiền không hợp lệ!";
    } else {
        switch ($payment) {
            case "visa":
                $processor = new VisaPayment();
                break;
            case "momo":
                $processor = new MomoPayment();
                break;
            case "paypal":
                $processor = new PaypalPayment();
                break;
            default:
                $processor = null;
                break;
        }

        $result = $processor !== null
            ? $processor->pay((float) $amount)
            : "Phương thức thanh toán không hợp lệ!";
    }
}

$_SESSION["result"] = $result;
header("Location: result.php");
exit();
