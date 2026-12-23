<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

define('BASE_PATH', dirname(__DIR__));

function e($v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }

function db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) return $pdo;
    $file = BASE_PATH . '/config/config.php';
    if (!is_file($file)) return $pdo = null;
    $c = require $file;
    try {
        $pdo = new PDO(
            'mysql:host=' . $c['db_host'] . ';dbname=' . $c['db_name'] . ';charset=utf8mb4',
            $c['db_user'], $c['db_pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
             PDO::ATTR_EMULATE_PREPARES => false]
        );
    } catch (Throwable $ex) { $pdo = null; }
    return $pdo;
}

function default_settings(): array
{
    return [
        'site_name' => 'Nami Vigo EV Rental',
        'tagline' => 'Experience Premium Electric Mobility.',
        'phone' => '+977 9844923738',
        'whatsapp' => '9779844923738',
        'email' => 'brishabchalise1@gmail.com',
        'address' => 'Pokhara, Nepal',
        'business_hours' => 'Every day, 7:00 AM – 9:00 PM',
        'maps_embed' => '',
        'facebook' => '', 'instagram' => '',
        'hero_title' => 'Drive Electric. Experience More.',
        'hero_text' => 'Premium Nami Vigo EV rental in Pokhara — silent, stylish and effortlessly comfortable. Book in minutes, drive with confidence.',
        'about_text' => 'We bring a premium electric driving experience to Pokhara. One beautifully maintained Nami Vigo EV, transparent rental packages, and a customer-first service — for tourists, families, couples, business professionals and corporate clients.',
        'mission_text' => 'Our mission is simple: make premium electric mobility in Nepal easy, trustworthy and enjoyable — clean travel without compromising comfort or style.',
        'why_text' => 'Electric mobility means a quieter cabin, smooth instant power, lower running cost and cleaner air for the places we love. Around Pokhara and beyond, it simply feels better.',
        'seo_home_title' => 'EV Rental Pokhara | Nami Vigo EV Premium Electric Car Rental Nepal',
        'seo_home_desc' => 'Premium Nami Vigo EV rental in Pokhara, Nepal. Electric car rental from NPR 7,000/day. Weekly and monthly packages, WhatsApp booking, premium service.',
        'seo_vehicle_title' => 'Our Vehicle — Nami Vigo EV | Premium Electric Car Rental Pokhara',
        'seo_vehicle_desc' => 'Explore the Nami Vigo EV available for premium rental in Pokhara: gallery, specifications, comfort and safety features.',
        'seo_packages_title' => 'Rental Packages | Electric Vehicle Hire Nepal — Nami Vigo EV',
        'seo_packages_desc' => 'Nami Vigo EV rental packages in Pokhara: 1 day NPR 7,000, 3 days NPR 19,500, 1 week NPR 42,000, 1 month NPR 126,000.',
        'seo_booking_title' => 'Book Your Ride | Nami Vigo EV Rental Pokhara',
        'seo_booking_desc' => 'Book the premium Nami Vigo EV in Pokhara online. Choose your package and dates — instant booking reference and WhatsApp confirmation.',
        'seo_about_title' => 'About Us | Premium EV Rental in Pokhara, Nepal',
        'seo_about_desc' => 'A premium electric vehicle rental service in Pokhara built on trust, comfort and customer-first service.',
        'seo_contact_title' => 'Contact | Nami Vigo EV Rental Pokhara',
        'seo_contact_desc' => 'Contact Nami Vigo EV Rental in Pokhara by phone, WhatsApp or email. Premium electric car hire in Nepal.',
        'seo_faq_title' => 'FAQ | EV Rental Pokhara — Booking, Deposit, Charging',
        'seo_faq_desc' => 'Answers about booking, security deposit, driving licence, charging, mileage, cancellation and payment for Nami Vigo EV rental in Pokhara.',
    ];
}

function settings_all(): array
{
    static $s = null;
    if ($s !== null) return $s;
    $s = default_settings();
    $pdo = db();
    if ($pdo) {
        try {
            foreach ($pdo->query('SELECT setting_key, setting_value FROM settings') as $r) {
                $s[$r['setting_key']] = $r['setting_value'];
            }
        } catch (Throwable $ex) {}
    }
    return $s;
}
function setting(string $key, string $fallback = ''): string
{
    $s = settings_all();
    return isset($s[$key]) && $s[$key] !== '' ? (string)$s[$key] : $fallback;
}

function default_packages(): array
{
    return [
        ['id'=>1,'name'=>'1 Day Rental','days'=>1,'price'=>7000,'badge'=>'','highlights'=>"Perfect for a Pokhara day trip\nPremium EV experience\nFlexible pickup in Pokhara",'sort_order'=>1],
        ['id'=>2,'name'=>'3 Days Rental','days'=>3,'price'=>19500,'badge'=>'','highlights'=>"Ideal short getaway\nSave vs daily rate\nFlexible pickup in Pokhara",'sort_order'=>2],
        ['id'=>3,'name'=>'1 Week Rental','days'=>7,'price'=>42000,'badge'=>'Most Popular','highlights'=>"Best for holidays & business trips\nStrong weekly saving\nPriority booking support",'sort_order'=>3],
        ['id'=>4,'name'=>'1 Month Rental','days'=>30,'price'=>126000,'badge'=>'Best Value','highlights'=>"Lowest effective daily rate\nLong-stay & corporate friendly\nPriority booking support",'sort_order'=>4],
    ];
}
function packages(bool $activeOnly = true): array
{
    $pdo = db();
    if ($pdo) {
        try {
            $sql = 'SELECT * FROM rental_packages' . ($activeOnly ? ' WHERE is_active=1' : '') . ' ORDER BY sort_order, days';
            $rows = $pdo->query($sql)->fetchAll();
            if ($rows) return $rows;
        } catch (Throwable $ex) {}
    }
    return default_packages();
}

function default_faqs(): array
{
    return [
        ['question'=>'How do I book the Nami Vigo EV?','answer'=>'Choose a rental package, submit the booking form with your dates, and you will receive a booking reference instantly. We then confirm availability with you by phone or WhatsApp.'],
        ['question'=>'What rental durations are available?','answer'=>'1 day, 3 days, 1 week and 1 month packages are available. Longer rentals have a lower effective daily price. Custom durations can be discussed with us directly.'],
        ['question'=>'Is a security deposit required?','answer'=>'A refundable security deposit may apply. The exact deposit amount and conditions are confirmed in the rental agreement before handover.'],
        ['question'=>'What driving licence do I need?','answer'=>'A valid driving licence appropriate for the vehicle category is required, along with a government-issued ID. International visitors should carry their licence and, where applicable, an International Driving Permit. Final requirements are stated in the rental agreement.'],
        ['question'=>'How does charging work?','answer'=>'Charging arrangements are explained at handover and confirmed in the rental agreement, including the charge level at pickup and return expectations.'],
        ['question'=>'Is there a mileage limit?','answer'=>'Mileage terms, if any, and additional charges beyond them are defined in the rental agreement for your package.'],
        ['question'=>'What is the cancellation policy?','answer'=>'Please inform us as early as possible if your plans change. Cancellation terms are confirmed at booking and stated in the rental agreement.'],
        ['question'=>'What happens if I return the car late?','answer'=>'Late return charges may apply as stated in the rental agreement. If you are delayed, message us on WhatsApp so we can help.'],
        ['question'=>'What payment methods do you accept?','answer'=>'Payment methods are confirmed during booking confirmation. Please ask us on WhatsApp for the options available for your rental.'],
    ];
}
function faqs(): array
{
    $pdo = db();
    if ($pdo) {
        try {
            $rows = $pdo->query('SELECT * FROM faqs WHERE is_published=1 ORDER BY sort_order, id')->fetchAll();
            if ($rows) return $rows;
        } catch (Throwable $ex) {}
    }
    return default_faqs();
}

function testimonials(): array
{
    $pdo = db();
    if (!$pdo) return [];
    try { return $pdo->query('SELECT * FROM testimonials WHERE is_published=1 ORDER BY sort_order, id')->fetchAll(); }
    catch (Throwable $ex) { return []; }
}

function vehicle(): array
{
    $v = ['name'=>'Nami Vigo EV','tagline'=>'Experience Premium Electric Mobility.','seating'=>'—','range_km'=>'—',
          'battery'=>'—','charging'=>'Charging arrangements are confirmed in the rental agreement.',
          'comfort_features'=>"Quiet, refined electric cabin\nSmooth automatic drive\nPremium interior finish",
          'safety_features'=>"Modern safety systems\nWell-maintained, inspected vehicle\nSupport throughout your rental",
          'description'=>'A premium electric vehicle for Pokhara and beyond — elegant, silent and effortlessly comfortable for city drives, lakeside evenings and longer journeys.',
          'hero_image'=>''];
    $pdo = db();
    if ($pdo) {
        try {
            $row = $pdo->query('SELECT * FROM vehicle WHERE id=1')->fetch();
            if ($row) $v = array_merge($v, array_filter($row, fn($x) => $x !== null && $x !== ''));
        } catch (Throwable $ex) {}
    }
    return $v;
}

function gallery_images(?string $category = null): array
{
    $pdo = db();
    if (!$pdo) return [];
    try {
        if ($category) {
            $st = $pdo->prepare('SELECT * FROM vehicle_gallery WHERE category=? ORDER BY sort_order, id');
            $st->execute([$category]);
            return $st->fetchAll();
        }
        return $pdo->query('SELECT * FROM vehicle_gallery ORDER BY sort_order, id')->fetchAll();
    } catch (Throwable $ex) { return []; }
}
function hero_image_url(): string
{
    $pdo = db();
    if ($pdo) {
        try {
            $f = $pdo->query('SELECT filename FROM vehicle_gallery WHERE is_hero=1 ORDER BY sort_order LIMIT 1')->fetchColumn();
            if ($f) return 'uploads/gallery/' . $f;
        } catch (Throwable $ex) {}
    }
    $v = vehicle();
    if (!empty($v['hero_image'])) return $v['hero_image'];
    $dataFile = BASE_PATH . '/includes/hero_image_data.php';
    return is_file($dataFile) ? (string)require $dataFile : '';
}

function money($n): string { return 'NPR ' . number_format((float)$n); }
function wa_number(): string { return preg_replace('/\D+/', '', setting('whatsapp', '9779844923738')); }
function wa_link(string $text = ''): string
{
    return 'https://wa.me/' . wa_number() . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Session expired. Please go back and try again.');
    }
}
function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'] = [$msg, $type]; }
function take_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }

function booking_reference(): string
{
    return 'NV-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}
/** True if [pickup,return] overlaps a CONFIRMED booking (optionally excluding one id). */
function confirmed_overlap(string $pickup, string $return, ?int $excludeId = null): bool
{
    $pdo = db(); if (!$pdo) return false;
    $sql = "SELECT COUNT(*) FROM bookings WHERE status='confirmed' AND pickup_date <= ? AND return_date >= ?";
    $args = [$return, $pickup];
    if ($excludeId) { $sql .= ' AND id <> ?'; $args[] = $excludeId; }
    $st = $pdo->prepare($sql); $st->execute($args);
    return (int)$st->fetchColumn() > 0;
}
function pending_overlap_count(string $pickup, string $return, ?int $excludeId = null): int
{
    $pdo = db(); if (!$pdo) return 0;
    $sql = "SELECT COUNT(*) FROM bookings WHERE status='pending' AND pickup_date <= ? AND return_date >= ?";
    $args = [$return, $pickup];
    if ($excludeId) { $sql .= ' AND id <> ?'; $args[] = $excludeId; }
    $st = $pdo->prepare($sql); $st->execute($args);
    return (int)$st->fetchColumn();
}

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
    if (time() - (int)($_SESSION['admin_seen'] ?? time()) > 8 * 3600) {
        session_unset(); session_destroy(); header('Location: login.php?timeout=1'); exit;
    }
    $_SESSION['admin_seen'] = time();
}

function terms_note(): string
{
    return 'Final rental terms, security deposit, charging arrangements, mileage limits and any additional charges are subject to the rental agreement.';
}
