<?php
require __DIR__ . '/includes/layout.php';
$counts = ['total'=>0,'pending'=>0,'confirmed'=>0,'completed'=>0,'cancelled'=>0];
foreach ($pdo->query('SELECT status, COUNT(*) c FROM bookings GROUP BY status') as $r) {
    $counts['total'] += (int)$r['c'];
    if (isset($counts[$r['status']])) $counts[$r['status']] = (int)$r['c'];
}
$revenue = (float)$pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status IN ('confirmed','completed')")->fetchColumn();
$recent = $pdo->query('SELECT b.*, c.name customer_name, c.phone, p.name package_name
    FROM bookings b JOIN customers c ON c.id=b.customer_id JOIN rental_packages p ON p.id=b.package_id
    ORDER BY b.created_at DESC LIMIT 8')->fetchAll();
// Calendar month
$ym = preg_match('/^\d{4}-\d{2}$/', $_GET['month'] ?? '') ? $_GET['month'] : date('Y-m');
$first = new DateTime($ym . '-01');
$daysInMonth = (int)$first->format('t');
$startDow = (int)$first->format('w');
$monthEnd = $first->format('Y-m-t');
$st = $pdo->prepare("SELECT b.reference,b.pickup_date,b.return_date,b.status,c.name customer_name
    FROM bookings b JOIN customers c ON c.id=b.customer_id
    WHERE b.status IN ('pending','confirmed','completed') AND b.pickup_date <= ? AND b.return_date >= ?");
$st->execute([$monthEnd, $ym . '-01']);
$byDay = [];
foreach ($st->fetchAll() as $b) {
    $d = new DateTime(max($b['pickup_date'], $ym . '-01'));
    $end = new DateTime(min($b['return_date'], $monthEnd));
    while ($d <= $end) { $byDay[(int)$d->format('j')][] = $b; $d->modify('+1 day'); }
}
$prev = (clone $first)->modify('-1 month')->format('Y-m');
$next = (clone $first)->modify('+1 month')->format('Y-m');
admin_head('Dashboard', 'Welcome back, ' . ($_SESSION['admin_name'] ?? 'Admin') . '. Here is your rental business at a glance.');
?>
<div class="stats">
  <div class="stat"><span>Total Bookings</span><strong><?= $counts['total'] ?></strong></div>
  <div class="stat"><span>Pending</span><strong><?= $counts['pending'] ?></strong></div>
  <div class="stat"><span>Confirmed</span><strong><?= $counts['confirmed'] ?></strong></div>
  <div class="stat"><span>Completed</span><strong><?= $counts['completed'] ?></strong></div>
  <div class="stat"><span>Cancelled</span><strong><?= $counts['cancelled'] ?></strong></div>
  <div class="stat"><span>Rental Revenue</span><strong><?= e(money($revenue)) ?></strong></div>
</div>
<div class="panel">
  <h2>Recent Booking Requests</h2>
  <?php if (!$recent): ?><p style="color:var(--grey)">No bookings yet. Share your website and WhatsApp number to start receiving requests.</p>
  <?php else: ?>
  <div style="overflow-x:auto"><table>
    <tr><th>Reference</th><th>Customer</th><th>Package</th><th>Pickup</th><th>Return</th><th>Total</th><th>Status</th><th></th></tr>
    <?php foreach ($recent as $b): ?>
    <tr><td><strong><?= e($b['reference']) ?></strong></td>
      <td><?= e($b['customer_name']) ?><br><span style="color:var(--grey)"><?= e($b['phone']) ?></span></td>
      <td><?= e($b['package_name']) ?></td><td><?= e($b['pickup_date']) ?></td><td><?= e($b['return_date']) ?></td>
      <td><?= e(money($b['total_price'])) ?></td>
      <td><span class="pill pill-<?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
      <td><a class="btn btn-ghost btn-sm" href="bookings.php">Manage</a></td></tr>
    <?php endforeach; ?>
  </table></div>
  <?php endif; ?>
</div>
<div class="panel">
  <h2 style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    Booking Calendar — <?= e($first->format('F Y')) ?>
    <span><a class="btn btn-ghost btn-sm" href="index.php?month=<?= e($prev) ?>">← Prev</a>
    <a class="btn btn-ghost btn-sm" href="index.php?month=<?= e($next) ?>">Next →</a></span>
  </h2>
  <div class="cal">
    <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d): ?><div class="dow"><?= $d ?></div><?php endforeach; ?>
    <?php for ($i = 0; $i < $startDow; $i++): ?><div></div><?php endfor; ?>
    <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
    <div class="day<?= $ym === date('Y-m') && $d === (int)date('j') ? ' today' : '' ?>"><b><?= $d ?></b>
      <?php foreach ($byDay[$d] ?? [] as $b): ?>
      <span class="ev ev-<?= e($b['status']) ?>" title="<?= e($b['reference'] . ' · ' . $b['customer_name']) ?>"><?= e($b['reference']) ?></span>
      <?php endforeach; ?>
    </div>
    <?php endfor; ?>
  </div>
</div>
<?php admin_foot(); ?>
