<?php
$page = 'booking';
require_once __DIR__ . '/includes/functions.php';
$pkgs = packages();
$selected = (int)($_GET['package'] ?? ($pkgs[0]['id'] ?? 1));
$errors = []; $confirmedRef = null; $confirmedData = null; $overlapWarn = false;
$old = ['name'=>'','phone'=>'','email'=>'','pickup_date'=>date('Y-m-d'),'pickup_time'=>'10:00',
        'return_date'=>'','pickup_location'=>'Pokhara','dropoff_location'=>'Pokhara','special'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($old as $k => $_) $old[$k] = trim((string)($_POST[$k] ?? ''));
    $selected = (int)($_POST['package_id'] ?? 0);
    $pkg = null;
    foreach ($pkgs as $p) if ((int)$p['id'] === $selected) $pkg = $p;
    if (!$pkg) $errors[] = 'Please choose a rental package.';
    if (mb_strlen($old['name']) < 2) $errors[] = 'Please enter your full name.';
    if (!preg_match('/^[+\d][\d\s\-]{6,19}$/', $old['phone'])) $errors[] = 'Please enter a valid phone number.';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    $pickup = DateTime::createFromFormat('Y-m-d', $old['pickup_date']);
    $return = DateTime::createFromFormat('Y-m-d', $old['return_date']);
    if (!$pickup || $pickup < new DateTime('today')) $errors[] = 'Pickup date must be today or later.';
    if (!$return || ($pickup && $return <= $pickup)) $errors[] = 'Return date must be after the pickup date.';
    if ($old['pickup_location'] === '' || $old['dropoff_location'] === '') $errors[] = 'Please enter pickup and drop-off locations.';

    $pdo = db();
    if (!$errors && !$pdo) $errors[] = 'Online booking is being set up. Please book instantly on WhatsApp instead — button below.';
    if (!$errors && $pdo && confirmed_overlap($old['pickup_date'], $old['return_date'])) {
        $overlapWarn = true;
        $errors[] = 'Sorry — the vehicle is already confirmed for those dates. Please choose different dates or message us on WhatsApp for alternatives.';
    }
    if (!$errors && $pdo && $pkg) {
        try {
            $pdo->beginTransaction();
            $st = $pdo->prepare('INSERT INTO customers (name, phone, email) VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE name=VALUES(name), email=IF(VALUES(email)<>\'\', VALUES(email), email)');
            $st->execute([$old['name'], $old['phone'], $old['email']]);
            $st = $pdo->prepare('SELECT id FROM customers WHERE phone=?');
            $st->execute([$old['phone']]);
            $customerId = (int)$st->fetchColumn();
            $ref = booking_reference();
            $st = $pdo->prepare('INSERT INTO bookings
                (reference, customer_id, package_id, pickup_date, pickup_time, return_date,
                 pickup_location, dropoff_location, special_requirements, total_price, status)
                VALUES (?,?,?,?,?,?,?,?,?,?,?)');
            $st->execute([$ref, $customerId, (int)$pkg['id'], $old['pickup_date'], $old['pickup_time'] . ':00',
                $old['return_date'], $old['pickup_location'], $old['dropoff_location'], $old['special'],
                (float)$pkg['price'], 'pending']);
            $pdo->commit();
            $confirmedRef = $ref;
            $confirmedData = ['pkg' => $pkg] + $old;
            // Best-effort email notifications (hosting permitting); never break booking.
            $subject = 'New Nami Vigo EV booking ' . $ref;
            $body = "Reference: $ref\nName: {$old['name']}\nPhone: {$old['phone']}\nPackage: {$pkg['name']} (" . money($pkg['price']) . ")\nPickup: {$old['pickup_date']} {$old['pickup_time']} @ {$old['pickup_location']}\nReturn: {$old['return_date']} @ {$old['dropoff_location']}\nNotes: {$old['special']}";
            @mail(setting('email'), $subject, $body, 'From: ' . setting('email'));
            if ($old['email'] !== '') {
                @mail($old['email'], 'Your Nami Vigo EV booking request ' . $ref,
                    "Thank you, {$old['name']}.\n\n$body\n\nWe will confirm availability shortly. " . terms_note(),
                    'From: ' . setting('email'));
            }
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = 'Something went wrong saving your booking. Please try again or book on WhatsApp.';
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="wrap">
  <p class="eyebrow">Booking</p>
  <h1>Book your ride.</h1>
  <p class="lead">Choose your package and dates — you will receive a booking reference instantly, and we confirm availability on WhatsApp.</p>
</div></section>
<section class="light" style="padding-top:10px"><div class="wrap" style="max-width:920px">
<?php if ($confirmedRef): $d = $confirmedData; ?>
  <div class="form-card" style="text-align:center">
    <p class="eyebrow" style="color:var(--blue-d)">Booking Request Received</p>
    <div class="confirm-ref"><?= e($confirmedRef) ?></div>
    <p style="color:#555a62;margin:18px auto 8px;max-width:560px">
      Thank you, <?= e($d['name']) ?>. Your <strong><?= e($d['pkg']['name']) ?></strong> request
      (<?= e(money($d['pkg']['price'])) ?>) for <strong><?= e($d['pickup_date']) ?></strong> to
      <strong><?= e($d['return_date']) ?></strong> is saved as <strong>pending confirmation</strong>.
      We will contact you on <?= e($d['phone']) ?> to confirm.</p>
    <p style="color:#767c85;font-size:.9rem;margin-bottom:30px"><?= e(terms_note()) ?></p>
    <?php $waText = "Hello, I just booked the Nami Vigo EV.\nReference: $confirmedRef\nName: {$d['name']}\nPackage: {$d['pkg']['name']} (" . money($d['pkg']['price']) . ")\nPickup: {$d['pickup_date']} {$d['pickup_time']} @ {$d['pickup_location']}\nReturn: {$d['return_date']} @ {$d['dropoff_location']}"; ?>
    <a class="btn btn-dark" href="<?= e(wa_link($waText)) ?>" target="_blank" rel="noopener">Confirm Faster on WhatsApp</a>
    <a class="btn btn-ghost" style="color:var(--black);border-color:rgba(0,0,0,.3);margin-left:10px" href="index.php">Back to Home</a>
  </div>
<?php else: ?>
  <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
  <form class="form-card" method="post" action="booking.php" novalidate>
    <?= csrf_field() ?>
    <div class="form-grid">
      <div class="field"><label for="name">Full Name *</label>
        <input id="name" name="name" required value="<?= e($old['name']) ?>" autocomplete="name" placeholder="Your full name"></div>
      <div class="field"><label for="phone">Phone / WhatsApp *</label>
        <input id="phone" name="phone" required value="<?= e($old['phone']) ?>" autocomplete="tel" placeholder="+977 98XXXXXXXX"></div>
      <div class="field"><label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($old['email']) ?>" autocomplete="email" placeholder="you@example.com"></div>
      <div class="field"><label for="packageSelect">Rental Package *</label>
        <select id="packageSelect" name="package_id" required>
          <?php foreach ($pkgs as $p): ?>
          <option value="<?= (int)$p['id'] ?>" data-price="<?= e($p['price']) ?>" data-days="<?= (int)$p['days'] ?>"
            <?= (int)$p['id'] === $selected ? 'selected' : '' ?>><?= e($p['name']) ?> — <?= e(money($p['price'])) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="field"><label for="pickupDate">Pickup Date *</label>
        <input id="pickupDate" name="pickup_date" type="date" required value="<?= e($old['pickup_date']) ?>"></div>
      <div class="field"><label for="pickup_time">Pickup Time *</label>
        <input id="pickup_time" name="pickup_time" type="time" required value="<?= e($old['pickup_time']) ?>"></div>
      <div class="field"><label for="returnDate">Return Date *</label>
        <input id="returnDate" name="return_date" type="date" required value="<?= e($old['return_date']) ?>"></div>
      <div class="field"><label for="pickup_location">Pickup Location *</label>
        <input id="pickup_location" name="pickup_location" required value="<?= e($old['pickup_location']) ?>" placeholder="e.g. Lakeside, Pokhara"></div>
      <div class="field"><label for="dropoff_location">Drop-off Location *</label>
        <input id="dropoff_location" name="dropoff_location" required value="<?= e($old['dropoff_location']) ?>" placeholder="e.g. Lakeside, Pokhara"></div>
      <div class="field full"><label for="special">Special Requirements</label>
        <textarea id="special" name="special" rows="3" placeholder="Anything we should know?"><?= e($old['special']) ?></textarea></div>
      <div class="field full">
        <div class="price-summary">
          <div><span>Package total</span><br><strong id="totalPrice"><?= e(money($pkgs[0]['price'] ?? 7000)) ?></strong></div>
          <span id="perDayNote"></span>
        </div>
      </div>
      <div class="field full">
        <button class="btn btn-dark" type="submit" style="justify-content:center;width:100%;padding:18px">Request Booking</button>
        <p class="terms-note" style="margin-top:16px"><?= e(terms_note()) ?> Booking is confirmed after we verify availability and contact you.</p>
        <p style="text-align:center;margin-top:10px">Prefer chat? <a href="<?= e(wa_link('Hello, I would like to book the Nami Vigo EV.')) ?>" target="_blank" rel="noopener" style="color:var(--blue-d);font-weight:700">Book on WhatsApp</a></p>
      </div>
    </div>
  </form>
<?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
