<?php
require __DIR__ . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [trim($_POST['name'] ?? ''), trim($_POST['location'] ?? ''), trim($_POST['quote'] ?? ''),
                 max(1, min(5, (int)($_POST['rating'] ?? 5))), isset($_POST['is_published']) ? 1 : 0, (int)($_POST['sort_order'] ?? 0)];
        if ($data[0] === '' || $data[2] === '') flash('Name and quote are required.', 'error');
        elseif ($id > 0) { $data[] = $id;
            $pdo->prepare('UPDATE testimonials SET name=?,location=?,quote=?,rating=?,is_published=?,sort_order=? WHERE id=?')->execute($data);
            flash('Testimonial updated.'); }
        else { $pdo->prepare('INSERT INTO testimonials (name,location,quote,rating,is_published,sort_order) VALUES (?,?,?,?,?,?)')->execute($data);
            flash('Testimonial added.'); }
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM testimonials WHERE id=?')->execute([(int)$_POST['id']]);
        flash('Testimonial deleted.');
    }
    header('Location: testimonials.php'); exit;
}
$edit = null;
if (isset($_GET['edit'])) { $st = $pdo->prepare('SELECT * FROM testimonials WHERE id=?'); $st->execute([(int)$_GET['edit']]); $edit = $st->fetch() ?: null; }
$rows = $pdo->query('SELECT * FROM testimonials ORDER BY sort_order, id')->fetchAll();
admin_head('Testimonials', 'Add real customer reviews only — the homepage section appears once published testimonials exist.');
?>
<div class="panel"><h2><?= $edit ? 'Edit' : 'Add' ?> Testimonial</h2>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
<div class="grid">
<?php field('Customer Name', 'name', $edit['name'] ?? '', 'text', false, 'required');
      field('Location', 'location', $edit['location'] ?? '', 'text', false, 'placeholder="e.g. Kathmandu"');
      field('Quote', 'quote', $edit['quote'] ?? '', 'textarea', true, 'required');
      field('Rating (1–5)', 'rating', $edit['rating'] ?? 5, 'number', false, 'min="1" max="5"');
      field('Sort Order', 'sort_order', $edit['sort_order'] ?? 0, 'number'); ?>
<div class="field"><label>Published</label><label style="text-transform:none;letter-spacing:0;color:var(--ink)">
<input type="checkbox" name="is_published" value="1" <?= !$edit || $edit['is_published'] ? 'checked' : '' ?> style="width:auto"> Show on homepage</label></div>
</div>
<p style="margin-top:20px"><button class="btn" type="submit">Save Testimonial</button>
<?php if ($edit): ?><a class="btn btn-ghost" href="testimonials.php">Cancel</a><?php endif; ?></p>
</form></div>
<div class="panel"><h2>All Testimonials</h2>
<?php if (!$rows): ?><p style="color:var(--grey)">None yet.</p><?php else: ?>
<div style="overflow-x:auto"><table><tr><th>Name</th><th>Quote</th><th>Rating</th><th>Published</th><th></th></tr>
<?php foreach ($rows as $t): ?>
<tr><td><strong><?= e($t['name']) ?></strong><br><span style="color:var(--grey)"><?= e($t['location']) ?></span></td>
<td><?= e(mb_strimwidth($t['quote'], 0, 110, '…')) ?></td><td><?= (int)$t['rating'] ?> ★</td>
<td><?= $t['is_published'] ? 'Yes' : 'No' ?></td>
<td style="white-space:nowrap"><a class="btn btn-ghost btn-sm" href="testimonials.php?edit=<?= (int)$t['id'] ?>">Edit</a>
<form method="post" style="display:inline" onsubmit="return confirm('Delete this testimonial?')"><?= csrf_field() ?>
<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
<button class="btn btn-danger btn-sm" type="submit">Delete</button></form></td></tr>
<?php endforeach; ?></table></div><?php endif; ?>
</div>
<?php admin_foot(); ?>
