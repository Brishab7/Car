<?php
require __DIR__ . '/includes/layout.php';
$uploadDir = dirname(__DIR__) . '/uploads/gallery';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'upload' && !empty($_FILES['photo']['tmp_name'])) {
        $f = $_FILES['photo'];
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = mime_content_type($f['tmp_name']);
        $info = @getimagesize($f['tmp_name']);
        if ($f['error'] !== UPLOAD_ERR_OK) flash('Upload failed. Please try again.', 'error');
        elseif ($f['size'] > 5 * 1024 * 1024) flash('Photo is larger than 5 MB. Please compress it first.', 'error');
        elseif (!isset($allowed[$mime]) || !$info) flash('Only JPG, PNG or WebP photos are allowed.', 'error');
        else {
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $name = 'vigo-' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
            if (move_uploaded_file($f['tmp_name'], $uploadDir . '/' . $name)) {
                $isHero = isset($_POST['is_hero']) ? 1 : 0;
                if ($isHero) $pdo->exec('UPDATE vehicle_gallery SET is_hero=0');
                $pdo->prepare('INSERT INTO vehicle_gallery (filename,category,caption,sort_order,is_hero) VALUES (?,?,?,?,?)')
                    ->execute([$name, in_array($_POST['category'] ?? '', ['exterior','interior'], true) ? $_POST['category'] : 'exterior',
                               trim($_POST['caption'] ?? ''), (int)($_POST['sort_order'] ?? 0), $isHero]);
                flash('Photo uploaded' . ($isHero ? ' and set as the hero image.' : '.'));
            } else flash('Could not save the photo. Check uploads folder permissions.', 'error');
        }
    } elseif ($action === 'hero') {
        $pdo->exec('UPDATE vehicle_gallery SET is_hero=0');
        $pdo->prepare('UPDATE vehicle_gallery SET is_hero=1 WHERE id=?')->execute([(int)$_POST['id']]);
        flash('Hero image updated.');
    } elseif ($action === 'update') {
        $pdo->prepare('UPDATE vehicle_gallery SET category=?,caption=?,sort_order=? WHERE id=?')
            ->execute([in_array($_POST['category'] ?? '', ['exterior','interior'], true) ? $_POST['category'] : 'exterior',
                       trim($_POST['caption'] ?? ''), (int)($_POST['sort_order'] ?? 0), (int)$_POST['id']]);
        flash('Photo details saved.');
    } elseif ($action === 'delete') {
        $st = $pdo->prepare('SELECT filename FROM vehicle_gallery WHERE id=?');
        $st->execute([(int)$_POST['id']]);
        $file = $st->fetchColumn();
        $pdo->prepare('DELETE FROM vehicle_gallery WHERE id=?')->execute([(int)$_POST['id']]);
        if ($file && is_file($uploadDir . '/' . basename($file))) unlink($uploadDir . '/' . basename($file));
        flash('Photo deleted.');
    }
    header('Location: gallery.php'); exit;
}
$rows = $pdo->query('SELECT * FROM vehicle_gallery ORDER BY sort_order, id')->fetchAll();
admin_head('Vehicle Gallery', 'Upload real Nami Vigo EV photos. Tick “hero” to replace the homepage showcase image.');
?>
<div class="panel"><h2>Upload Photo</h2>
<form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="upload">
<div class="grid">
  <div class="field"><label for="photo">Photo (JPG/PNG/WebP, max 5 MB)</label><input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required></div>
  <div class="field"><label for="category">Category</label><select id="category" name="category">
    <option value="exterior">Exterior</option><option value="interior">Interior</option></select></div>
  <?php field('Caption', 'caption', ''); field('Sort Order', 'sort_order', 0, 'number'); ?>
  <div class="field"><label>Hero image</label>
    <label style="text-transform:none;letter-spacing:0;color:var(--ink)"><input type="checkbox" name="is_hero" value="1" style="width:auto"> Use as homepage hero</label></div>
</div>
<p style="margin-top:20px"><button class="btn" type="submit">Upload Photo</button></p>
</form></div>
<div class="panel"><h2>Gallery (<?= count($rows) ?>)</h2>
<?php if (!$rows): ?><p style="color:var(--grey)">No uploaded photos yet — the website is showing the default vehicle photo. Upload exterior and interior photos here.</p>
<?php else: ?>
<div class="thumbs">
<?php foreach ($rows as $g): ?>
<div class="thumb">
  <img src="../uploads/gallery/<?= e($g['filename']) ?>" alt="<?= e($g['caption']) ?>" loading="lazy">
  <div class="meta">
    <span><?= e(ucfirst($g['category'])) ?><?= $g['is_hero'] ? ' · <strong>Hero</strong>' : '' ?></span>
    <form method="post" style="display:grid;gap:7px"><?= csrf_field() ?><input type="hidden" name="action" value="update">
      <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
      <div class="field"><select name="category">
        <option value="exterior" <?= $g['category']==='exterior'?'selected':'' ?>>Exterior</option>
        <option value="interior" <?= $g['category']==='interior'?'selected':'' ?>>Interior</option></select></div>
      <div class="field"><input name="caption" value="<?= e($g['caption']) ?>" placeholder="Caption"></div>
      <div class="field"><input name="sort_order" type="number" value="<?= (int)$g['sort_order'] ?>"></div>
      <button class="btn btn-sm" type="submit">Save</button>
    </form>
    <div style="display:flex;gap:7px">
      <?php if (!$g['is_hero']): ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="hero"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
        <button class="btn btn-ghost btn-sm" type="submit" style="color:#111;border-color:#ccc">Set Hero</button></form>
      <?php endif; ?>
      <form method="post" onsubmit="return confirm('Delete this photo?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><button class="btn btn-danger btn-sm" type="submit">Delete</button></form>
    </div>
  </div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
<?php admin_foot(); ?>
