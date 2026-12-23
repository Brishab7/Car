<?php $page = 'packages'; require __DIR__ . '/includes/header.php'; $pkgs = packages(); ?>
<section class="page-hero"><div class="wrap">
  <p class="eyebrow">Rental Packages</p>
  <h1>Choose your journey.</h1>
  <p class="lead">Premium Nami Vigo EV rental in Pokhara with clear, upfront pricing. The longer you drive, the lower your effective daily rate.</p>
</div></section>
<section class="light"><div class="wrap">
  <?php include __DIR__ . '/includes/package_cards.php'; ?>
  <h2 style="margin:70px 0 28px;font-size:1.8rem">Package comparison</h2>
  <div style="overflow-x:auto">
  <table class="compare">
    <tr><th>Package</th><th>Duration</th><th>Total Price</th><th>Effective / Day</th><th></th></tr>
    <?php foreach ($pkgs as $p): ?>
    <tr>
      <td><strong><?= e($p['name']) ?></strong><?= !empty($p['badge']) ? ' · ' . e($p['badge']) : '' ?></td>
      <td><?= (int)$p['days'] ?> <?= (int)$p['days'] > 1 ? 'days' : 'day' ?></td>
      <td><?= e(money($p['price'])) ?></td>
      <td><?= e(money(round((float)$p['price'] / max(1,(int)$p['days'])))) ?></td>
      <td><a class="btn btn-dark" style="padding:10px 22px" href="booking.php?package=<?= (int)$p['id'] ?>">Book</a></td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <div class="card" style="margin-top:44px">
    <h3>Rental terms</h3>
    <p><?= e(terms_note()) ?> A valid driving licence and ID are required at handover. Your booking is confirmed once we verify availability and contact you — submitting the form creates a booking request with a reference number.</p>
    <p style="margin-top:12px">Questions about deposit, charging or mileage for your trip? <a href="<?= e(wa_link('Hello, I have a question about Nami Vigo EV rental packages.')) ?>" target="_blank" rel="noopener" style="color:var(--blue-d);font-weight:650">Ask us on WhatsApp</a>.</p>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
