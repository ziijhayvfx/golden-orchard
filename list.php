<?php
require_once __DIR__ . "/inc/boot.php";
require_once __DIR__ . "/inc/smap.php";
if (($_SERVER["HTTP_X_Q"] ?? "") !== "1") { http_response_code(404); exit; }
$exp = time() + 1800;
$map = smap();
$out = [];
foreach (smap_playlists() as $name => $codes) {
    $tracks = [];
    foreach ($codes as $code) {
        if (!isset($map[$code])) continue;
        $h = hash_hmac("sha256", $code . "." . $exp, SSECRET);
        $tracks[] = ["t" => $map[$code][0], "c" => $code, "u" => "/s8xk2/" . $code . "?e=" . $exp . "&h=" . $h];
    }
    $out[] = ["name" => $name, "tracks" => $tracks];
}
header("Content-Type: application/json");
echo json_encode($out);
