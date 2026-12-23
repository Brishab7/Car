<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$installed = false;
if ($pdo) {
    try { $installed = (int)$pdo->query('SELECT COUNT(*) FROM admin_users')->fetchColumn() > 0; }
    catch (Throwable $ex) { $installed = false; }
}
$errors = []; $done = false;
if (!$installed && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $host = trim($_POST['db_host'] ?? 'localhost');
    $name = trim($_POST['db_name'] ?? '');
    $user = trim($_POST['db_user'] ?? '');
    $pass = (string)($_POST['db_pass'] ?? '');
    $adminName = trim($_POST['admin_name'] ?? '');
    $adminEmail = trim($_POST['admin_email'] ?? '');
    $adminPass = (string)($_POST['admin_pass'] ?? '');
    if ($name === '' || $user === '') $errors[] = 'Database name and user are required.';
    if (mb_strlen($adminName) < 2) $errors[] = 'Enter the admin name.';
    if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid admin email.';
    if (mb_strlen($adminPass) < 8) $errors[] = 'Admin password must be at least 8 characters.';
    if (!$errors) {
        try {
            // Create database if the account is allowed to (XAMPP); on shared hosting it usually pre-exists.
            try {
                $root = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                $root->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', $name) . '` CHARACTER SET utf8mb4');
            } catch (Throwable $ex) { /* database may already exist / no privilege */ }
            $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]);
            $sql = file_get_contents(__DIR__ . '/database/schema.sql');
            foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
                if (stripos($stmt, '--') === 0) $stmt = preg_replace('/^--.*$/m', '', $stmt);
                if (trim($stmt) !== '') $pdo->exec($stmt);
            }
            // Seeds (only if empty)
            if ((int)$pdo->query('SELECT COUNT(*) FROM rental_packages')->fetchColumn() === 0) {
                $st = $pdo->prepare('INSERT INTO rental_packages (name,days,price,badge,highlights,sort_order) VALUES (?,?,?,?,?,?)');
                foreach (default_packages() as $p) $st->execute([$p['name'], $p['days'], $p['price'], $p['badge'], $p['highlights'], $p['sort_order']]);
            }
            if ((int)$pdo->query('SELECT COUNT(*) FROM faqs')->fetchColumn() === 0) {
                $st = $pdo->prepare('INSERT INTO faqs (question,answer,sort_order) VALUES (?,?,?)');
                foreach (default_faqs() as $i => $f) $st->execute([$f['question'], $f['answer'], $i + 1]);
            }
            $pdo->exec("INSERT IGNORE INTO vehicle (id) VALUES (1)");
            $st = $pdo->prepare('INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?,?)');
            foreach (default_settings() as $k => $v) $st->execute([$k, $v]);
            $pdo->prepare('INSERT INTO admin_users (name,email,password_hash) VALUES (?,?,?)')
                ->execute([$adminName, $adminEmail, password_hash($adminPass, PASSWORD_DEFAULT)]);
            // Write config only after everything succeeded (retry-safe).
            $cfg = "<?php\nreturn " . var_export(['db_host'=>$host,'db_name'=>$name,'db_user'=>$user,'db_pass'=>$pass], true) . ";\n";
            if (file_put_contents(__DIR__ . '/config/config.php', $cfg) === false) {
                $errors[] = 'Installed, but config/config.php could not be written. Create it manually from config/config.sample.php with your database details.';
            } else { $done = true; }
        } catch (Throwable $ex) {
            $errors[] = 'Installation failed: ' . $ex->getMessage();
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Install — Nami Vigo EV Rental</title>
<link rel="stylesheet" href="assets/css/style.css"></head>
<body><section class="page-hero"><div class="wrap" style="max-width:760px">
<p class="eyebrow">One-Time Installer</p><h1 style="font-size:2.6rem">Set up your rental website.</h1>
<?php if ($installed): ?>
  <div class="alert alert-warn" style="margin-top:30px">Already installed. For security, <strong>delete setup.php</strong> from your server now.</div>
  <p><a class="btn btn-primary" href="admin/login.php">Go to Admin Login</a></p>
<?php elseif ($done): ?>
  <div class="alert alert-ok" style="margin-top:30px">Installation complete — packages, FAQs and settings seeded.</div>
  <p style="color:var(--muted);margin-bottom:26px"><strong style="color:var(--ink)">Now delete setup.php</strong>, then log in and add your vehicle photos, specifications and contact details.</p>
  <p><a class="btn btn-primary" href="admin/login.php">Go to Admin Login</a> <a class="btn btn-ghost" href="index.php">View Website</a></p>
<?php else: ?>
  <?php foreach ($errors as $err): ?><div class="alert alert-error" style="margin-top:24px"><?= e($err) ?></div><?php endforeach; ?>
  <form class="form-card" method="post" style="margin-top:34px">
    <?= csrf_field() ?>
    <div class="form-grid">
      <div class="field"><label>DB Host</label><input name="db_host" value="localhost" required></div>
      <div class="field"><label>DB Name</label><input name="db_name" value="nami_vigo_rental" required></div>
      <div class="field"><label>DB User</label><input name="db_user" value="root" required></div>
      <div class="field"><label>DB Password</label><input name="db_pass" type="password" placeholder="(empty on XAMPP)"></div>
      <div class="field"><label>Admin Name</label><input name="admin_name" required placeholder="Your name"></div>
      <div class="field"><label>Admin Email</label><input name="admin_email" type="email" required placeholder="you@example.com"></div>
      <div class="field full"><label>Admin Password (min 8 characters)</label><input name="admin_pass" type="password" required></div>
      <div class="field full"><button class="btn btn-dark" type="submit" style="justify-content:center;width:100%">Install Website</button></div>
    </div>
  </form>
  <p style="color:var(--grey);margin-top:20px;font-size:.9rem">XAMPP: host <b>localhost</b>, user <b>root</b>, password empty. InfinityFree: use the MySQL host/name/user/password from your control panel (database must be created there first).</p>
<?php endif; ?>
</div></section></body></html>
