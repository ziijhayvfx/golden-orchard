<?php
require_once __DIR__ . "/inc/boot.php";
$_SESSION = [];
session_destroy();
header("Location: /"); exit;
