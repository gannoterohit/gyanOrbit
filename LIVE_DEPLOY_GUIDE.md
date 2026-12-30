# GyanOrbit — Live Deployment & Cron Job Guide

Ye file reference ke liye save ki gayi hai taaki live deploy karte waqt koi step miss na ho.

---

## 1. Cron Job Setup (Live Server)

Aapke project me **3 automated tasks** scheduled hain ([routes/console.php](routes/console.php)):
1. **`posts:publish-scheduled`** — Har **1 minute** me scheduled articles auto-publish karta hai.
2. **`gyanorbit:backup`** — Roz raat **2:30 AM** database ka automatic SQL backup leta hai.
3. **`gyanorbit:check-broken-links`** — Har **Sunday 12:00 AM** broken links scan karke `/admin/seo-health` update karta hai.

### Linux / VPS (`crontab -e`)
Sirf yeh **1 line** add karein:
```cron
* * * * * cd /path/to/gyanorbit && php artisan schedule:run >> /dev/null 2>&1
```

### cPanel → Cron Jobs
- **Setting:** Once Per Minute (`* * * * *`)
- **Command:**
  ```bash
  cd /home/YOUR_USERNAME/public_html && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
  ```
  *(Apne hosting ke actual project path aur PHP binary path ke hisaab se adjust karein.)*

### Verify Commands
```bash
php artisan schedule:list
php artisan schedule:run
```

---

## 2. Live `.env` Checklist

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
LOG_LEVEL=error
SESSION_SECURE_COOKIE=true

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-smtp-user
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="GyanOrbit"
```

---

## 3. One-Time Deploy Commands

```bash
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 4. Admin Panel Me Live Keys Set Karein

- **OneSignal:** Dashboard me apna live HTTPS domain (`https://yourdomain.com`) update karein.
- **Google Analytics 4:** Admin → Website Settings → `GA4 Measurement ID` (`G-XXXXXXXXXX`).
- **Google Search Console:** Meta verify karke `https://yourdomain.com/sitemap.xml` submit karein.
- **Google AdSense:** 25–30 original articles ke baad apply karein → Admin → AdSense & Ads → `Settings & Auto Ads` (`ca-pub-...`) + `Ads.txt`.
- **Cloudflare (Free Tier):** Brotli/Gzip + HTTP/3 + Full (Strict) SSL ON karein (Mobile Lighthouse 85 → 95+).
- **Author Profiles:** `/admin/authors` me real photo, short bio aur LinkedIn/X links add karein.
