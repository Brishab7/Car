<?php $page = 'faq'; require __DIR__ . '/includes/header.php'; ?>
<section class="page-hero"><div class="wrap">
  <p class="eyebrow">FAQ</p>
  <h1>Questions, answered.</h1>
  <p class="lead">Everything about booking, deposit, licence, charging, mileage and payment for Nami Vigo EV rental in Pokhara.</p>
</div></section>
<section class="light" style="padding-top:10px"><div class="wrap" style="max-width:860px">
  <?php foreach (faqs() as $f): ?>
  <div class="faq-item"><button class="faq-q" type="button"><?= e($f['question']) ?></button>
    <div class="faq-a"><p><?= e($f['answer']) ?></p></div></div>
  <?php endforeach; ?>
  <div style="text-align:center;margin-top:52px">
    <h2 style="font-size:1.7rem">Still have a question?</h2>
    <p style="color:#555a62;margin-bottom:26px">Message us — we are happy to help you plan your drive.</p>
    <a class="btn btn-dark" href="<?= e(wa_link('Hello, I have a question about Nami Vigo EV rental.')) ?>" target="_blank" rel="noopener">Ask on WhatsApp</a>
    <a class="btn btn-ghost" style="color:var(--black);border-color:rgba(0,0,0,.3);margin-left:10px" href="booking.php">Book Your Ride</a>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
