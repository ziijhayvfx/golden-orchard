<?php
require_once __DIR__ . "/inc/boot.php";
$cats = qall("SELECT * FROM categories ORDER BY id");
$where = []; $types = ""; $args = []; $heading = "All Gifts";
$cat = $_GET["cat"] ?? ""; $occ = $_GET["occ"] ?? ""; $price = $_GET["price"] ?? ""; $q = trim($_GET["q"] ?? "");
if ($cat !== "") {
    $c = q1("SELECT * FROM categories WHERE slug = ?", "s", $cat);
    if ($c) { $where[] = "category_id = ?"; $types .= "i"; $args[] = $c["id"]; $heading = $c["name"]; }
}
$occNames = ["birthday" => "Birthday Gifts", "thankyou" => "Thank You Gifts", "sympathy" => "Sympathy Gifts", "getwell" => "Get Well Gifts", "corporate" => "Corporate Gifts", "holiday" => "Holiday Gifts", "clubs" => "Monthly Clubs"];
if ($occ !== "" && isset($occNames[$occ])) { $where[] = "FIND_IN_SET(?, occasions)"; $types .= "s"; $args[] = $occ; $heading = $occNames[$occ]; }
if ($price !== "" && preg_match("/^(\d+)-(\d+)$/", $price, $mm)) { $where[] = "price >= ? AND price < ?"; $types .= "dd"; $args[] = $mm[1]; $args[] = $mm[2]; $heading = "Gifts $" . $mm[1] . " - $" . $mm[2]; }
if (!empty($_GET["sale"])) { $where[] = "was IS NOT NULL"; $heading = "Gifts On Sale"; }
if (!empty($_GET["best"])) { $where[] = "rating >= 5"; $heading = "Bestsellers"; }
if (!empty($_GET["freeship"])) { $where[] = "price >= 75"; $heading = "Free Shipping Gifts"; }
if ($q !== "") { $ors = []; foreach (preg_split("/\s+/", $q) as $w) { if ($w === "") continue; $ors[] = "(name LIKE ? OR `desc` LIKE ?)"; $types .= "ss"; $args[] = "%" . $w . "%"; $args[] = "%" . $w . "%"; } if ($ors) $where[] = "(" . implode(" OR ", $ors) . ")"; $heading = strtolower($q) === "coffee tea" ? "Coffee & Tea" : "Results for \"" . $q . "\""; }
$parts = [];
if ($cat !== "" && !empty($c)) $parts[] = $c["name"];
if ($occ !== "" && isset($occNames[$occ])) $parts[] = $occNames[$occ];
if ($price !== "" && !empty($mm)) $parts[] = "$" . $mm[1] . " - $" . $mm[2];
if (count($parts) > 1 && $q === "" && empty($_GET["sale"]) && empty($_GET["best"]) && empty($_GET["freeship"])) $heading = implode(" · ", $parts);
$sort = $_GET["sort"] ?? "featured";
$orderBy = match ($sort) { "price-asc" => "price ASC", "price-desc" => "price DESC", "rating" => "rating DESC", "name" => "name ASC", default => "rating DESC, reviews_count DESC" };
$sql = "SELECT * FROM products" . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY " . $orderBy;
$items = qall($sql, $types, ...$args);
if (!empty($_GET["json"])) { $out = []; foreach (array_slice($items, 0, 8) as $p) { $out[] = ["name" => $p["name"], "price" => number_format((float)$p["price"], 2), "img" => "/" . $p["img"], "url" => "/vz3n8ka/" . $p["code"]]; } header("Content-Type: application/json"); echo json_encode($out); exit; }
$title = $heading . " - Golden Orchard";
require __DIR__ . "/inc/header.php";
function keep($k, $v) { $p = $_GET; if ($v === null) unset($p[$k]); else $p[$k] = $v; return "/qk7dp2x" . ($p ? "?" . http_build_query($p) : ""); }
?>
<div class="shopwrap">
<aside class="side">
<h4>Categories</h4>
<a href="<?= e(keep("cat", null)) ?>" class="<?= $cat === "" ? "on" : "" ?>">All Gifts</a>
<?php foreach ($cats as $c): ?>
<a href="<?= e(keep("cat", $c["slug"])) ?>" class="<?= $cat === $c["slug"] ? "on" : "" ?>"><?= e($c["name"]) ?></a>
<?php endforeach; ?>
<h4>Occasions</h4>
<?php foreach ($occNames as $slug => $label): ?>
<a href="<?= e(keep("occ", $slug)) ?>" class="<?= $occ === $slug ? "on" : "" ?>"><?= $label ?></a>
<?php endforeach; ?>
<h4>Price</h4>
<?php foreach (["0-30" => "Under $30", "30-50" => "$30 - $50", "50-75" => "$50 - $75", "75-100" => "$75 - $100", "100-9999" => "$100 & Up"] as $r => $label): ?>
<a href="<?= e(keep("price", $r)) ?>" class="<?= $price === $r ? "on" : "" ?>"><?= $label ?></a>
<?php endforeach; ?>
<?php if ($cat || $occ || $price || $q): ?><h4>&nbsp;</h4><a href="/qk7dp2x" class="clearf">Clear all filters</a><?php endif; ?>
</aside>
<div class="shopmain">
<div class="crumbs"><a href="/">Home</a> / <?= e($heading) ?></div>
<div class="shopbar"><h2><?= e($heading) ?></h2><span><?= count($items) ?> item(s)</span>
<form method="get" class="sortf">
<?php foreach ($_GET as $k => $v) if ($k !== "sort") echo '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">'; ?>
<label>Sort by</label><select name="sort" onchange="this.form.submit()">
<option value="featured" <?= $sort === "featured" ? "selected" : "" ?>>Featured</option>
<option value="price-asc" <?= $sort === "price-asc" ? "selected" : "" ?>>Price: Low to High</option>
<option value="price-desc" <?= $sort === "price-desc" ? "selected" : "" ?>>Price: High to Low</option>
<option value="rating" <?= $sort === "rating" ? "selected" : "" ?>>Top Rated</option>
<option value="name" <?= $sort === "name" ? "selected" : "" ?>>Name A-Z</option>
</select></form></div>
<?php if (!$items): ?><p class="empty">No gifts match those filters. <a href="/qk7dp2x">Browse everything</a>.</p><?php endif; ?>
<div class="grid">
<?php foreach ($items as $p) echo prodCard($p, $wish); ?>
</div>
</div>
</div>
<?php require __DIR__ . "/inc/footer.php"; ?>
