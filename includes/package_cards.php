<?php /* expects $pkgs */ ?>
<div class="grid grid-4">
<?php foreach ($pkgs as $p):
  $perDay = (int)round((float)$p['price'] / max(1, (int)$p['days']));
  $featured = !empty($p['badge']) && (int)$p['days'] < 28;
  $best = !empty($p['badge']) && (int)$p['days'] >= 28; ?>
  <article class="card pkg reveal<?= $featured ? ' featured' : ($best ? ' best' : '') ?>">
    <?php if ($featured): ?><span class="badge"><?= e($p['badge']) ?></span><?php endif; ?>
    <span class="days"><?= e($p['name']) ?></span>
    <div class="price"><?= e(money($p['price'])) ?></div>
    <div class="perday"><?= e(money($perDay)) ?> effective per day</div>
    <ul>
      <?php foreach (array_filter(array_map('trim', explode("\n", (string)($p['highlights'] ?? '')))) as $h): ?>
      <li><?= e($h) ?></li>
      <?php endforeach; ?>
    </ul>
    <a class="btn <?= ($featured || $best) ? 'btn-primary' : 'btn-dark' ?>" href="booking.php?package=<?= (int)$p['id'] ?>">Book This Package</a>
  </article>
<?php endforeach; ?>
</div>
<p class="terms-note"><?= e(terms_note()) ?></p>
