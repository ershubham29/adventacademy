# Advent Academy website

Laravel 13 + MySQL + Filament 5. Every piece of website content (pages, sections, courses, menu,
footer, contact details, enquiry form options, SEO) is editable from the admin panel at `/admin`.

## Local setup (Laravel Herd)

```bash
composer install
cp .env.example .env && php artisan key:generate
# create the MySQL database named in DB_DATABASE (default: advent_academy)
php artisan migrate --seed      # imports the original site content + creates an admin user
php artisan storage:link        # needed for uploaded images
```

The seeder prints the admin login. To choose it yourself, set `ADMIN_EMAIL` / `ADMIN_PASSWORD`
in `.env` before seeding, or run `php artisan make:filament-user` any time.

Site: http://advent-academy-website.test · Admin: http://advent-academy-website.test/admin

## What the admin can manage

| Admin menu | Controls |
|---|---|
| **Leads → Enquiries** | Every "Book a demo" form submission. Status tracking, internal notes, WhatsApp/call buttons, CSV export. |
| **Website → Pages** | Each page is a stack of sections (hero, offer banner, program list, FAQ, enquiry form…). Add, reorder, hide or date-limit sections; create new pages; edit SEO title/description/share image. |
| **Website → Courses** | The course blocks on /courses, including optional show-from / show-until dates (e.g. crash courses hide themselves automatically). |
| **Website → Gallery** | Photos for the gallery section on Smart Classrooms (hidden until at least one photo is added). |
| **Website → Site settings** | Name, logo, phone, WhatsApp number, address, maps link, social links, main menu, footer, enquiry form options and messages, default SEO, analytics code, 404 text. |

## How it fits together

- `app/Filament/Support/PageBlocks.php` defines the section types; each has a Blade view in `resources/views/blocks/`.
- `resources/views/layouts/site.blade.php` is the shared header/footer, driven by `setting()` values.
- Enquiry form: JavaScript saves the lead (`POST /enquiry`) and opens WhatsApp with the details; without JavaScript the server saves it and redirects to WhatsApp. Optional email alert via **Site settings → Enquiry form** (needs `MAIL_*` in `.env`).
- Old `.html` URLs (e.g. `/about.html`) 301-redirect to the new clean URLs. `/sitemap.xml` is generated from published pages.
- Front-end styles and scripts are plain files in `public/css/style.css` and `public/js/main.js` (no build step).

## Tests

```bash
php artisan test
```

## Deploying

Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://www.adventacademy.in` and the MySQL credentials, then
`composer install --no-dev -o && php artisan migrate --force --seed && php artisan storage:link && php artisan optimize`.
`public/robots.txt` points to the production sitemap URL.
