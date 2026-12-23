<?php
require __DIR__ . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['action'] ?? '') === 'read') {
        $pdo->prepare('UPDATE contact_messages SET is_read=1 WHERE id=?')->execute([(int)$_POST['id']]);
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM contact_messages WHERE id=?')->execute([(int)$_POST['id']]);
        flash('Message deleted.');
    }
    header('Location: messages.php'); exit;
}
$rows = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
admin_head('Contact Messages', 'Messages submitted through the contact page.');
?>
<div class="panel">
<?php if (!$rows): ?><p style="color:var(--grey)">No messages yet.</p>
<?php else: ?>
<div style="overflow-x:auto"><table><tr><th>From</th><th>Message</th><th>Received</th><th></th></tr>
<?php foreach ($rows as $m): ?>
<tr<?= $m['is_read'] ? '' : ' style="background:rgba(56,182,255,.06)"' ?>>
<td><strong><?= e($m['name']) ?></strong><br><span style="color:var(--grey)"><?= e($m['email']) ?><br><?= e($m['phone']) ?></span></td>
<td><?= nl2br(e($m['message'])) ?></td><td><?= e(substr($m['created_at'],0,16)) ?></td>
<td style="white-space:nowrap">
<?php if (!$m['is_read']): ?>
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="read">
<input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-ghost btn-sm" type="submit">Mark Read</button></form>
<?php endif; ?>
<form method="post" style="display:inline" onsubmit="return confirm('Delete this message?')"><?= csrf_field() ?>
<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
<button class="btn btn-danger btn-sm" type="submit">Delete</button></form></td></tr>
<?php endforeach; ?></table></div>
<?php endif; ?>
</div>
<?php admin_foot(); ?>
