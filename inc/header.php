<?php require_once __DIR__ . "/boot.php"; $u = currentUser(); $wish = wishIds(); ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<base href="/">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<meta name="description" content="Golden Orchard - gourmet gift baskets, fresh fruit, chocolates and hampers delivered nationwide.">
<title><?= e($title ?? "Golden Orchard - Gourmet Gifts & Gift Baskets") ?></title><link rel="stylesheet" href="style.css?v=18"></head>
<body>
<div id="loader"><div class="lg">Golden<span>Orchard</span></div><div class="bar"><i></i></div><div class="sm">FRESH GIFTS, DELIVERED</div></div>
<header>
<div class="hrow">
<a class="logo" href="/">Golden<span>Orchard</span></a>
<form class="searchbar" method="get" action="/qk7dp2x"><input name="q" placeholder="Search gifts..." value="<?= e($_GET["q"] ?? "") ?>"><button type="submit">Search</button><div class="sugbox" id="sugbox" style="display:none"></div></form>
<div class="utils">
<a class="util" href="/b3t8vn5"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20.5s-7.5-4.9-7.5-10A4.6 4.6 0 0 1 12 7a4.6 4.6 0 0 1 7.5 3.5c0 5.1-7.5 10-7.5 10z"/></svg><span>Wishlist (<span id="wcount"><?= count($wish) ?></span>)</span></a>
<?php if ($u): ?>
<a class="util acct" href="/u6m1kz9"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c.8-3.6 3.8-5.4 7.5-5.4s6.7 1.8 7.5 5.4"/></svg><span>Hi, <?= e(strtok($u["name"], " ")) ?></span></a>
<?php else: ?>
<a class="util acct" href="/a8k2vd7"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c.8-3.6 3.8-5.4 7.5-5.4s6.7 1.8 7.5 5.4"/></svg><span>Sign In</span></a>
<?php endif; ?>
<a class="util" href="/u6m1kz9"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3.5 8L12 4l8.5 4v8L12 20l-8.5-4z"/><path d="M3.5 8L12 12l8.5-4M12 12v8"/></svg><span>My Orders</span></a>
<a class="util" id="cartutil" href="/m9x4kq2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5.5 8h13l-1 12.5h-11z"/><path d="M9 10V6.5a3 3 0 0 1 6 0V10"/></svg><span>Cart (<span id="ccount"><?= cartCount() ?></span>)</span></a>
</div>
</div>
<nav class="subnav">
<a href="/qk7dp2x?occ=holiday">Holiday Gifts</a><a href="/qk7dp2x?best=1">Bestsellers</a><a href="/qk7dp2x?occ=birthday">Birthday</a><a href="/qk7dp2x?occ=thankyou">Thank You</a><a href="/qk7dp2x?occ=sympathy">Sympathy</a><a href="/qk7dp2x?occ=getwell">Get Well</a><a href="/qk7dp2x?occ=clubs">Monthly Clubs</a><a href="/qk7dp2x?freeship=1">Free Shipping Gifts</a><a class="sale" href="/qk7dp2x?sale=1">Sale</a>
</nav>
<nav class="mainnav">
<span class="hasmega"><a href="/qk7dp2x?cat=fruit-baskets">Gift Baskets</a>
<span class="mega">
<span class="mcol"><b>Shop by Type</b><a href="/qk7dp2x?cat=fruit-baskets">Fruit Baskets</a><a href="/qk7dp2x?cat=gift-towers">Gift Towers</a><a href="/qk7dp2x?cat=gourmet">Snack Hampers</a><a href="/qk7dp2x?cat=bakery">Sweet Baskets</a><a class="vall" href="/qk7dp2x">View All Baskets</a></span>
<span class="mcol"><b>Shop by Price</b><a href="/qk7dp2x?price=0-30">Under $30</a><a href="/qk7dp2x?price=30-50">$30 - $50</a><a href="/qk7dp2x?price=50-75">$50 - $75</a><a href="/qk7dp2x?price=75-100">$75 - $100</a><a class="vall" href="/qk7dp2x">View All Gifts</a></span>
<a class="mcard" href="/qk7dp2x?best=1"><img src="img/basket.jpg" alt=""><span>Best Selling Baskets</span></a>
<a class="mcard" href="/qk7dp2x?cat=fresh-fruit"><img src="img/crate.jpg" alt=""><span>Fresh from the Orchard</span></a>
</span></span>
<a href="/qk7dp2x?cat=fresh-fruit">Fresh Fruit</a><a href="/qk7dp2x?cat=chocolates">Chocolates</a><a href="/qk7dp2x?cat=gift-towers">Gift Towers</a><a href="/qk7dp2x?cat=bakery">Bakery</a><a href="/qk7dp2x?cat=popcorn">Popcorn</a><a href="/qk7dp2x?occ=clubs">Monthly Clubs</a><a href="/qk7dp2x?q=Coffee+Tea">Coffee &amp; Tea</a><a href="/qk7dp2x?cat=wine">Wine Gifts</a>
</nav>
<div class="offerstrip">Free shipping on orders over $75 &nbsp;•&nbsp; 10% off your first order with code HARVEST10 &nbsp;•&nbsp; 15% off with HOLIDAY15 ends in <span id="cd15">...</span></div>
</header>
<?php if (!empty($_SESSION["flash"])): ?><div class="flash"><?= e($_SESSION["flash"]) ?></div><?php unset($_SESSION["flash"]); endif; ?>
