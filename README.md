# GyanOrbit

**Explore Knowledge. Discover More.**

GyanOrbit is a complete, modern, multilingual, SEO-focused **Laravel blog and knowledge-sharing platform** built on a **No-Build Frontend Architecture** (Blade + Tailwind CSS CDN + Vanilla JavaScript + Quill 2 CDN). It runs locally on XAMPP and deploys directly to **Hostinger Shared Web Hosting** with **no Vite, no Node.js, and no npm build step**.

---

## 1. Tech Stack

- **Backend:** Laravel 13, PHP 8.3+ (tested on PHP 8.5)
- **Database:** MySQL / MariaDB
- **Frontend:** Blade Templates, Tailwind CSS CDN, Vanilla JavaScript
- **Rich Text Editor:** Quill 2 CDN (zero API key, direct server image upload)
- **Icons & Fonts:** Lucide Icons CDN, Google Fonts (`Newsreader` + `Source Sans 3`)
- **Build Tools:** None (`package.json`, Vite, Node.js, and npm are NOT used)

---

## 2. Requirements

- PHP 8.3+ with extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`, `gd`, `intl`
- Composer 2
- MySQL or MariaDB

---

## 3. Local Setup (XAMPP)

1. Create a MySQL database named `gyanorbit` (`utf8mb4_unicode_ci`).
2. Copy `.env.example` to `.env` and configure:
   - `APP_URL=http://localhost/gyanorbit/public`
   - `DB_DATABASE=gyanorbit`, `DB_USERNAME=root`, `DB_PASSWORD=`
   - `ADMIN_EMAIL` and a strong `ADMIN_PASSWORD`
3. Install PHP dependencies, migrate, seed, and link storage:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

4. Open in browser:
   - **Public Website:** `http://localhost/gyanorbit/public`
   - **Admin Panel:** `http://localhost/gyanorbit/public/admin/login`

---

## 4. Seeders Included (`DatabaseSeeder`)

Running `php artisan migrate --seed` (all seeders are **idempotent** — safe to re-run without duplicates):

| Seeder | What It Creates |
| :--- | :--- |
| `RolePermissionSeeder` | 3 system roles (`super-admin`, `editor`, `author`) + 25 built-in permissions |
| `SettingSeeder` | 21 dynamic Business, SEO, Google Analytics, Search Console, AdSense, Contact & Social settings |
| `AdminUserSeeder` | Initial Super Admin account from `.env` (`ADMIN_EMAIL` / `ADMIN_PASSWORD`) |
| `CategorySeeder` | 5 initial categories with `en`, `hi`, and `hi-Latn` translations |
| `PageSeeder` | 6 editable CMS static pages (`about-us`, `contact-us`, `privacy-policy`, `terms-and-conditions`, `disclaimer`, `cookie-policy`) |
| `SampleBlogSeeder` | 5 rich HTML sample blog articles (1 per category × 3 languages = 15 translations), 5 tags, and 5 **locally stored cover images** in `storage/app/public/media/seed/` |

Run only the sample blog seeder anytime:

```bash
php artisan db:seed --class=SampleBlogSeeder
```

---

## 5. What Is Built & Currently Working

### A. Public Website (Full-Width Responsive Magazine UI)
- **Top Utility Strip & Sticky Header:** Live date, tagline, dynamic social icons, globe language switcher (`English` / `हिन्दी` / `Hinglish`), navigation pills, rounded search bar, and mobile drawer menu.
- **Homepage (`/`):** Hero banner with spotlight card & search, floating 5-category icon strip, Featured Magazine Grid, Latest Articles grid, Editor's Picks, sticky right sidebar (Ranked Popular Articles, Orange Newsletter Card, About card, Ad Slot), and bottom category grid.
- **Article Detail (`/{locale}/{slug}`):**
  - Routes: `/en/{slug}`, `/hi/{slug}`, `/hi-latn/{slug}`
  - Top reading progress bar, breadcrumb, category pill, language switcher pills
  - Author chip, published & updated dates, **estimated reading time**, and **`A-` / `A` / `A+` font size controls**
  - **Auto-generated Table of Contents** from `H2`/`H3` headings
  - Rich HTML rendering via `App\Support\HtmlSanitizer` (Quill 2 parity: headings, bold/italic, bullet/ordered lists, blockquotes, code blocks, inline images, alignments)
  - Social share bar (`WhatsApp`, `X / Twitter`, `LinkedIn`, `Telegram`, `Copy Link`)
  - Related Articles grid, Author Bio card, moderated Comments section, and sticky right sidebar
- **Other Public Pages (Consistent Magazine + Sidebar Layout):**
  - `/search` — Search results across published articles
  - `/category/{slug}` — Category listing
  - `/tag/{slug}` — Tag listing
  - `/author/{id}` — Author profile & published articles
  - `/page/{slug}` — Editable CMS static pages (includes live Contact Us form on `/page/contact-us`)
  - Branded `404` and `403` error pages
- **Smart Multilingual Fallback:** Visitors can switch the site language anytime. If an article has a published translation in that language, it renders that version; otherwise it gracefully falls back to whichever published language the article was written in (with a language badge).

### B. Admin Panel (Full-Width Modern CMS Studio)
- **Responsive Shell:** Fixed full-height navy sidebar on desktop, slide-over drawer with backdrop on mobile/tablet, grouped sections (`Overview`, `Content`, `Engagement & SEO`, `System`), sticky top bar, crisp input borders, and flash banners.
- **Dashboard (`/admin`):** Live database counts (`Total Articles`, `Published`, `Drafts`, `Pending Review`, `Scheduled`, `Authors`, `Categories`, `Tags`, `Comments`, `Subscribers`, `Unread Messages`) + recent activity feed.
- **Articles (`/admin/articles`):**
  - **Create (`/admin/articles/create`):** 6amMart-style **3-Step Wizard** (`1 Content` → `2 SEO & Cover` → `3 Publish`) with attached `English | हिन्दी | Hinglish` tabs (fill any 1, 2, or all 3 languages in one submit).
  - **Edit (`/admin/articles/{id}/edit`):** Full-width 3-step wizard with live cover image preview, independent per-locale editing, and Step 3-only Editorial Workflow (`Submit`, `Publish`, `Schedule`, `Reject with feedback`) + Revision History.
  - **Quill 2 Rich Text Editor:** Headings, Bold/Italic/Underline/Strike, Lists, Blockquote, Code Block, Links, and **real server image upload** (`POST /admin/media/editor-upload` saving to `storage/app/public/media/YYYY/MM/`).
  - **Direct Cover Image Upload:** Upload cover photos directly inside Create/Edit Article or choose from Media Library.
  - **Trash & Restore:** Soft deletes supported.
- **Categories (`/admin/categories`):** Compact single tabbed form (`en`, `hi`, `hi-Latn` with translation status dots), display order, status, SEO fields.
- **Tags (`/admin/tags`):** Create and delete topic tags used in Step 3 of articles.
- **Media Library (`/admin/media`):** Secure raster image upload (JPG, PNG, WebP, GIF, max 5 MB, SVG blocked, UUID filenames), search, preview grid, alt text editor, **Copy URL** button, and delete.
- **Pages (`/admin/pages`):** Compact tabbed editor for the 6 CMS static pages + footer visibility toggle.
- **Authors (`/admin/authors`):** Compact expandable author list with job title and bio editing.
- **Comments (`/admin/comments`):** Filter & moderate (`pending`, `approved`, `spam`, delete).
- **Newsletter (`/admin/newsletter`):** Subscriber list, active count, toggle status, delete.
- **Messages (`/admin/contacts`):** Contact form inbox with 5 inquiry types, read/unread toggle, delete.
- **Ad Slots (`/admin/ads`):** Collapsible Google AdSense / custom ad slot manager (`homepage_top`, `homepage_between`, `article_below_title`, `article_middle`, `article_bottom`, `sidebar`). Empty/inactive slots render nothing publicly.
- **Redirects (`/admin/redirects`):** Global `301` / `302` redirect manager with hit tracking.
- **Business Settings (`/admin/settings`):** 4-tab dynamic settings panel:
  - *General & Branding* (Name, Default Language, Tagline, Description)
  - *SEO & Google* (Default SEO Title/Description/Keywords, **Google Analytics GA4 ID**, **Search Console Verification Key**, **AdSense Publisher ID**)
  - *Social Links* (Facebook, Instagram, X, YouTube, LinkedIn, Telegram, WhatsApp — auto-shown in header/footer when filled)
  - *Contact & Footer* (Email, Phone, Office Address, Copyright text)
- **Users, Roles, Permissions & Activity Logs:** Full RBAC CRUD with backend policies/middleware and audit logging.

---

## 6. SEO Features (A to Z)

- Meta Title, Meta Description, and **Meta Keywords** (per-article + global defaults)
- Canonical URLs (custom or self-referencing)
- Reciprocal `hreflang` (`en`, `hi`, `hi-Latn`, `x-default`)
- Open Graph & Twitter Card tags (`og:type=article`, `og:image`, `summary_large_image`)
- JSON-LD Structured Data (`Article`, `BreadcrumbList`, `Organization`)
- Dynamic `/sitemap.xml` (published content only, with reciprocal `xhtml:link hreflang` alternates)
- Dynamic `/robots.txt` (disallows `/admin/` and `/search`, links `/sitemap.xml`)
- Global `301` / `302` Redirect middleware (`HandleRedirects`)
- Dynamic GA4 & Google Search Console verification tag injection from Business Settings

---

## 7. Security & Architecture Highlights

- Backend policies & permission middleware on all admin routes (never UI-only)
- Safe HTML sanitizer (`App\Support\HtmlSanitizer`) allowing editorial formatting and safe raster images while blocking `<script>`, inline `on*` handlers, `javascript:`, `vbscript:`, and `data:image/svg+xml`
- CSRF protection, password hashing, honeypot spam protection, and rate limiting (`throttle`) on public forms
- Secure file uploads (MIME + extension allowlist, 5 MB limit, UUID filenames, no SVG)

---

## 8. Scheduled Publishing (Cron)

Scheduled articles publish automatically via:

```bash
php artisan posts:publish-scheduled
```

On Hostinger Shared Hosting, add a Cron Job running every minute:

```bash
* * * * * /usr/bin/php /home/YOUR_USER/public_html/artisan schedule:run >> /dev/null 2>&1
```

Check locally:

```bash
php artisan schedule:list
```

---

## 9. Hostinger Shared Hosting Deployment

1. Upload the project files (keep `.env` private; make sure `storage/app/public/media/seed/` is included if you want the sample cover images).
2. Point the domain document root to `public/`.
3. Install PHP dependencies and run production commands (set `APP_ENV=production` and `APP_DEBUG=false` in `.env`):

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force --seed
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

4. Do **not** run `npm install` or `npm run build` — no frontend build step exists in this project.

---

## 10. Running Automated Tests

```bash
php artisan test
```

Latest verified suite: **31 passed (222 assertions)**.
