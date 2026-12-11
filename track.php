<?php
require_once __DIR__ . "/inc/boot.php";
$o = null; $err = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = trim($_POST["code"] ?? ""); $email = trim($_POST["email"] ?? "");
    $o = q1("SELECT * FROM orders WHERE code = ? AND email = ?", "ss", $code, $email);
    if (!$o) $err = "No order matches that code and email. Please check and try again.";
}
$title = "Track Your Order - Golden Orchard";
require __DIR__ . "/inc/header.php";
$items = $o ? qall("SELECT * FROM order_items WHERE order_id = ?", "i", $o["id"]) : [];
?>
<div class="wrap" style="max-width:560px"><h2 style="color:#274e13;margin-bottom:18px">Track Your Order</h2>
<?php if ($err): ?><div class="errbox"><?= e($err) ?></div><?php endif; ?>
<form method="post">
<label>Order Code</label><input name="code" required placeholder="GO-123456">
<label>Email Used at Checkout</label><input type="email" name="email" required>
<br><br><button class="cta" type="submit" style="width:100%">Track Order</button>
</form>
<?php if ($o): ?>
<div class="orderbox" style="margin-top:20px"><b><?= e($o["code"]) ?></b> &nbsp;•&nbsp; Status: <b><?= e($o["status"]) ?></b><br>
<?= statusSteps($o["status"]) ?>
Ordered <?= e(date("M j, Y", strtotime($o["created_at"]))) ?> &nbsp;•&nbsp; Total: $<?= number_format($o["total"], 2) ?><br>
Deliver to: <?= e($o["address"]) ?>, <?= e($o["city"]) ?>
<ul><?php foreach ($items as $it): ?><li><?= e($it["name"]) ?> x <?= (int)$it["qty"] ?> - $<?= number_format($it["price"] * $it["qty"], 2) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
</div>
<?php require __DIR__ . "/inc/footer.php"; ?>
