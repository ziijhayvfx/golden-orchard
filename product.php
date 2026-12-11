<?php
require_once __DIR__ . "/inc/boot.php";
$code = $_GET["code"] ?? "";
$p = q1("SELECT p.*, c.name AS catname, c.slug AS catslug FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.code = ?", "s", $code);
if (!$p) { http_response_code(404); $title = "Not Found - Golden Orchard"; require __DIR__ . "/inc/header.php"; echo '<div class="wrap"><h2 style="color:#274e13">Gift not found</h2><p>The gift you are looking for is not available. <a href="/qk7dp2x">Browse all gifts</a>.</p></div>'; require __DIR__ . "/inc/footer.php"; exit; }
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["act"] ?? "") === "review") {
    $name = trim($_POST["rname"] ?? ""); $rating = max(1, min(5, (int)($_POST["rrating"] ?? 5))); $body = trim($_POST["rbody"] ?? "");
    if ($name !== "" && $body !== "") {
        qx("INSERT INTO reviews (product_id, name, rating, body) VALUES (?, ?, ?, ?)", "isis", $p["id"], $name, $rating, $body);
        qx("UPDATE products SET reviews_count = reviews_count + 1 WHERE id = ?", "i", $p["id"]);
        $_SESSION["flash"] = "Thanks! Your review was posted.";
    }
    header("Location: /vz3n8ka/" . $p["code"]); exit;
}
$reviews = qall("SELECT * FROM reviews WHERE product_id = ? ORDER BY id DESC", "i", $p["id"]);
$related = qall("SELECT * FROM products WHERE category_id = ? AND id <> ? ORDER BY rating DESC LIMIT 4", "ii", $p["category_id"], $p["id"]);
$title = $p["name"] . " - Golden Orchard";
require __DIR__ . "/inc/header.php";
$in = in_array((int)$p["id"], $wish);
?>
<div class="crumbs wrapc"><a href="/">Home</a> / <a href="/qk7dp2x?cat=<?= e($p["catslug"]) ?>"><?= e($p["catname"]) ?></a> / <?= e($p["name"]) ?></div>
<div class="pdp reveal">
<img class="main" src="/<?= e($p["img"]) ?>" alt="">
<div class="col">
<div class="stars"><?= stars($p["rating"]) ?> (<?= (int)$p["reviews_count"] ?> reviews)</div>
<h1><?= e($p["name"]) ?></h1>
<p class="price"><?php if ($p["was"]): ?><span class="was">$<?= number_format($p["was"], 2) ?></span><?php endif; ?>$<?= number_format($p["price"], 2) ?></p>
<p><?= e($p["desc"]) ?> Hand-packed to order and shipped in protective, gift-ready packaging with a free gift message card included.</p>
<form method="post" action="/m9x4kq2">
<input type="hidden" name="act" value="add"><input type="hidden" name="pid" value="<?= (int)$p["id"] ?>"><input type="hidden" name="back" value="/m9x4kq2">
<label style="font-weight:bold;font-size:13px">Quantity</label><br>
<input type="number" name="qty" value="1" min="1" max="99" style="width:80px">
<br><button class="cta" type="submit">Add to Cart</button>
</form>
<form method="post" action="/j4x6hc9" style="display:inline-block;margin-top:10px"><input type="hidden" name="pid" value="<?= (int)$p["id"] ?>"><input type="hidden" name="back" value="/vz3n8ka/<?= e($p["code"]) ?>"><button class="wishbig" type="submit"><?= $in ? "&#10084; Saved to Wishlist" : "&#9825; Add to Wishlist" ?></button></form>
<div class="note"><b>Delivery:</b> Order today for delivery by <b><?= date("l, F j", strtotime("+5 days")) ?></b>. Standard delivery in 3-5 business days; free on orders over $75. Freshness guaranteed on arrival.</div>
<details class="acc" open><summary>Description</summary><p><?= e($p["desc"]) ?> Made with orchard-fresh ingredients and premium packaging, ready to give the moment it arrives.</p></details>
<details class="acc"><summary>What's Inside</summary><p>Each gift is hand-packed to order: the featured items, protective cushioning, a ribbon finish, and your free gift message card.</p></details>
<details class="acc"><summary>Shipping &amp; Returns</summary><p>Ships within 1-2 business days. If anything arrives less than perfect, contact us within 14 days and we will make it right - see our <a href="/e3p7wm2">returns page</a>.</p></details>
</div>
</div>
<section class="section"><h2>Customer Reviews</h2>
<?php if (!$reviews): ?><p class="empty">No written reviews yet - be the first to share yours below.</p><?php endif; ?>
<?php foreach ($reviews as $r): ?>
<div class="review"><div class="stars"><?= stars($r["rating"]) ?></div><b><?= e($r["name"]) ?></b> <span class="rdate"><?= e(date("M j, Y", strtotime($r["created_at"]))) ?></span><p><?= e($r["body"]) ?></p></div>
<?php endforeach; ?>
<form method="post" class="revform">
<input type="hidden" name="act" value="review">
<h3 style="color:#274e13;margin-bottom:10px">Write a Review</h3>
<label>Your Name</label><input name="rname" required>
<label>Rating</label><select name="rrating"><option value="5">5 - Excellent</option><option value="4">4 - Good</option><option value="3">3 - Okay</option><option value="2">2 - Poor</option><option value="1">1 - Bad</option></select>
<label>Your Review</label><input name="rbody" required>
<br><br><button class="cta" type="submit">Post Review</button>
</form>
</section>
<?php if ($related): ?>
<section class="section"><h2>You May Also Like</h2><div class="grid">
<?php foreach ($related as $rp) echo prodCard($rp, $wish); ?>
</div></section>
<?php endif; ?>
<?php require __DIR__ . "/inc/footer.php"; ?>
