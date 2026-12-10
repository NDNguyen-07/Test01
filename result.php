<?php
session_start();

$result = $_SESSION["result"] ?? "Chưa có kết quả thanh toán!";
unset($_SESSION["result"]);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <section class="card result-card">
            <div class="result-mark" aria-hidden="true">i</div>
            <p class="eyebrow">THÔNG BÁO</p>
            <h1>Kết quả thanh toán</h1>
            <p class="result-message"><?php echo htmlspecialchars($result, ENT_QUOTES, "UTF-8"); ?></p>
            <a class="back-button" href="index.php"><span aria-hidden="true">←</span> Quay lại thanh toán</a>
        </section>
        <footer>Cảm ơn bạn đã sử dụng dịch vụ</footer>
    </main>
</body>
</html>
