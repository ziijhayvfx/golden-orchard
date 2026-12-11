<?php
require_once __DIR__ . "/inc/boot.php";
$code = $_GET["code"] ?? ($_SESSION["last_order"] ?? "");
$o = $code ? q1("SELECT * FROM orders WHERE code = ?", "s", $code) : null;
$title = "Order Confirmed - Golden Orchard";
require __DIR__ . "/inc/header.php";
?>
<div class="wrap"><p class="big">Thank You!</p>
<?php if ($o): ?>
<p class="center">Your order has been placed.<br>Order Code: <b><?= e($o["code"]) ?></b><br>Status: <?= e($o["status"]) ?><br>Total: $<?= number_format($o["total"], 2) ?><br><br>
A confirmation was sent to <?= e($o["email"]) ?>.<br><br>
<a href="/r2y7qs4"><button class="cta">Track Your Order</button></a>
<a href="/qk7dp2x"><button class="cta">Continue Shopping</button></a></p>
<?php else: ?>
<p class="center">We could not find that order. <a href="/r2y7qs4">Track an order</a> or <a href="/qk7dp2x">continue shopping</a>.</p>
<?php endif; ?>
</div>
<?php require __DIR__ . "/inc/footer.php"; ?>
