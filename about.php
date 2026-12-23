<?php $page = 'about'; require __DIR__ . '/includes/header.php'; ?>
<section class="page-hero"><div class="wrap">
  <p class="eyebrow">About Us</p>
  <h1>Premium electric mobility,<br>rooted in Pokhara.</h1>
  <p class="lead"><?= e(setting('about_text')) ?></p>
</div></section>
<section style="padding-top:20px"><div class="wrap">
  <figure class="vehicle-hero reveal" style="margin-bottom:64px">
    <img src="<?= e($heroImg) ?>" alt="Nami Vigo EV premium rental Pokhara Nepal" width="515" height="271" loading="lazy">
  </figure>
  <div class="grid grid-3">
    <div class="card reveal"><h3>Our Mission</h3><p><?= e(setting('mission_text')) ?></p></div>
    <div class="card reveal"><h3>Why Electric?</h3><p><?= e(setting('why_text')) ?></p></div>
    <div class="card reveal"><h3>Customer First</h3><p>Transparent packages, a written rental agreement, WhatsApp support throughout your trip, and a vehicle prepared to a premium standard before every handover.</p></div>
  </div>
  <div style="text-align:center;margin-top:64px">
    <h2>Drive Electric. Experience More.</h2>
    <p class="lead" style="margin:0 auto 32px"><?= e(setting('tagline')) ?></p>
    <a class="btn btn-primary" href="booking.php">Book Your Ride</a>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
