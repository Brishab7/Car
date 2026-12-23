<?php
require __DIR__ . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [trim($_POST['question'] ?? ''), trim($_POST['answer'] ?? ''),
                 (int)($_POST['sort_order'] ?? 0), isset($_POST['is_published']) ? 1 : 0];
        if ($data[0] === '' || $data[1] === '') flash('Question and answer are required.', 'error');
        elseif ($id > 0) { $data[] = $id;
            $pdo->prepare('UPDATE faqs SET question=?,answer=?,sort_order=?,is_published=? WHERE id=?')->execute($data);
            flash('FAQ updated.'); }
        else { $pdo->prepare('INSERT INTO faqs (question,answer,sort_order,is_published) VALUES (?,?,?,?)')->execute($data);
            flash('FAQ added.'); }
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM faqs WHERE id=?')->execute([(int)$_POST['id']]);
        flash('FAQ deleted.');
    }
    header('Location: faqs.php'); exit;
}
$edit = null;
if (isset($_GET['edit'])) { $st = $pdo->prepare('SELECT * FROM faqs WHERE id=?'); $st->execute([(int)$_GET['edit']]); $edit = $st->fetch() ?: null; }
$rows = $pdo->query('SELECT * FROM faqs ORDER BY sort_order, id')->fetchAll();
admin_head('FAQs', 'Booking, deposit, licence, charging, mileage, cancellation and payment answers.');
?>
<div class="panel"><h2><?= $edit ? 'Edit' : 'Add' ?> FAQ</h2>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
<div class="grid">
<?php field('Question', 'question', $edit['question'] ?? '', 'text', true, 'required');
      field('Answer', 'answer', $edit['answer'] ?? '', 'textarea', true, 'required');
      field('Sort Order', 'sort_order', $edit['sort_order'] ?? 0, 'number'); ?>
<div class="field"><label>Published</label><label style="text-transform:none;letter-spacing:0;color:var(--ink)">
<input type="checkbox" name="is_published" value="1" <?= !$edit || $edit['is_published'] ? 'checked' : '' ?> style="width:auto"> Show on website</label></div>
</div>
<p style="margin-top:20px"><button class="btn" type="submit">Save FAQ</button>
<?php if ($edit): ?><a class="btn btn-ghost" href="faqs.php">Cancel</a><?php endif; ?></p>
</form></div>
<div class="panel"><h2>All FAQs</h2>
<div style="overflow-x:auto"><table><tr><th>Question</th><th>Answer</th><th>Published</th><th></th></tr>
<?php foreach ($rows as $f): ?>
<tr><td><strong><?= e($f['question']) ?></strong></td><td><?= e(mb_strimwidth($f['answer'], 0, 120, '…')) ?></td>
<td><?= $f['is_published'] ? 'Yes' : 'No' ?></td>
<td style="white-space:nowrap"><a class="btn btn-ghost btn-sm" href="faqs.php?edit=<?= (int)$f['id'] ?>">Edit</a>
<form method="post" style="display:inline" onsubmit="return confirm('Delete this FAQ?')"><?= csrf_field() ?>
<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
<button class="btn btn-danger btn-sm" type="submit">Delete</button></form></td></tr>
<?php endforeach; ?></table></div></div>
<?php admin_foot(); ?>
