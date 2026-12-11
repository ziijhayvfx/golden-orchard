<?php
require_once __DIR__ . "/inc/boot.php";
$slug = $_GET["slug"] ?? "";
$pages = [
"shipping" => ["Shipping & Delivery", "<p>Orders are hand-packed within 1-2 business days and delivered in 3-5 business days nationwide. Standard shipping is $6.99, and <b>free on all orders over $75</b>.</p><p>Express options are shown at checkout when available. Perishable gifts are packed with insulation and gel packs so they arrive fresh.</p><p>You can follow any order any time on our <a href=\"/r2y7qs4\">Track Order</a> page using your order code and email.</p>"],
"returns" => ["Returns & Our Promise", "<p>If a gift arrives damaged, spoiled, or simply not right, contact us within 14 days of delivery and we will replace it or refund you - that is the Golden Orchard promise.</p><p>Because our gifts are perishable, we never ask you to ship food back. Just <a href=\"/f8t5zb4\">send us a message</a> with your order code and we will take care of the rest.</p>"],
"contact" => ["Contact Us", ""],
"our-story" => ["Our Story", "<p>Golden Orchard began as a family orchard with one simple idea: the best gifts grow on trees. What started as baskets of our own pears for neighbors is now a nationwide gift shop - but every basket is still hand-packed to order, the way we have always done it.</p><p>We work with small farms and bakers, pack every gift like it is going to our own family, and stand behind every delivery with our freshness guarantee.</p>"],
"careers" => ["Careers", "<p>We are a small, growing team of packers, bakers, drivers and gift lovers. Seasonal roles open every autumn for the holiday rush, with full-time roles in packing, customer care and logistics posted as they come up.</p><p>To ask about openings, <a href=\"/f8t5zb4\">send us a message</a> with the role you are interested in.</p>"],
"privacy" => ["Privacy Policy", "<p>We collect only what we need to run the shop: your name, email, delivery address, and order history. We use it to process orders, deliver gifts, and - only if you join the mailing list - send offers.</p><p>We never sell your personal information. Passwords are stored hashed, never in plain text. You may ask us to delete your account and data at any time through the <a href=\"/f8t5zb4\">contact page</a>.</p>"],
"terms" => ["Terms of Service", "<p>By using Golden Orchard you agree to shop fairly: accurate delivery details, lawful payment methods, and no misuse of discount codes. Prices and availability can change, but the price you confirm at checkout is the price you pay.</p><p>Alcohol-containing gifts, where offered, are sold only to adults of legal drinking age in their state, and an adult signature may be required on delivery.</p>"],
];
if (!isset($pages[$slug])) { http_response_code(404); $slug = "contact"; }
[$h, $bodyHtml] = $pages[$slug];
$title = $h . " - Golden Orchard";
$sent = false; $err = "";
if ($slug === "contact" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $n = trim($_POST["name"] ?? ""); $em = trim($_POST["email"] ?? ""); $ms = trim($_POST["message"] ?? "");
    if ($n === "" || !filter_var($em, FILTER_VALIDATE_EMAIL) || $ms === "") $err = "Please complete all fields with a valid email.";
    else { qx("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)", "sss", $n, $em, $ms); $sent = true; }
}
require __DIR__ . "/inc/header.php";
?>
<div class="wrap" style="max-width:720px"><h2 style="color:#274e13;margin-bottom:16px"><?= e($h) ?></h2>
<div class="pagebody">
<?php if ($slug === "contact"): ?>
<?php if ($sent): ?><div class="okbox">Thank you - your message was sent. We reply within one business day.</div>
<?php else: ?>
<?php if ($err): ?><div class="errbox"><?= e($err) ?></div><?php endif; ?>
<p style="margin-bottom:16px">Questions about an order, a gift, or anything else? Write to us below, or call <a href="tel:18005550180">1-800-555-0180</a> (Mon-Sat, 8AM-8PM).</p>
<form method="post">
<label>Your Name</label><input name="name" required>
<label>Email</label><input type="email" name="email" required>
<label>Message</label><input name="message" required>
<br><br><button class="cta" type="submit">Send Message</button>
</form>
<?php endif; ?>
<?php else: ?>
<?= $bodyHtml ?>
<?php endif; ?>
</div></div>
<?php require __DIR__ . "/inc/footer.php"; ?>
