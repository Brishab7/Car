# Nami Vigo EV Rental — Premium Electric Vehicle Rental, Pokhara

**Experience Premium Electric Mobility.** · *Drive Electric. Experience More.*

A complete, production-oriented luxury EV rental business website: HTML5/CSS3/vanilla JS +
Core PHP 8 + MySQL (PDO prepared statements). No frameworks. XAMPP and InfinityFree compatible.

**Design preview (static):** `demo/index.html` — mirrors the live design with the real vehicle
photo and a WhatsApp booking form. On GitHub Pages: `https://brishab7.github.io/Car/demo/`
(enable in repo **Settings → Pages → Deploy from branch → main** if it 404s).
PHP cannot run on GitHub Pages, so booking/admin need XAMPP or PHP hosting.

## Rental packages (seeded, admin-editable)

| Package | Total | Effective/day |
|---|---|---|
| 1 Day | NPR 7,000 | NPR 7,000 |
| 3 Days | NPR 19,500 | NPR 6,500 |
| 1 Week — Most Popular | NPR 42,000 | NPR 6,000 |
| 1 Month — Best Value | NPR 126,000 | NPR 4,200 |

Final rental terms, security deposit, charging arrangements, mileage limits and additional
charges are subject to the rental agreement (shown wherever pricing appears).

## Folder structure

```
index.php vehicle.php packages.php booking.php about.php contact.php faq.php   Frontend pages
setup.php                 One-time installer (delete after install)
includes/                 functions.php (DB, settings, helpers), header/footer, package cards,
                          hero_image_data.php (default vehicle photo, embedded)
admin/                    login, dashboard+calendar, bookings, packages, vehicle, gallery,
                          customers, testimonials, faqs, content, seo, settings, messages, profile
assets/css|js|images      Design system, interactions, vehicle photo
database/schema.sql       Normalized MySQL schema
uploads/gallery/          Admin-uploaded vehicle photos (script execution disabled)
demo/index.html           Static design preview for GitHub Pages
config/                   config.php created by setup.php (never commit credentials)
```

## Database

`admin_users`, `login_attempts`, `vehicle`, `vehicle_gallery`, `rental_packages`,
`customers`, `bookings` (FK → customer + package), `testimonials`, `faqs`,
`settings` (key-value: contact, content, SEO), `contact_messages`.
Indexes on booking dates/status and customer phone/email; timestamps throughout.

## Booking workflow

Customer picks package → price auto-calculates (JS + verified server-side from DB) →
dates checked against **confirmed** bookings (overlap blocked with a clear message) →
customer upserted by phone → booking saved as **Pending** with reference `NV-XXXXXX` →
confirmation screen + prefilled WhatsApp deep link → best-effort email to owner/customer
(`mail()`, failures never break booking) → admin approves/rejects in **Admin → Bookings**;
confirming re-checks overlap server-side, so two confirmed bookings can never clash.
Statuses: Pending / Confirmed / Rejected / Completed / Cancelled.

## Design system

Light editorial luxury (redesigned 2026-12-23 after owner feedback): white / warm
off-white canvas, near-black ink, silver-grey hairlines, ONE electric-blue accent
(#2563EB) for booking CTAs; black only as deliberate bands (footer, weekly package,
price summary). Large headlines, generous whitespace, restrained reveal
animations, floating WhatsApp button, mobile-first booking. The supplied white-background
white vehicle photo sits integrated on the white canvas with a soft ground shadow — never stretched, no framed box.

## Security

PDO prepared statements everywhere · `password_hash`/`password_verify` · session
regeneration + HttpOnly/SameSite cookies + 8h admin idle timeout · CSRF on every form ·
login throttling (5 failures → 15 min lock) · output escaping · upload MIME + content
validation, randomized filenames, 5 MB cap, no executables, `uploads/` script execution
disabled · `config/` denied by `.htaccess` · credentials never in the repo.

## Install — XAMPP (localhost)

1. Start **Apache + MySQL** in XAMPP.
2. Copy this folder to `C:\xampp\htdocs\nami-vigo` (or extract the ZIP there).
3. Open `http://localhost/nami-vigo/setup.php`.
4. DB host `localhost`, name `nami_vigo_rental`, user `root`, password empty.
   Set your admin name/email/password → **Install**.
5. **Delete `setup.php`**, then log in at `http://localhost/nami-vigo/admin/`.

## Install — InfinityFree

1. In the control panel, create a MySQL database and note host/name/user/password.
2. Upload all files to `htdocs/` via File Manager/FTP.
3. Open `https://your-domain/setup.php`, enter the database details + admin account → Install.
4. **Delete `setup.php`** immediately. Ensure `uploads/gallery/` is writable.
5. Note: free hosting email (`mail()`) is limited — WhatsApp confirmation is the reliable path.

## After install — owner checklist

- **Admin → Vehicle Gallery:** upload real exterior/interior photos; tick one as hero.
- **Admin → Vehicle Information:** fill real seating, range, battery, charging, features
  (seeded as “—”; nothing was invented).
- **Admin → General Settings:** confirm phone/WhatsApp/email/address/hours, add Maps embed + socials.
- **Admin → Rental Packages:** adjust prices any time — website updates instantly.
- **Admin → FAQs:** set your real deposit, licence, charging, mileage and cancellation policy.
- **Admin → Testimonials:** add real customer reviews (none are faked; section hides until added).

## SEO

Unique titles/meta/OG per page (editable in Admin → SEO), AutoRental JSON-LD,
`sitemap.xml`, `robots.txt`, clean URLs via `.htaccess` (`.php` fallback always works),
lazy-loaded gallery images. Keywords: EV rental Pokhara · Electric car rental Pokhara ·
Nami Vigo rental Nepal · Premium car rental Pokhara · Electric vehicle hire Nepal.
After going live on a real domain: verify in Google Search Console and submit `sitemap.xml`.
