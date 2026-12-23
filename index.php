<?php $page = 'home'; require __DIR__ . '/includes/header.php';
$v = vehicle(); $pkgs = packages(); $tests = testimonials(); $faqList = array_slice(faqs(), 0, 5); ?>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <p class="eyebrow"><?= e(setting('tagline')) ?></p>
      <h1>Drive Electric.<br><em>Experience More.</em></h1>
      <p class="lead"><?= e(setting('hero_text')) ?></p>
      <div class="hero-ctas">
        <a class="btn btn-primary" href="booking.php">Book Your Ride</a>
        <a class="btn btn-ghost" href="packages.php">Explore Rental Packages</a>
      </div>
      <div class="hero-stats">
        <div><strong><?= e(money($pkgs[0]['price'] ?? 7000)) ?></strong><span>From / day</span></div>
        <div><strong>100% Electric</strong><span>Silent &amp; smooth</span></div>
        <div><strong>Pokhara</strong><span>Pickup &amp; support</span></div>
      </div>
    </div>
    <figure class="hero-panel reveal">
      <span class="hero-badge">NAMI VIGO <i>EV</i></span>
      <img src="<?= e($heroImg) ?>" alt="Nami Vigo EV premium electric car rental in Pokhara" width="515" height="271" fetchpriority="high">
      <figcaption><strong>NAMI VIGO EV</strong><span>Premium electric rental · Pokhara</span></figcaption>
    </figure>
  </div>
</section>

<section>
  <div class="wrap">
    <p class="eyebrow">The Vehicle</p>
    <h2>One car. Zero compromise.</h2>
    <p class="lead"><?= e($v['description']) ?></p>
    <div class="spec-grid">
      <div class="spec reveal"><span>Seating</span><strong><?= e($v['seating']) ?></strong></div>
      <div class="spec reveal"><span>Driving Range</span><strong><?= e($v['range_km']) ?></strong></div>
      <div class="spec reveal"><span>Battery</span><strong><?= e($v['battery']) ?></strong></div>
      <div class="spec reveal"><span>Powertrain</span><strong>100% Electric</strong></div>
    </div>
    <a class="btn btn-ghost" href="vehicle.php">Explore the Nami Vigo EV</a>
  </div>
</section>

<section class="light">
  <div class="wrap">
    <p class="eyebrow">Rental Packages</p>
    <h2>Transparent pricing.<br>Premium experience.</h2>
    <p class="lead" style="margin-bottom:52px">From a single day in Pokhara to a full month — choose the package that fits your journey. Longer rentals, lower effective daily price.</p>
    <?php include __DIR__ . '/includes/package_cards.php'; ?>
  </div>
</section>

<section>
  <div class="wrap">
    <p class="eyebrow">Why Choose Us</p>
    <h2>The premium way to<br>drive electric in Nepal.</h2>
    <div class="grid grid-3" style="margin-top:52px">
      <div class="card reveal"><div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M13 2 4.5 13.5H11L9.5 22 19 10h-6.5L13 2z"/></svg></div>
        <h3>Pure Electric, Pure Calm</h3><p>Silent cabin, smooth instant power and zero tailpipe emissions — driving around Pokhara feels effortless.</p></div>
      <div class="card reveal"><div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l7 3v5c0 5-3.2 8.4-7 10-3.8-1.6-7-5-7-10V6l7-3z"/><path d="m9 12 2 2 4-4"/></svg></div>
        <h3>Trust &amp; Transparency</h3><p>Clear package pricing before you book, a written rental agreement, and honest terms — no surprises.</p></div>
      <div class="card reveal"><div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></div>
        <h3>Booked in Minutes</h3><p>Online booking with instant reference number, plus WhatsApp support before, during and after your rental.</p></div>
      <div class="card reveal"><div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 16l1.5-5A2 2 0 0 1 7.4 9.5h9.2A2 2 0 0 1 18.5 11L20 16"/><path d="M3 16h18v3h-2.5M3 19h2.5"/><circle cx="7.5" cy="19" r="1.8"/><circle cx="16.5" cy="19" r="1.8"/></svg></div>
        <h3>Immaculately Kept</h3><p>One dedicated vehicle, cleaned and inspected before every rental — it arrives ready to impress.</p></div>
      <div class="card reveal"><div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-5.3-7-11a7 7 0 0 1 14 0c0 5.7-7 11-7 11z"/><circle cx="12" cy="10" r="2.6"/></svg></div>
        <h3>Pokhara Based</h3><p>Local pickup, local knowledge and local support — ideal for Lakeside, Sarangkot and beyond.</p></div>
      <div class="card reveal"><div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/></svg></div>
        <h3>Packages for Every Trip</h3><p>Day trips, holidays, business travel and month-long stays — with better value the longer you drive.</p></div>
    </div>
  </div>
</section>

<section class="light">
  <div class="wrap">
    <p class="eyebrow">How It Works</p>
    <h2>On the road in three steps.</h2>
    <div class="grid grid-3" style="margin-top:52px">
      <div class="card reveal"><div class="step-num">01</div><h3>Choose Your Package</h3><p>Pick 1 day, 3 days, 1 week or 1 month — pricing is clear and upfront.</p></div>
      <div class="card reveal"><div class="step-num">02</div><h3>Book Online</h3><p>Submit your dates and receive a booking reference instantly. We confirm on WhatsApp.</p></div>
      <div class="card reveal"><div class="step-num">03</div><h3>Drive Electric</h3><p>Collect the Nami Vigo EV in Pokhara, sign the rental agreement, and enjoy the drive.</p></div>
    </div>
  </div>
</section>

<?php if ($tests): ?>
<section>
  <div class="wrap">
    <p class="eyebrow">Customer Stories</p>
    <h2>Driven. Loved. Recommended.</h2>
    <div class="grid grid-3" style="margin-top:52px">
      <?php foreach ($tests as $t): ?>
      <div class="card reveal">
        <div class="stars"><?= str_repeat('★', max(1, min(5, (int)$t['rating']))) ?></div>
        <p class="quote">“<?= e($t['quote']) ?>”</p>
        <strong><?= e($t['name']) ?></strong>
        <?php if (!empty($t['location'])): ?><p><?= e($t['location']) ?></p><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="<?= $tests ? 'light' : '' ?>">
  <div class="wrap">
    <p class="eyebrow">Questions</p>
    <h2>Before you drive.</h2>
    <div style="margin-top:36px">
      <?php foreach ($faqList as $f): ?>
      <div class="faq-item"><button class="faq-q" type="button"><?= e($f['question']) ?></button>
        <div class="faq-a"><p><?= e($f['answer']) ?></p></div></div>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:34px"><a class="btn <?= $tests ? 'btn-dark' : 'btn-ghost' ?>" href="faq.php">All Questions</a>
    <a class="btn btn-primary" href="booking.php" style="margin-left:12px">Book Your Ride</a></p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
