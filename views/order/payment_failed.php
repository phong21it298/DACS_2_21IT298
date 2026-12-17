<main class="container status-center-page">
    <div class="status-icon-circle warning">
        <i class="fa-solid fa-exclamation"></i>
    </div>
    <h1 class="status-heading">THANH TOÁN THẤT BẠI</h1>
    <p class="status-subtext">Giao dịch không thành công. Vui lòng thử lại.</p>
    <p class="status-order-code">Mã đơn hàng <strong><?= htmlspecialchars($order['order_code']) ?></strong></p>

    <a href="index.php?controller=order&action=retryPayment&code=<?= urlencode($order['order_code']) ?>" class="btn-status-action">
        Thanh toán lại đơn hàng
    </a>
</main>