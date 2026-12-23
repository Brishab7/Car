<?php
require __DIR__ . '/includes/layout.php';
$st = $pdo->prepare('SELECT * FROM admin_users WHERE id=?');
$st->execute([$_SESSION['admin_id']]);
$admin = $st->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $current = (string)($_POST['current_password'] ?? '');
    $new = (string)($_POST['new_password'] ?? '');
    if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('Enter a valid name and email.', 'error');
    } elseif ($new !== '' && !password_verify($current, $admin['password_hash'])) {
        flash('Current password is incorrect — password not changed.', 'error');
    } elseif ($new !== '' && mb_strlen($new) < 8) {
        flash('New password must be at least 8 characters.', 'error');
    } else {
        if ($new !== '') {
            $pdo->prepare('UPDATE admin_users SET name=?,email=?,password_hash=? WHERE id=?')
                ->execute([$name, $email, password_hash($new, PASSWORD_DEFAULT), $admin['id']]);
        } else {
            $pdo->prepare('UPDATE admin_users SET name=?,email=? WHERE id=?')
                ->execute([$name, $email, $admin['id']]);
        }
        $_SESSION['admin_name'] = $name;
        flash('Profile updated.');
    }
    header('Location: profile.php'); exit;
}
admin_head('Admin Profile', 'Your name, login email and password.');
?>
<div class="panel" style="max-width:640px"><form method="post"><?= csrf_field() ?><div class="grid" style="grid-template-columns:1fr">
<?php field('Name', 'name', $admin['name'], 'text', false, 'required');
      field('Login Email', 'email', $admin['email'], 'email', false, 'required');
      field('Current Password (only to change password)', 'current_password', '', 'password');
      field('New Password (leave empty to keep)', 'new_password', '', 'password'); ?>
</div>
<p style="margin-top:20px"><button class="btn" type="submit">Save Profile</button></p>
</form></div>
<?php admin_foot(); ?>
