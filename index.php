<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <section class="card checkout-card">
            <div class="brand-mark" aria-hidden="true">₫</div>
            <p class="eyebrow">THANH TOÁN AN TOÀN</p>
            <h1>Thanh toán online</h1>
            <p class="intro">Nhập số tiền và chọn phương thức thanh toán của bạn.</p>

            <form action="process.php" method="POST" class="payment-form">
                <div class="field">
                    <label for="amount">Số tiền thanh toán</label>
                    <div class="amount-input">
                        <input type="number" name="amount" id="amount" min="1" step="any" placeholder="0" required>
                        <span>VNĐ</span>
                    </div>
                </div>

                <div class="field">
                    <label for="payment">Phương thức thanh toán</label>
                    <select name="payment" id="payment" required>
                        <option value="" selected disabled>Chọn phương thức</option>
                        <option value="visa">Visa</option>
                        <option value="momo">MoMo</option>
                        <option value="paypal">PayPal</option>
                    </select>
                </div>

                <button type="submit">Tiếp tục thanh toán <span aria-hidden="true">→</span></button>
            </form>

            <p class="secure-note"><span aria-hidden="true">●</span> Thông tin của bạn được bảo vệ</p>
        </section>
        <footer>Thanh toán nhanh chóng · Đơn giản · Tiện lợi</footer>
    </main>
</body>
</html>
