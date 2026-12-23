<?php
require __DIR__ . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pdo->prepare('UPDATE vehicle SET name=?,tagline=?,seating=?,range_km=?,battery=?,charging=?,
        comfort_features=?,safety_features=?,description=? WHERE id=1')->execute([
        trim($_POST['name'] ?? 'Nami Vigo EV'), trim($_POST['tagline'] ?? ''),
        trim($_POST['seating'] ?? '—'), trim($_POST['range_km'] ?? '—'),
        trim($_POST['battery'] ?? '—'), trim($_POST['charging'] ?? ''),
        trim($_POST['comfort_features'] ?? ''), trim($_POST['safety_features'] ?? ''),
        trim($_POST['description'] ?? '')]);
    flash('Vehicle information updated on the website.');
    header('Location: vehicle.php'); exit;
}
$v = $pdo->query('SELECT * FROM vehicle WHERE id=1')->fetch() ?: vehicle();
admin_head('Vehicle Information', 'Specifications shown on the website. Fill in the real Nami Vigo EV figures when ready — nothing is invented for you.');
?>
<div class="panel">
<form method="post"><?= csrf_field() ?><div class="grid">
<?php field('Vehicle Name', 'name', $v['name']);
      field('Tagline', 'tagline', $v['tagline']);
      field('Seating Capacity', 'seating', $v['seating'], 'text', false, 'placeholder="e.g. 5 seats"');
      field('Driving Range', 'range_km', $v['range_km'], 'text', false, 'placeholder="e.g. Up to 300 km"');
      field('Battery Specification', 'battery', $v['battery'], 'text', false, 'placeholder="e.g. 40 kWh"');
      field('Charging Information', 'charging', $v['charging'], 'textarea', true);
      field('Description', 'description', $v['description'], 'textarea', true);
      field('Comfort & Convenience Features (one per line)', 'comfort_features', $v['comfort_features'], 'textarea', true);
      field('Safety Features (one per line)', 'safety_features', $v['safety_features'], 'textarea', true); ?>
</div>
<p style="margin-top:20px"><button class="btn" type="submit">Save Vehicle Information</button>
<a class="btn btn-ghost" href="gallery.php">Manage Photos</a></p>
</form></div>
<?php admin_foot(); ?>
