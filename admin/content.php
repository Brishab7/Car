<?php
require __DIR__ . '/includes/layout.php';
$keys = ['site_name'=>'Site Name','tagline'=>'Tagline','hero_title'=>'Hero Headline','hero_text'=>'Hero Supporting Text',
         'about_text'=>'About — Introduction','mission_text'=>'About — Mission','why_text'=>'About — Why Electric'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pairs = [];
    foreach (array_keys($keys) as $k) $pairs[$k] = trim($_POST[$k] ?? '');
    save_settings($pdo, $pairs);
    flash('Website content updated.');
    header('Location: content.php'); exit;
}
admin_head('Website Content', 'Homepage and About page wording.');
?>
<div class="panel"><form method="post"><?= csrf_field() ?><div class="grid">
<?php foreach ($keys as $k => $label) {
    $long = str_ends_with($k, '_text');
    field($label, $k, setting($k), $long ? 'textarea' : 'text', $long);
} ?>
</div>
<p style="margin-top:20px"><button class="btn" type="submit">Save Content</button></p>
</form></div>
<?php admin_foot(); ?>
