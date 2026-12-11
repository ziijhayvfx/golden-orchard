<?php
$title = "Golden Orchard - Gourmet Gifts & Gift Baskets";
require_once __DIR__ . "/inc/boot.php";
$cats = qall("SELECT * FROM categories ORDER BY id");
$best = qall("SELECT * FROM products ORDER BY rating DESC, reviews_count DESC LIMIT 12");
require __DIR__ . "/inc/header.php";
?>
<section class="hero">
<div><h1>Gourmet Gifts,<br>Delivered with Care</h1>
<p>Hand-packed fruit baskets, chocolate towers and gourmet hampers for every occasion - birthdays, holidays, thank-yous and just because.</p>
<a href="/qk7dp2x"><button class="cta">Shop Best Sellers</button></a></div>
<img src="img/hero.jpg" alt="">
</section>
<div class="strip"><div><b>Free Shipping</b> on orders $75+</div><div><b>Freshness Guaranteed</b> on every gift</div><div><b>Hand-Packed</b> to order daily</div><div><b>Gift Message</b> included free</div></div>
<section class="section" style="padding-top:0"><div class="gfind"><h3>Gift Finder</h3><form method="get" action="/qk7dp2x"><label>Occasion<select name="occ"><option value="">Any occasion</option><option value="birthday">Birthday</option><option value="thankyou">Thank You</option><option value="sympathy">Sympathy</option><option value="getwell">Get Well</option><option value="corporate">Corporate</option><option value="holiday">Holiday</option><option value="clubs">Monthly Clubs</option></select></label><label>Budget<select name="price"><option value="">Any budget</option><option value="0-30">Under $30</option><option value="30-50">$30 - $50</option><option value="50-75">$50 - $75</option><option value="75-100">$75 - $100</option><option value="100-9999">$100 &amp; Up</option></select></label><label>Category<select name="cat"><option value="">All categories</option><?php foreach ($cats as $c): ?><option value="<?= e($c["slug"]) ?>"><?= e($c["name"]) ?></option><?php endforeach; ?></select></label><button class="cta" type="submit">Find Gifts</button></form></div></section>
<section class="section" id="cats"><h2>Shop by Category</h2>
<div class="cats">
<?php $catImg = ["fruit-baskets" => "img/basket.jpg", "fresh-fruit" => "img/crate.jpg", "chocolates" => "img/cat3.jpg", "gift-towers" => "img/cat4.jpg", "bakery" => "img/duo1.jpg", "gourmet" => "img/p5.jpg", "popcorn" => "img/n1.jpg", "wine" => "img/n10.jpg"];
foreach ($cats as $c): ?>
<a class="cat" href="/qk7dp2x?cat=<?= e($c["slug"]) ?>"><img src="<?= e($catImg[$c["slug"]] ?? "img/basket.jpg") ?>" alt=""><p><?= e($c["name"]) ?></p></a>
<?php endforeach; ?>
</div></section>
<section class="section" id="occasions"><h2>Gifts by Occasion</h2><div class="tiles">
<?php foreach (["birthday" => "Birthday", "thankyou" => "Thank You", "sympathy" => "Sympathy", "getwell" => "Get Well", "corporate" => "Corporate", "holiday" => "Holiday"] as $slug => $label): ?>
<a class="tile" href="/qk7dp2x?occ=<?= $slug ?>"><span class="ic">&#10070;</span><p><?= $label ?></p></a>
<?php endforeach; ?>
</div></section>
<section class="section" id="products"><h2>Best Sellers</h2><div class="grid">
<?php foreach ($best as $p) echo prodCard($p, $wish); ?>
</div></section>
<section class="section"><h2>Shop by Price</h2>
<div class="prices">
<a class="price-tile" href="/qk7dp2x?price=0-30">Under $30</a>
<a class="price-tile" href="/qk7dp2x?price=30-50">$30 - $50</a>
<a class="price-tile" href="/qk7dp2x?price=50-75">$50 - $75</a>
<a class="price-tile" href="/qk7dp2x?price=75-100">$75 - $100</a>
<a class="price-tile" href="/qk7dp2x?price=100-9999">$100 &amp; Up</a>
</div></section>
<section class="section"><div class="duo">
<a class="feat" href="/qk7dp2x?cat=bakery"><img src="img/duo1.jpg" alt=""><div class="cap"><h3>Bakery Favorites</h3><p>Cakes, brownies and fresh-baked treats from our ovens.</p></div></a>
<a class="feat" href="/qk7dp2x?occ=clubs"><img src="img/basket.jpg" alt=""><div class="cap"><h3>Monthly Clubs</h3><p>A fresh gift delivered every month - fruit, snacks and more.</p></div></a>
</div></section>
<div class="banner"><h2>The Holiday Collection is Here</h2><p>Order early and save 10% with code HARVEST10.</p></div>
<section class="section"><h2>What Our Customers Say</h2>
<div class="testis">
<div class="testi"><div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p>"The pear basket arrived fresh and beautifully packed. My mom loved it!"</p><b>- Maria S., Birthday Gift</b></div>
<div class="testi"><div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p>"Ordered the gift tower for our office. Fast delivery, great quality."</p><b>- James R., Corporate Order</b></div>
<div class="testi"><div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p>"Their chocolate collection is my go-to for every occasion now."</p><b>- Ana L., Repeat Customer</b></div>
</div></section>
<div class="help"><h3>Have Questions?</h3><p>We'll help you find the perfect gift. Call us at <a href="tel:18005550180">1-800-555-0180</a>, Mon-Sat 8AM-8PM, or <a href="/f8t5zb4">send us a message</a>.</p></div>
<?php require __DIR__ . "/inc/footer.php"; ?>
