<?php
require_once __DIR__ . '/functions.php';
$page = $page ?? 'home';
$title = setting('seo_' . $page . '_title', setting('site_name'));
$desc  = setting('seo_' . $page . '_desc', setting('tagline'));
$heroImg = hero_image_url();
function nav_link(string $href, string $label, string $key, string $page): void {
    echo '<a href="' . e($href) . '"' . ($key === $page ? ' class="active"' : '') . '>' . e($label) . '</a>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="keywords" content="EV rental Pokhara, Electric car rental Pokhara, Nami Vigo rental Nepal, Premium car rental Pokhara, Electric vehicle hire Nepal">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<?php if ($heroImg): ?><meta property="og:image" content="<?= e($heroImg) ?>"><?php endif; ?>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='18' fill='%230a0a0b'/%3E%3Ctext x='50' y='66' font-size='52' text-anchor='middle' fill='%2338b6ff' font-family='Arial' font-weight='bold'%3EN%3C/text%3E%3C/svg%3E">
<link rel="stylesheet" href="assets/css/style.css">
<script type="application/ld+json">
<?= json_encode([
  '@context' => 'https://schema.org', '@type' => 'AutoRental',
  'name' => setting('site_name'), 'description' => $desc,
  'telephone' => setting('phone'), 'email' => setting('email'),
  'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Pokhara', 'addressCountry' => 'NP'],
  'areaServed' => 'Pokhara, Nepal', 'priceRange' => 'NPR 7,000 – 126,000',
], JSON_UNESCAPED_SLASHES) ?>
</script>
</head>
<body>
<header class="site-header" id="siteHeader">
  <a class="brand" href="index.php">
    <span class="brand-mark">N</span>
    <span class="brand-text"><strong>NAMI VIGO</strong><small>EV RENTAL · POKHARA</small></span>
  </a>
  <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false"><span></span><span></span></button>
  <nav class="main-nav" id="mainNav">
    <?php nav_link('index.php','Home','home',$page); nav_link('vehicle.php','Our Vehicle','vehicle',$page);
          nav_link('packages.php','Packages','packages',$page); nav_link('about.php','About','about',$page);
          nav_link('faq.php','FAQ','faq',$page); nav_link('contact.php','Contact','contact',$page); ?>
    <a class="btn btn-primary btn-nav" href="booking.php">Book Your Ride</a>
  </nav>
</header>
<main>
<?php if ($f = take_flash()): ?><div class="flash flash-<?= e($f[1]) ?>"><?= e($f[0]) ?></div><?php endif; ?>
