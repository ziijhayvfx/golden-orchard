<?php
require_once __DIR__ . "/inc/boot.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        qx("INSERT IGNORE INTO subscribers (email) VALUES (?)", "s", $email);
        $_SESSION["flash"] = "Thanks for joining! Your 10% code is HARVEST10.";
    } else {
        $_SESSION["flash"] = "Please enter a valid email to join the list.";
    }
}
header("Location: " . back("/")); exit;
