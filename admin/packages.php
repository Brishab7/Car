<?php
require __DIR__ . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [trim($_POST['name'] ?? ''), max(1,(int)($_POST['days'] ?? 1)),
                 max(0,(float)($_POST['price'] ?? 0)), trim($_POST['badge'] ?? ''),
                 trim($_POST['highlights'] ?? ''), (int)($_POST['sort_order'] ?? 0),
                 isset($_POST['is_active']) ? 1 : 0];
        if ($data[0] === '') { flash('Package name is required.', 'error'); }
        elseif ($id > 0) {
            $data[] = $id;
            $pdo->prepare('UPDATE rental_packages SET name=?,days=?,price=?,badge=?,highlights=?,sort_order=?,is_active=? WHERE id=?')->execute($data);
            flash('Package updated — new price is live on the website.');
        } else {
            $pdo->prepare('INSERT INTO rental_packages (name,days,price,badge,highlights,sort_order,is_active) VALUES (?,?,?,?,?,?,?)')->execute($data);
            flash('Package added.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $st = $pdo->prepare('SELECT COUNT(*) FROM bookings WHERE package_id=?');
        $st->execute([$id]);
        if ((int)$st->fetchColumn() > 0) flash('Cannot delete — bookings use this package. Deactivate it instead.', 'error');
        else { $pdo->prepare('DELETE FROM rental_packages WHERE id=?')->execute([$id]); flash('Package deleted.'); }
    }
    header('Location: packages.php'); exit;
}
$edit = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM rental_packages WHERE id=?');
    $st->execute([(int)$_GET['edit']]); $edit = $st->fetch() ?: null;
}
$rows = $pdo->query('SELECT * FROM rental_packages ORDER BY sort_order, days')->fetchAll();
admin_head('Rental Packages', 'Prices here update the website and booking form instantly.');
?>
<div class="panel"><h2><?= $edit ? 'Edit Package' : 'Add Package' ?></h2>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save">
<input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
<div class="grid">
<?php field('Package Name', 'name', $edit['name'] ?? '', 'text', false, 'required placeholder="e.g. 1 Week Rental"');
      field('Duration (days)', 'days', $edit['days'] ?? 1, 'number', false, 'min="1" required');
      field('Total Price (NPR)', 'price', $edit['price'] ?? '', 'number', false, 'min="0" step="1" required');
      field('Badge (e.g. Most Popular)', 'badge', $edit['badge'] ?? '');
      field('Highlights (one per line)', 'highlights', $edit['highlights'] ?? '', 'textarea', true);
      field('Sort Order', 'sort_order', $edit['sort_order'] ?? 0, 'number'); ?>
<div class="field"><label>Active on website</label>
  <label style="text-transform:none;letter-spacing:0;color:var(--ink)"><input type="checkbox" name="is_active" value="1"
    <?= !$edit || $edit['is_active'] ? 'checked' : '' ?> style="width:auto"> Show this package</label></div>
</div>
<p style="margin-top:20px"><button class="btn" type="submit"><?= $edit ? 'Save Changes' : 'Add Package' ?></button>
<?php if ($edit): ?><a class="btn btn-ghost" href="packages.php">Cancel</a><?php endif; ?></p>
</form></div>
<div class="panel"><h2>All Packages</h2>
<div style="overflow-x:auto"><table>
<tr><th>Name</th><th>Days</th><th>Price</th><th>Per Day</th><th>Badge</th><th>Active</th><th></th></tr>
<?php foreach ($rows as $p): ?>
<tr><td><strong><?= e($p['name']) ?></strong></td><td><?= (int)$p['days'] ?></td>
<td><?= e(money($p['price'])) ?></td><td><?= e(money(round((float)$p['price']/max(1,(int)$p['days'])))) ?></td>
<td><?= e($p['badge']) ?></td><td><?= $p['is_active'] ? 'Yes' : 'No' ?></td>
<td style="white-space:nowrap"><a class="btn btn-ghost btn-sm" href="packages.php?edit=<?= (int)$p['id'] ?>">Edit</a>
<form method="post" style="display:inline" onsubmit="return confirm('Delete this package?')">
<?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
<button class="btn btn-danger btn-sm" type="submit">Delete</button></form></td></tr>
<?php endforeach; ?>
</table></div></div>
<?php admin_foot(); ?>
