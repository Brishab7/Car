<?php
$page = 'contact';
require_once __DIR__ . '/includes/functions.php';
$errors = []; $sent = false;
$old = ['name'=>'','email'=>'','phone'=>'','message'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($old as $k => $_) $old[$k] = trim((string)($_POST[$k] ?? ''));
    if (mb_strlen($old['name']) < 2) $errors[] = 'Please enter your name.';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if (mb_strlen($old['message']) < 5) $errors[] = 'Please write a short message.';
    if (!$errors) {
        $pdo = db();
        if ($pdo) {
            try {
                $pdo->prepare('INSERT INTO contact_messages (name,email,phone,message) VALUES (?,?,?,?)')
                    ->execute([$old['name'], $old['email'], $old['phone'], $old['message']]);
            } catch (Throwable $ex) {}
        }
        @mail(setting('email'), 'Website contact from ' . $old['name'],
            "Name: {$old['name']}\nEmail: {$old['email']}\nPhone: {$old['phone']}\n\n{$old['message']}",
            'From: ' . setting('email'));
        $sent = true;
    }
}
require __DIR__ . '/includes/header.php';
$s = settings_all();
?>
<section class="page-hero"><div class="wrap">
  <p class="eyebrow">Contact</p>
  <h1>Talk to us.</h1>
  <p class="lead">Booking questions, corporate rentals, long-term packages — we reply fast on WhatsApp.</p>
</div></section>
<section style="padding-top:10px"><div class="wrap">
  <div class="grid grid-2">
    <div>
      <div class="grid" style="gap:18px">
        <div class="card reveal"><h3>Phone</h3><p><a href="tel:<?= e(preg_replace('/[^+\d]/','',$s['phone'])) ?>"><?= e($s['phone']) ?></a></p></div>
        <div class="card reveal"><h3>WhatsApp</h3><p><a href="<?= e(wa_link('Hello, I would like to rent the Nami Vigo EV.')) ?>" target="_blank" rel="noopener">Chat with us on WhatsApp</a></p></div>
        <div class="card reveal"><h3>Email</h3><p><a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a></p></div>
        <div class="card reveal"><h3>Location &amp; Hours</h3><p><?= e($s['address']) ?><br><?= e($s['business_hours']) ?></p></div>
      </div>
      <div style="margin-top:24px">
        <?php if (!empty($s['maps_embed'])): ?>
        <iframe class="map-frame" src="<?= e($s['maps_embed']) ?>" loading="lazy" title="Map — <?= e($s['address']) ?>" allowfullscreen></iframe>
        <?php else: ?>
        <div class="map-placeholder"><div><strong style="color:#fff"><?= e($s['address']) ?></strong><br>
          <a href="https://www.google.com/maps/search/<?= e(rawurlencode($s['address'])) ?>" target="_blank" rel="noopener" style="color:var(--blue)">Open in Google Maps</a></div></div>
        <?php endif; ?>
      </div>
    </div>
    <div>
      <?php if ($sent): ?><div class="alert alert-ok">Thank you — your message has been sent. We will reply shortly. For anything urgent, WhatsApp is fastest.</div><?php endif; ?>
      <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
      <form class="form-card" method="post" action="contact.php">
        <?= csrf_field() ?>
        <div class="form-grid">
          <div class="field"><label for="name">Name *</label><input id="name" name="name" required value="<?= e($old['name']) ?>"></div>
          <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($old['phone']) ?>"></div>
          <div class="field full"><label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($old['email']) ?>"></div>
          <div class="field full"><label for="message">Message *</label><textarea id="message" name="message" rows="6" required><?= e($old['message']) ?></textarea></div>
          <div class="field full"><button class="btn btn-dark" type="submit" style="justify-content:center;width:100%">Send Message</button></div>
        </div>
      </form>
    </div>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
