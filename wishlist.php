<?php
require_once __DIR__ . "/inc/boot.php";
$title = "My Wishlist - Golden Orchard";
require __DIR__ . "/inc/header.php";
$ids = wishIds();
?>
<div class="wrap" style="max-width:1100px"><h2 style="color:#274e13;margin-bottom:18px">My Wishlist</h2>
<?php if (!$ids): ?>
<p class="empty">Your wishlist is empty. Tap the heart on any gift to save it here.</p>
<?php else: ?>
<div class="grid">
<?php foreach ($ids as $pid) { $p = q1("SELECT * FROM products WHERE id = ?", "i", $pid); if ($p) echo prodCard($p, $ids); } ?>
</div>
<?php endif; ?>
</div>
<?php require __DIR__ . "/inc/footer.php"; ?>
