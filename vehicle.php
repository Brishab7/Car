<?php $page = 'vehicle'; require __DIR__ . '/includes/header.php';
$v = vehicle(); $ext = gallery_images('exterior'); $int = gallery_images('interior'); ?>
<section class="page-hero">
  <div class="wrap">
    <p class="eyebrow">Our Vehicle</p>
    <h1>Nami Vigo EV</h1>
    <p class="lead"><?= e($v['description']) ?></p>
  </div>
</section>
<section style="padding-top:20px">
  <div class="wrap">
    <figure class="vehicle-hero reveal">
      <img src="<?= e($heroImg) ?>" alt="Nami Vigo EV — premium electric car rental Pokhara" width="515" height="271">
    </figure>
    <div class="spec-grid">
      <div class="spec reveal"><span>Seating Capacity</span><strong><?= e($v['seating']) ?></strong></div>
      <div class="spec reveal"><span>Driving Range</span><strong><?= e($v['range_km']) ?></strong></div>
      <div class="spec reveal"><span>Battery</span><strong><?= e($v['battery']) ?></strong></div>
      <div class="spec reveal"><span>Powertrain</span><strong>100% Electric</strong></div>
    </div>
    <div class="card reveal" style="margin-bottom:24px">
      <h3>Charging</h3><p><?= e($v['charging']) ?></p>
    </div>
    <div class="grid grid-2">
      <div class="card reveal"><h3>Comfort &amp; Convenience</h3>
        <ul class="feature-list">
        <?php foreach (array_filter(array_map('trim', explode("\n", (string)$v['comfort_features']))) as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
        </ul></div>
      <div class="card reveal"><h3>Safety</h3>
        <ul class="feature-list">
        <?php foreach (array_filter(array_map('trim', explode("\n", (string)$v['safety_features']))) as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
        </ul></div>
    </div>
  </div>
</section>
<?php if ($ext): ?>
<section class="light"><div class="wrap">
  <p class="eyebrow">Gallery</p><h2>Exterior</h2>
  <div class="gallery" style="margin-top:40px">
    <?php foreach ($ext as $g): ?>
    <figure class="reveal"><img src="uploads/gallery/<?= e($g['filename']) ?>" alt="<?= e($g['caption'] ?: 'Nami Vigo EV exterior') ?>" loading="lazy">
      <?php if ($g['caption']): ?><figcaption><?= e($g['caption']) ?></figcaption><?php endif; ?></figure>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>
<?php if ($int): ?>
<section><div class="wrap">
  <p class="eyebrow">Gallery</p><h2>Interior</h2>
  <div class="gallery" style="margin-top:40px">
    <?php foreach ($int as $g): ?>
    <figure class="reveal"><img src="uploads/gallery/<?= e($g['filename']) ?>" alt="<?= e($g['caption'] ?: 'Nami Vigo EV interior') ?>" loading="lazy">
      <?php if ($g['caption']): ?><figcaption><?= e($g['caption']) ?></figcaption><?php endif; ?></figure>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>
<section class="light"><div class="wrap" style="text-align:center">
  <p class="eyebrow">Ready When You Are</p>
  <h2>Experience it yourself.</h2>
  <p class="lead" style="margin:0 auto 34px">Packages from <?= e(money(packages()[0]['price'] ?? 7000)) ?> per day in Pokhara.</p>
  <a class="btn btn-dark" href="booking.php">Book Your Ride</a>
  <a class="btn btn-ghost" style="color:var(--black);border-color:rgba(0,0,0,.3);margin-left:12px" href="packages.php">View Packages</a>
  <p class="terms-note"><?= e(terms_note()) ?></p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
