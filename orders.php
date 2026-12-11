<?php
require_once __DIR__ . "/inc/boot.php";
$u = currentUser();
$title = "My Orders - Golden Orchard";
require __DIR__ . "/inc/header.php";
?>
<div class="wrap"><h2 style="color:#274e13;margin-bottom:18px">My Orders</h2>
<?php if (!$u): ?>
<p class="empty">Sign in to see your orders, or <a href="/r2y7qs4">track a guest order</a> with its code.</p>
<a href="/a8k2vd7"><button class="cta">Sign In</button></a>
<?php else:
$list = qall("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC", "i", $u["id"]);
if (!$list): ?>
<p class="empty">You have no orders yet. <a href="/qk7dp2x">Start shopping</a>.</p>
<?php else: foreach ($list as $o): $items = qall("SELECT * FROM order_items WHERE order_id = ?", "i", $o["id"]); ?>
<div class="orderbox"><b><?= e($o["code"]) ?></b> &nbsp;•&nbsp; <?= e(date("M j, Y", strtotime($o["created_at"]))) ?> &nbsp;•&nbsp; Status: <b><?= e($o["status"]) ?></b> &nbsp;•&nbsp; Total: $<?= number_format($o["total"], 2) ?>
<?= statusSteps($o["status"]) ?>
<ul><?php foreach ($items as $it): ?><li><?= e($it["name"]) ?> x <?= (int)$it["qty"] ?> - $<?= number_format($it["price"] * $it["qty"], 2) ?></li><?php endforeach; ?></ul></div>
<?php endforeach; endif; ?>
<p style="margin-top:18px;font-family:Arial,sans-serif;font-size:13px">Signed in as <?= e($u["email"]) ?> - <a href="/o4x9pw3">Sign out</a></p>
<?php endif; ?>
</div>
<?php require __DIR__ . "/inc/footer.php"; ?>
