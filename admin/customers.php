<?php
require __DIR__ . '/includes/layout.php';
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT c.*, COUNT(b.id) bookings, COALESCE(SUM(CASE WHEN b.status IN (\'confirmed\',\'completed\') THEN b.total_price ELSE 0 END),0) spent
    FROM customers c LEFT JOIN bookings b ON b.customer_id=c.id';
$args = [];
if ($q !== '') { $sql .= ' WHERE c.name LIKE ? OR c.phone LIKE ? OR c.email LIKE ?'; $args = ["%$q%", "%$q%", "%$q%"]; }
$sql .= ' GROUP BY c.id ORDER BY c.created_at DESC';
$st = $pdo->prepare($sql); $st->execute($args);
$rows = $st->fetchAll();
admin_head('Customers', 'Everyone who has requested a booking, with their rental history value.');
?>
<form method="get" style="margin-bottom:22px;display:flex;gap:10px;max-width:520px">
  <div class="field" style="flex:1"><input name="q" value="<?= e($q) ?>" placeholder="Search name, phone or email"></div>
  <button class="btn" type="submit">Search</button>
</form>
<div class="panel">
<?php if (!$rows): ?><p style="color:var(--grey)">No customers yet.</p>
<?php else: ?>
<div style="overflow-x:auto"><table>
<tr><th>Name</th><th>Phone</th><th>Email</th><th>Bookings</th><th>Confirmed Value</th><th>Since</th><th></th></tr>
<?php foreach ($rows as $c): ?>
<tr><td><strong><?= e($c['name']) ?></strong></td><td><?= e($c['phone']) ?></td><td><?= e($c['email']) ?></td>
<td><?= (int)$c['bookings'] ?></td><td><?= e(money($c['spent'])) ?></td><td><?= e(substr($c['created_at'],0,10)) ?></td>
<td><a class="btn btn-ghost btn-sm" target="_blank" rel="noopener"
  href="https://wa.me/<?= e(preg_replace('/\D+/','',$c['phone'])) ?>?text=<?= e(rawurlencode('Hello ' . $c['name'] . ', thank you for choosing Nami Vigo EV Rental.')) ?>">WhatsApp</a></td></tr>
<?php endforeach; ?>
</table></div>
<?php endif; ?>
</div>
<?php admin_foot(); ?>
