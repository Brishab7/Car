<?php
require __DIR__ . '/includes/layout.php';
$keys = ['phone'=>'Phone','whatsapp'=>'WhatsApp Number (country code + number, digits only)',
         'email'=>'Business Email','address'=>'Business Location','business_hours'=>'Business Hours',
         'maps_embed'=>'Google Maps Embed URL (optional)','facebook'=>'Facebook URL (optional)',
         'instagram'=>'Instagram URL (optional)'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pairs = [];
    foreach (array_keys($keys) as $k) $pairs[$k] = trim($_POST[$k] ?? '');
    $pairs['whatsapp'] = preg_replace('/\D+/', '', $pairs['whatsapp']);
    save_settings($pdo, $pairs);
    flash('General settings updated.');
    header('Location: settings.php'); exit;
}
admin_head('General Settings', 'Contact details shown across the website, footer and WhatsApp buttons.');
?>
<div class="panel"><form method="post"><?= csrf_field() ?><div class="grid">
<?php foreach ($keys as $k => $label) field($label, $k, setting($k), 'text', in_array($k, ['maps_embed','address'], true)); ?>
</div>
<p style="color:var(--grey);margin-top:16px;font-size:.9rem">Maps embed: Google Maps → Share → Embed a map → copy the <b>src</b> URL only. Leave empty to show a “Open in Google Maps” link instead.</p>
<p style="margin-top:20px"><button class="btn" type="submit">Save Settings</button></p>
</form></div>
<?php admin_foot(); ?>
