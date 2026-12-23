<?php
require __DIR__ . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $st = $pdo->prepare('SELECT * FROM bookings WHERE id=?');
    $st->execute([$id]);
    $b = $st->fetch();
    if (!$b) { flash('Booking not found.', 'error'); header('Location: bookings.php'); exit; }
    if ($action === 'status') {
        $status = $_POST['status'] ?? '';
        if (!in_array($status, ['pending','confirmed','rejected','completed','cancelled'], true)) {
            flash('Invalid status.', 'error');
        } elseif ($status === 'confirmed' && confirmed_overlap($b['pickup_date'], $b['return_date'], $id)) {
            flash('Cannot confirm — another confirmed booking overlaps these dates for the vehicle.', 'error');
        } else {
            $pdo->prepare('UPDATE bookings SET status=?, admin_note=? WHERE id=?')
                ->execute([$status, trim($_POST['admin_note'] ?? ''), $id]);
            flash('Booking ' . $b['reference'] . ' marked ' . $status . '.');
        }
    }
    header('Location: bookings.php' . (isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
    exit;
}
$filter = $_GET['status'] ?? '';
$sql = 'SELECT b.*, c.name customer_name, c.phone, c.email, p.name package_name
    FROM bookings b JOIN customers c ON c.id=b.customer_id JOIN rental_packages p ON p.id=b.package_id';
$args = [];
if (in_array($filter, ['pending','confirmed','rejected','completed','cancelled'], true)) {
    $sql .= ' WHERE b.status=?'; $args[] = $filter;
}
$sql .= ' ORDER BY b.pickup_date DESC, b.created_at DESC';
$st = $pdo->prepare($sql); $st->execute($args);
$rows = $st->fetchAll();
admin_head('Bookings', 'Approve, reject and manage every rental request. Confirmed bookings can never overlap.');
?>
<div style="margin-bottom:22px;display:flex;gap:8px;flex-wrap:wrap">
  <a class="btn <?= $filter === '' ? '' : 'btn-ghost' ?> btn-sm" href="bookings.php">All</a>
  <?php foreach (['pending','confirmed','rejected','completed','cancelled'] as $s): ?>
  <a class="btn <?= $filter === $s ? '' : 'btn-ghost' ?> btn-sm" href="bookings.php?status=<?= $s ?>"><?= ucfirst($s) ?></a>
  <?php endforeach; ?>
</div>
<div class="panel">
<?php if (!$rows): ?><p style="color:var(--grey)">No bookings in this view yet.</p>
<?php else: ?>
<div style="overflow-x:auto"><table>
<tr><th>Reference / Customer</th><th>Package &amp; Dates</th><th>Locations / Notes</th><th>Total</th><th>Status</th><th>Update</th></tr>
<?php foreach ($rows as $b):
  $pendOverlap = $b['status'] === 'pending' ? pending_overlap_count($b['pickup_date'], $b['return_date'], (int)$b['id']) : 0;
  $confOverlap = confirmed_overlap($b['pickup_date'], $b['return_date'], (int)$b['id']); ?>
<tr>
  <td><strong><?= e($b['reference']) ?></strong><br><?= e($b['customer_name']) ?><br>
    <a href="<?= e(wa_link('Hello ' . $b['customer_name'] . ', regarding your Nami Vigo EV booking ' . $b['reference'])) ?>"
       target="_blank" rel="noopener" style="color:var(--blue)"><?= e($b['phone']) ?> (WhatsApp)</a>
    <?php if ($b['email']): ?><br><span style="color:var(--grey)"><?= e($b['email']) ?></span><?php endif; ?>
    <br><span style="color:var(--grey);font-size:.8rem">Requested <?= e(substr($b['created_at'], 0, 16)) ?></span></td>
  <td><?= e($b['package_name']) ?><br><?= e($b['pickup_date']) ?> <?= e(substr($b['pickup_time'],0,5)) ?> → <?= e($b['return_date']) ?>
    <?php if ($confOverlap && $b['status'] !== 'confirmed'): ?><br><span class="pill pill-rejected">Overlaps confirmed</span><?php endif; ?>
    <?php if ($pendOverlap > 0): ?><br><span class="pill pill-pending"><?= $pendOverlap ?> pending overlap</span><?php endif; ?></td>
  <td><?= e($b['pickup_location']) ?> → <?= e($b['dropoff_location']) ?>
    <?php if ($b['special_requirements']): ?><br><span style="color:var(--grey)"><?= e($b['special_requirements']) ?></span><?php endif; ?></td>
  <td><strong><?= e(money($b['total_price'])) ?></strong></td>
  <td><span class="pill pill-<?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
  <td>
    <form method="post" style="display:grid;gap:8px;min-width:170px">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><input type="hidden" name="action" value="status">
      <div class="field"><select name="status">
        <?php foreach (['pending','confirmed','rejected','completed','cancelled'] as $s): ?>
        <option value="<?= $s ?>" <?= $b['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?></select></div>
      <div class="field"><input name="admin_note" placeholder="Admin note" value="<?= e($b['admin_note']) ?>"></div>
      <button class="btn btn-sm" type="submit">Save</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table></div>
<?php endif; ?>
</div>
<?php admin_foot(); ?>
