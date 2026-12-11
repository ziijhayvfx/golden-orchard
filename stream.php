<?php
require_once __DIR__ . "/inc/smap.php";
$code = $_GET["c"] ?? "";
$exp = (int)($_GET["e"] ?? 0);
$h = $_GET["h"] ?? "";
$map = smap();
if (!isset($map[$code]) || $exp < time() || !hash_equals(hash_hmac("sha256", $code . "." . $exp, SSECRET), $h)) {
    http_response_code(404); exit;
}
$file = __DIR__ . "/q7v9x2k/" . $map[$code][1];
if (!is_file($file)) { http_response_code(404); exit; }
$size = filesize($file);
$start = 0; $end = $size - 1;
header("Content-Type: audio/mpeg");
header("Accept-Ranges: bytes");
if (isset($_SERVER["HTTP_RANGE"]) && preg_match("/bytes=(\d*)-(\d*)/", $_SERVER["HTTP_RANGE"], $mm)) {
    if ($mm[1] !== "") $start = (int)$mm[1];
    if ($mm[2] !== "") $end = (int)$mm[2];
    if ($start > $end || $start >= $size) { http_response_code(416); exit; }
    http_response_code(206);
    header("Content-Range: bytes " . $start . "-" . $end . "/" . $size);
}
header("Content-Length: " . ($end - $start + 1));
$fp = fopen($file, "rb");
fseek($fp, $start);
$left = $end - $start + 1;
while ($left > 0 && !feof($fp)) {
    $chunk = fread($fp, min(8192, $left));
    if ($chunk === false) break;
    echo $chunk;
    flush();
    $left -= strlen($chunk);
}
fclose($fp);
