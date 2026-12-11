<?php
require_once __DIR__ . "/config.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function db() {
    static $m = null;
    if ($m === null) {
        $m = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($m->connect_errno) {
            http_response_code(503);
            exit("Store is temporarily unavailable.");
        }
        $m->set_charset("utf8mb4");
    }
    return $m;
}
function q1($sql, $types = "", ...$args) {
    $st = db()->prepare($sql);
    if ($types !== "") $st->bind_param($types, ...$args);
    $st->execute();
    $r = $st->get_result();
    return $r ? $r->fetch_assoc() : null;
}
function qall($sql, $types = "", ...$args) {
    $st = db()->prepare($sql);
    if ($types !== "") $st->bind_param($types, ...$args);
    $st->execute();
    $r = $st->get_result();
    $out = [];
    if ($r) while ($row = $r->fetch_assoc()) $out[] = $row;
    return $out;
}
function qx($sql, $types = "", ...$args) {
    $st = db()->prepare($sql);
    if ($types !== "") $st->bind_param($types, ...$args);
    $st->execute();
    return $st;
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }
function stars($r) {
    $f = (int)floor($r);
    $s = str_repeat("&#9733;", $f);
    if ($r - $f >= 0.5) $s .= "&#9734;";
    return $s . str_repeat("&#9734;", max(0, 5 - $f - (($r - $f >= 0.5) ? 1 : 0)));
}
function cart() { return $_SESSION["cart"] ?? []; }
function cartCount() { return array_sum(cart()); }
function currentUser() {
    if (empty($_SESSION["uid"])) return null;
    return q1("SELECT id, name, email FROM users WHERE id = ?", "i", $_SESSION["uid"]);
}
function wishIds() {
    $u = currentUser();
    if ($u) {
        $rows = qall("SELECT product_id FROM wishlist WHERE user_id = ?", "i", $u["id"]);
        return array_map(fn($r) => (int)$r["product_id"], $rows);
    }
    if (empty($_COOKIE["go_wish"])) return [];
    return array_values(array_filter(array_map("intval", explode(",", $_COOKIE["go_wish"]))));
}
function back($fallback = "/") {
    $b = $_POST["back"] ?? $_GET["back"] ?? $fallback;
    if (!is_string($b) || !str_starts_with($b, "/") || str_starts_with($b, "//")) $b = $fallback;
    return $b;
}
function prodCard($p, $wish) {
    $in = in_array((int)$p["id"], $wish);
    $badge = $p["tag"] ? '<span class="badge' . ($p["tag"] === "Sale" ? " sale" : "") . '">' . e($p["tag"]) . '</span>' : "";
    $was = $p["was"] ? '<span class="was">$' . number_format($p["was"], 2) . '</span>' : "";
    return '<div class="card reveal"><div class="imgwrap"><a href="/vz3n8ka/' . e($p["code"]) . '"><img src="/' . e($p["img"]) . '" alt=""></a>' . $badge
        . '<button type="button" class="qvbtn" onclick="qvOpen(this)" data-pid="' . (int)$p["id"] . '" data-code="' . e($p["code"]) . '" data-name="' . e($p["name"]) . '" data-price="' . number_format((float)$p["price"], 2) . '" data-was="' . ($p["was"] ? number_format((float)$p["was"], 2) : "") . '" data-img="/' . e($p["img"]) . '" data-desc="' . e($p["desc"]) . '" data-stars="' . e(stars($p["rating"])) . '" data-reviews="' . (int)$p["reviews_count"] . '">Quick View</button></div>'
        . '<div class="info"><div class="stars">' . stars($p["rating"]) . ' (' . (int)$p["reviews_count"] . ')</div>'
        . '<h3><a href="/vz3n8ka/' . e($p["code"]) . '">' . e($p["name"]) . '</a></h3>'
        . '<p class="desc">' . e($p["desc"]) . '</p>'
        . '<p class="price">' . $was . '$' . number_format($p["price"], 2) . '</p>'
        . '<form method="post" action="/j4x6hc9" class="wishform"><input type="hidden" name="pid" value="' . (int)$p["id"] . '"><input type="hidden" name="back" value="' . e($_SERVER["REQUEST_URI"] ?? "/") . '"><button class="wishbtn" title="Wishlist">' . ($in ? "&#10084;" : "&#9825;") . '</button></form>'
        . '<form method="post" action="/m9x4kq2"><input type="hidden" name="act" value="add"><input type="hidden" name="pid" value="' . (int)$p["id"] . '"><input type="hidden" name="back" value="' . e($_SERVER["REQUEST_URI"] ?? "/") . '"><button class="addbtn" type="submit">Add to Cart</button></form>'
        . '</div></div>';
}

function statusSteps($status) {
    $steps = ["Being prepared", "Packed", "Shipped", "Delivered"];
    if ($status === "Cancelled") return '<div class="steps"><span class="stp bad">Order Cancelled</span></div>';
    $idx = array_search($status, $steps);
    if ($idx === false) $idx = 0;
    $h = '<div class="steps">';
    foreach ($steps as $i => $s) {
        $h .= '<span class="stp' . ($i < $idx ? " done" : ($i === $idx ? " cur" : "")) . '">' . ($i < $idx ? "&#10003; " : "") . $s . '</span>';
        if ($i < count($steps) - 1) $h .= '<span class="sarr">&#8594;</span>';
    }
    return $h . '</div>';
}
