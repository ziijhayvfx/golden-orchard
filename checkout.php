<?php
require_once __DIR__ . "/inc/boot.php";
$c = cart();
if (!$c) { header("Location: /m9x4kq2"); exit; }
$err = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? ""); $email = trim($_POST["email"] ?? ""); $addr = trim($_POST["address"] ?? ""); $city = trim($_POST["city"] ?? "");
    $pay = $_POST["pay"] ?? "Card on Delivery"; $gift = trim($_POST["gift"] ?? "");
    if ($name === "" || $email === "" || $addr === "" || $city === "") $err = "Please fill in all delivery fields.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = "Please enter a valid email address.";
    else {
        $total = 0; $lines = [];
        foreach ($c as $pid => $qty) { $p = q1("SELECT * FROM products WHERE id = ?", "i", $pid); if ($p) { $lines[] = [$p, $qty]; $total += $p["price"] * $qty; } }
        if (!empty($_SESSION["promo"])) $total -= round($total * (int)($_SESSION["promo_pct"] ?? 0) / 100, 2);
        $ship = $total >= 75 ? 0 : 6.99; $total += $ship;
        $u = currentUser();
        do { $code = "GO-" . random_int(100000, 999999); } while (q1("SELECT id FROM orders WHERE code = ?", "s", $code));
        qx("INSERT INTO orders (code, user_id, name, email, address, city, payment, gift_msg, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Being prepared')",
            "sissssssd", $code, $u["id"] ?? null, $name, $email, $addr, $city, $pay, $gift, $total);
        $oid = db()->insert_id;
        foreach ($lines as [$p, $qty]) qx("INSERT INTO order_items (order_id, product_id, name, price, qty) VALUES (?, ?, ?, ?, ?)", "iisdi", $oid, $p["id"], $p["name"], $p["price"], $qty);
        $_SESSION["cart"] = []; unset($_SESSION["promo"]); unset($_SESSION["promo_pct"]);
        $_SESSION["last_order"] = $code;
        header("Location: /h5t3jq8?code=" . $code); exit;
    }
}
$title = "Checkout - Golden Orchard";
require __DIR__ . "/inc/header.php";
$total = 0; foreach ($c as $pid => $qty) { $p = q1("SELECT price FROM products WHERE id = ?", "i", $pid); if ($p) $total += $p["price"] * $qty; }
$discView = !empty($_SESSION["promo"]) ? round($total * (int)($_SESSION["promo_pct"] ?? 0) / 100, 2) : 0;
$ship = ($total - $discView) >= 75 ? 0 : 6.99;
$u = currentUser();
?>
<div class="wrap"><h2 style="color:#274e13;margin-bottom:18px">Checkout</h2>
<?php if ($err): ?><div class="errbox"><?= e($err) ?></div><?php endif; ?>
<form method="post">
<label>Full Name</label><input name="name" required value="<?= e($u["name"] ?? "") ?>">
<label>Email</label><input type="email" name="email" required value="<?= e($u["email"] ?? "") ?>">
<label>Delivery Address</label><input name="address" required>
<label>City</label><input name="city" required>
<label>Payment Method</label>
<select name="pay"><option>Card on Delivery</option><option>Credit Card</option><option>Cash on Delivery</option></select>
<label>Gift Message (free, optional)</label><input name="gift" placeholder="Happy birthday!">
<p class="total" style="text-align:left;margin:16px 0">Order total (incl. <?= $ship == 0 ? "FREE shipping" : "shipping $" . number_format($ship, 2) ?><?= $discView > 0 ? ", after " . e($_SESSION["promo"]) . " discount" : "" ?>): $<?= number_format($total - $discView + $ship, 2) ?></p>
<button class="cta" type="submit" style="width:100%">Place Order</button>
</form></div>
<?php require __DIR__ . "/inc/footer.php"; ?>
