<?php
require_once __DIR__ . "/inc/boot.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pid = (int)($_POST["pid"] ?? 0);
    if ($pid) {
        $u = currentUser();
        if ($u) {
            $has = q1("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?", "ii", $u["id"], $pid);
            if ($has) qx("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?", "ii", $u["id"], $pid);
            else qx("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)", "ii", $u["id"], $pid);
        } else {
            $ids = wishIds();
            $i = array_search($pid, $ids);
            if ($i !== false) unset($ids[$i]); else $ids[] = $pid;
            setcookie("go_wish", implode(",", array_values($ids)), time() + 2592000, "/");
        }
    }
}
header("Location: " . back("/")); exit;
