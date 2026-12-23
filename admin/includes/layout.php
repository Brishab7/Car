<?php
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_admin();
$pdo = db();
if (!$pdo) { exit('Database not configured. Run setup.php first.'); }
$nav = [
  'index.php' => 'Dashboard', 'bookings.php' => 'Bookings', 'packages.php' => 'Rental Packages',
  'vehicle.php' => 'Vehicle Information', 'gallery.php' => 'Vehicle Gallery', 'customers.php' => 'Customers',
  'testimonials.php' => 'Testimonials', 'faqs.php' => 'FAQs', 'content.php' => 'Website Content',
  'seo.php' => 'SEO Settings', 'settings.php' => 'General Settings', 'messages.php' => 'Contact Messages',
  'profile.php' => 'Admin Profile',
];
$current = basename($_SERVER['SCRIPT_NAME']);
function admin_head(string $title, string $sub = ''): void {
    global $nav, $current;
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' — Nami Vigo EV Admin</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body>';
    echo '<div class="admin-shell"><aside class="sidebar"><div class="brand"><span class="brand-mark">N</span><span><strong>NAMI VIGO</strong><small>EV RENTAL ADMIN</small></span></div><nav>';
    foreach ($nav as $file => $label) {
        echo '<a href="' . e($file) . '"' . ($file === $current ? ' class="active"' : '') . '>' . e($label) . '</a>';
    }
    echo '<a href="../index.php" target="_blank" rel="noopener">View Website ↗</a><a href="logout.php">Logout</a>';
    echo '</nav></aside><main class="main"><h1>' . e($title) . '</h1>';
    if ($sub !== '') echo '<p class="sub">' . e($sub) . '</p>';
    if ($f = take_flash()) echo '<div class="alert alert-' . e($f[1] === 'error' ? 'error' : 'ok') . '">' . e($f[0]) . '</div>';
}
function admin_foot(): void { echo '</main></div></body></html>'; }
function field(string $label, string $name, $value, string $type = 'text', bool $full = false, string $attrs = ''): void {
    echo '<div class="field' . ($full ? ' full' : '') . '"><label for="' . e($name) . '">' . e($label) . '</label>';
    if ($type === 'textarea') {
        echo '<textarea id="' . e($name) . '" name="' . e($name) . '" rows="4" ' . $attrs . '>' . e($value) . '</textarea>';
    } else {
        echo '<input id="' . e($name) . '" name="' . e($name) . '" type="' . e($type) . '" value="' . e($value) . '" ' . $attrs . '>';
    }
    echo '</div>';
}
function save_settings(PDO $pdo, array $pairs): void {
    $st = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?,?)
        ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
    foreach ($pairs as $k => $v) $st->execute([$k, $v]);
}
