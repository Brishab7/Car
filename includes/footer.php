<?php $s = settings_all(); ?>
</main>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div>
      <div class="brand brand-footer"><span class="brand-mark">N</span>
        <span class="brand-text"><strong>NAMI VIGO</strong><small>EV RENTAL · POKHARA</small></span></div>
      <p class="footer-tag"><?= e($s['tagline']) ?></p>
      <p>Premium electric vehicle rental in Pokhara, Nepal — for tourists, families, couples, business and corporate travel.</p>
    </div>
    <div>
      <h4>Explore</h4>
      <a href="vehicle.php">Our Vehicle</a><a href="packages.php">Rental Packages</a>
      <a href="booking.php">Book Your Ride</a><a href="about.php">About Us</a><a href="faq.php">FAQ</a>
    </div>
    <div>
      <h4>Contact</h4>
      <a href="tel:<?= e(preg_replace('/[^+\d]/','',$s['phone'])) ?>"><?= e($s['phone']) ?></a>
      <a href="<?= e(wa_link('Hello, I would like to rent the Nami Vigo EV.')) ?>" target="_blank" rel="noopener">WhatsApp us</a>
      <a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a>
      <span><?= e($s['address']) ?></span>
      <span><?= e($s['business_hours']) ?></span>
      <?php if (!empty($s['facebook'])): ?><a href="<?= e($s['facebook']) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
      <?php if (!empty($s['instagram'])): ?><a href="<?= e($s['instagram']) ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
    </div>
    <div>
      <h4>Rental Packages</h4>
      <?php foreach (packages() as $p): ?>
      <a href="booking.php?package=<?= (int)$p['id'] ?>"><?= e($p['name']) ?> — <?= e(money($p['price'])) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="wrap footer-legal">
    <p><?= e(terms_note()) ?></p>
    <p>© <?= date('Y') ?> <?= e($s['site_name']) ?> · Pokhara, Nepal · EV rental Pokhara · Electric car rental Pokhara · Nami Vigo rental Nepal</p>
  </div>
</footer>
<div class="mobile-cta">
  <a class="mc-book" href="booking.php">Book Your Ride</a>
  <a class="mc-wa" href="<?= e(wa_link('Hello, I would like to rent the Nami Vigo EV.')) ?>" target="_blank" rel="noopener">WhatsApp</a>
</div>
<a class="wa-float" href="<?= e(wa_link('Hello, I would like to rent the Nami Vigo EV.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor" aria-hidden="true"><path d="M16 3C9.4 3 4 8.3 4 14.9c0 2.4.7 4.7 2 6.7L4 29l7.6-2c1.3.7 2.9 1.1 4.4 1.1 6.6 0 12-5.3 12-11.9S22.6 3 16 3zm0 21.8c-1.5 0-2.9-.4-4.2-1.1l-.3-.2-3.1.8.8-3-.2-.3c-.8-1.3-1.2-2.8-1.2-4.3C7.8 11.1 11.5 7.4 16 7.4s8.2 3.7 8.2 8.3-3.7 9.1-8.2 9.1zm4.5-6.6c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1-2.2-1.1-3.7-2.3-4.6-4-.2-.3 0-.5.1-.6l.5-.6c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9 1.1 2.2 2.9 4.1 5.3 5.3 1.7.9 2.4 1 3.3.8.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
</a>
<script src="assets/js/main.js" defer></script>
</body>
</html>
