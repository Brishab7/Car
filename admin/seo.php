<?php
require __DIR__ . '/includes/layout.php';
$pages = ['home'=>'Home','vehicle'=>'Our Vehicle','packages'=>'Rental Packages','booking'=>'Booking',
          'about'=>'About','contact'=>'Contact','faq'=>'FAQ'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pairs = [];
    foreach (array_keys($pages) as $p) {
        $pairs['seo_' . $p . '_title'] = trim($_POST['seo_' . $p . '_title'] ?? '');
        $pairs['seo_' . $p . '_desc'] = trim($_POST['seo_' . $p . '_desc'] ?? '');
    }
    save_settings($pdo, $pairs);
    flash('SEO settings updated.');
    header('Location: seo.php'); exit;
}
admin_head('SEO Settings', 'Page titles and meta descriptions for Google and social sharing. Target: EV rental Pokhara, electric car rental Pokhara, Nami Vigo rental Nepal.');
?>
<div class="panel"><form method="post"><?= csrf_field() ?><div class="grid">
<?php foreach ($pages as $p => $label) {
    field($label . ' — Title', 'seo_' . $p . '_title', setting('seo_' . $p . '_title'), 'text', true);
    field($label . ' — Meta Description', 'seo_' . $p . '_desc', setting('seo_' . $p . '_desc'), 'textarea', true);
} ?>
</div>
<p style="margin-top:20px"><button class="btn" type="submit">Save SEO Settings</button></p>
</form></div>
<?php admin_foot(); ?>
