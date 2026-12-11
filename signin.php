<?php
require_once __DIR__ . "/inc/boot.php";
if (currentUser()) { header("Location: /u6m1kz9"); exit; }
$mode = ($_GET["mode"] ?? "login") === "register" ? "register" : "login";
$err = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? ""); $pass = $_POST["password"] ?? "";
    if ($_POST["act"] === "register") {
        $name = trim($_POST["name"] ?? "");
        if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) $err = "Please enter your name and a valid email.";
        elseif (strlen($pass) < 6) $err = "Password must be at least 6 characters.";
        elseif (q1("SELECT id FROM users WHERE email = ?", "s", $email)) $err = "That email is already registered. Please sign in.";
        else {
            qx("INSERT INTO users (name, email, pass_hash) VALUES (?, ?, ?)", "sss", $name, $email, password_hash($pass, PASSWORD_DEFAULT));
            $_SESSION["uid"] = db()->insert_id;
            $_SESSION["flash"] = "Welcome to Golden Orchard, " . strtok($name, " ") . "!";
            header("Location: /"); exit;
        }
        $mode = "register";
    } else {
        $usr = q1("SELECT * FROM users WHERE email = ?", "s", $email);
        if ($usr && password_verify($pass, $usr["pass_hash"])) {
            $_SESSION["uid"] = $usr["id"];
            $_SESSION["flash"] = "Welcome back, " . strtok($usr["name"], " ") . "!";
            header("Location: /"); exit;
        }
        $err = "Email or password is incorrect.";
    }
}
$title = "Sign In - Golden Orchard";
require __DIR__ . "/inc/header.php";
?>
<div class="wrap" style="max-width:460px"><h2 style="color:#274e13;margin-bottom:6px"><?= $mode === "register" ? "Create Your Account" : "Welcome Back" ?></h2>
<p style="font-family:Arial,sans-serif;color:#555;margin-bottom:18px"><?= $mode === "register" ? "Join Golden Orchard for faster checkout and order tracking." : "Sign in to your Golden Orchard account." ?></p>
<?php if ($err): ?><div class="errbox"><?= e($err) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="act" value="<?= $mode ?>">
<?php if ($mode === "register"): ?><label>Full Name</label><input name="name" required><?php endif; ?>
<label>Email</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" required>
<br><br><button class="cta" type="submit" style="width:100%"><?= $mode === "register" ? "Create Account" : "Sign In" ?></button>
</form>
<p style="font-family:Arial,sans-serif;color:#555;margin-top:14px;font-size:13px">
<?php if ($mode === "register"): ?>Already have an account? <a href="/a8k2vd7">Sign in</a>.<?php else: ?>New to Golden Orchard? <a href="/a8k2vd7?mode=register">Create an account</a>.<?php endif; ?>
<br>Just want to check an order? <a href="/r2y7qs4">Track it here</a>.</p></div>
<?php require __DIR__ . "/inc/footer.php"; ?>
