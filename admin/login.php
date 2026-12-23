<?php
require_once dirname(__DIR__) . '/includes/functions.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $pass = (string)($_POST['password'] ?? '');
    $pdo = db();
    if (!$pdo) {
        $errors[] = 'Website is not installed yet. Run setup.php first.';
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $st = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE email=? AND attempted_at > (NOW() - INTERVAL 15 MINUTE)');
        $st->execute([$email]);
        if ((int)$st->fetchColumn() >= 5) {
            $errors[] = 'Too many failed attempts. Please wait 15 minutes and try again.';
        } else {
            $st = $pdo->prepare('SELECT * FROM admin_users WHERE email=?');
            $st->execute([$email]);
            $admin = $st->fetch();
            if ($admin && password_verify($pass, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_seen'] = time();
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
                $pdo->prepare('DELETE FROM login_attempts WHERE email=?')->execute([$email]);
                header('Location: index.php'); exit;
            }
            $pdo->prepare('INSERT INTO login_attempts (email, ip) VALUES (?,?)')->execute([$email, $ip]);
            $errors[] = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login — Nami Vigo EV Rental</title>
<link rel="stylesheet" href="../assets/css/admin.css"></head>
<body><div class="login-wrap"><div class="login-card">
<p style="color:var(--blue);letter-spacing:.3em;font-size:.7rem;font-weight:700;margin-bottom:14px">NAMI VIGO EV RENTAL</p>
<h1>Admin Login</h1>
<p style="color:var(--grey);margin-bottom:26px">Manage bookings, packages, vehicle and website content.</p>
<?php if (isset($_GET['timeout'])): ?><div class="alert alert-warn">Session timed out. Please log in again.</div><?php endif; ?>
<?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
<form method="post">
  <?= csrf_field() ?>
  <div class="grid" style="grid-template-columns:1fr">
    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" required autocomplete="username"></div>
    <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
    <button class="btn" type="submit" style="justify-content:center;padding:14px">Log In</button>
  </div>
</form>
<p style="margin-top:22px"><a href="../index.php" style="color:var(--grey)">← Back to website</a></p>
</div></div></body></html>
