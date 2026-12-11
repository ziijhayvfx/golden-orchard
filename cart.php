<?php
require_once __DIR__ . "/inc/boot.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $act = $_POST["act"] ?? ""; $pid = (int)($_POST["pid"] ?? 0);
    $c = cart();
    if ($act === "add" && $pid) { $qty = max(1, min(99, (int)($_POST["qty"] ?? 1))); $c[$pid] = min(99, ($c[$pid] ?? 0) + $qty); }
    if ($act === "set" && $pid) { $qty = (int)($_POST["qty"] ?? 0); if ($qty <= 0) unset($c[$pid]); else $c[$pid] = min(99, $qty); }
    if ($act === "remove" && $pid) unset($c[$pid]);
    if ($act === "clear") $c = [];
    if ($act === "promo") { $pc = strtoupper(trim($_POST["promo"] ?? "")); $pr = q1("SELECT * FROM promos WHERE code = ? AND active = 1 AND (expires IS NULL OR expires >= CURDATE())", "s", $pc); if ($pr) { $_SESSION["promo"] = $pc; $_SESSION["promo_pct"] = (int)$pr["percent"]; $_SESSION["flash"] = "Promo applied: " . (int)$pr["percent"] . "% off your order."; } else { $_SESSION["flash"] = "That promo code was not recognized."; } }
    if ($act === "promo_remove") { unset($_SESSION["promo"]); unset($_SESSION["promo_pct"]); }
    $_SESSION["cart"] = $c;
    header("Location: " . back("/m9x4kq2")); exit;
}
$title = "Your Cart - Golden Orchard";
require __DIR__ . "/inc/header.php";
$c = cart(); $total = 0; $rows = "";
foreach ($c as $pid => $qty) {
    $p = q1("SELECT * FROM products WHERE id = ?", "i", $pid);
    if (!$p) continue;
    $sub = $p["price"] * $qty; $total += $sub;
    $rows .= '<tr><td><a href="/vz3n8ka/' . e($p["code"]) . '">' . e($p["name"]) . '</a></td><td>$' . number_format($p["price"], 2) . '</td>'
        . '<td><form method="post" class="qtyf"><input type="hidden" name="act" value="set"><input type="hidden" name="pid" value="' . (int)$p["id"] . '"><button name="qty" value="' . ($qty - 1) . '" class="qtybtn">-</button> ' . $qty . ' <button name="qty" value="' . ($qty + 1) . '" class="qtybtn">+</button></form></td>'
        . '<td>$' . number_format($sub, 2) . '</td>'
        . '<td><form method="post"><input type="hidden" name="act" value="remove"><input type="hidden" name="pid" value="' . (int)$p["id"] . '"><button class="rmbtn" type="submit">Remove</button></form></td></tr>';
}
$disc = !empty($_SESSION["promo"]) ? round($total * (int)($_SESSION["promo_pct"] ?? 0) / 100, 2) : 0;
$ship = ($total - $disc) >= 75 || $total == 0 ? 0 : 6.99;
?>
<div class="wrap"><h2 style="color:#274e13;margin-bottom:18px">Your Cart</h2>
<?php if (!$rows): ?>
<p class="empty">Your cart is empty. <a href="/qk7dp2x">Start shopping</a>.</p>
<?php else: ?>
<table><thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead><tbody><?= $rows ?></tbody></table>
<?php if ($disc > 0): ?><p class="total" style="color:#274e13">Promo <?= e($_SESSION["promo"]) ?>: -$<?= number_format($disc, 2) ?> applied</p><?php endif; ?>
<?php if (!empty($_SESSION["promo"])): ?><form method="post" style="margin:4px 0 8px"><input type="hidden" name="act" value="promo_remove"><button class="linklike" type="submit">Remove promo</button></form><?php endif; ?>
<p class="total">Subtotal: $<?= number_format($total, 2) ?><?php if ($disc > 0): ?><br>Discount: -$<?= number_format($disc, 2) ?><?php endif; ?><br>Shipping: <?= $ship == 0 ? "FREE" : "$" . number_format($ship, 2) ?><br>Total: $<?= number_format($total - $disc + $ship, 2) ?></p>
<?php if (empty($_SESSION["promo"])): ?>
<form method="post" style="margin:14px 0;font-family:Arial,sans-serif"><input type="hidden" name="act" value="promo"><label style="font-weight:bold;font-size:13px">Promo Code</label><br><input name="promo" placeholder="Enter code" style="padding:9px;border:1px solid #ccc;border-radius:6px"> <button class="cta" type="submit">Apply</button></form>
<?php endif; ?>
<a href="/qk7dp2x"><button class="cta">Continue Shopping</button></a>
<a href="/w2b8nz5" style="float:right"><button class="cta">Proceed to Checkout</button></a>
<?php endif; ?>
</div>
<?php require __DIR__ . "/inc/footer.php"; ?>
