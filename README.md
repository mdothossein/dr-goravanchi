# dr-goravanchi.com — سی‌ام‌اس اختصاصی

سایت دوزبانهٔ دکتر فرهود گوراوانچی روی Laravel 13. راهنمای کد و قواعد: [`CLAUDE.md`](CLAUDE.md).

## اجرا روی سیستم توسعه (PHP 8.4)

```bash
composer install
cp .env.example .env   # APP_URL=http://localhost:8000 و APP_DEBUG=true
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
php artisan test && vendor/bin/pint --test
```

## استقرار روی cPanel (بدون SSH)

کد از شاخهٔ `production` می‌آید که GitHub Actions بعد از سبز شدن تست‌های `main` می‌سازد (همان کد به‌اضافهٔ `vendor/`).

### راه‌اندازی یک‌باره روی new.dr-goravanchi.com

1. **ساب‌دامنه:** Domains → Create A New Domain → `new.dr-goravanchi.com`، با Document Root برابر `new.dr-goravanchi.com/public`.
2. **PHP:** Select PHP Version → Per Domain Settings → `new.dr-goravanchi.com` → **8.4**. این افزونه‌ها روشن باشند: intl، mbstring، pdo_sqlite، sqlite3، gd، fileinfo، opcache. وردپرس روی 8.2 می‌ماند.
3. **کلید گیت‌هاب:** SSH Access → Manage SSH Keys → Generate Key (بدون رمز). کلید عمومی را در گیت‌هاب در Settings → Deploy keys مخزن، فقط‌خواندنی، اضافه کنید.
4. **Git Version Control** → Create:
   - Clone URL: `git@github.com:mdothossein/dr-goravanchi.git`
   - Repository Path: `/home/drgoravanchicom/new.dr-goravanchi.com` (باید خالی باشد)
   - بعد از ساخت، Basic Information → Checked-Out Branch: **production**.
5. **.env:** در File Manager، `.env.example` را به `.env` کپی و این‌ها را تنظیم کنید:
   - `APP_URL=https://new.dr-goravanchi.com`
   - **`SEO_INDEXABLE=false`**
   - `STAGING_USER` و `STAGING_PASSWORD`
6. **Deploy:** Git Version Control → Manage → Pull or Deploy → **Deploy HEAD Commit**. فایل `.cpanel.yml` کلید برنامه و دیتابیس را می‌سازد، migrate را اجرا می‌کند و کش‌ها را می‌سازد.
7. **رمز دوم:** Directory Privacy → پوشهٔ `new.dr-goravanchi.com` → رمز بگذارید.
8. **SSL:** SSL/TLS Status → AutoSSL برای ساب‌دامنه.

### هر به‌روزرسانی

Git Version Control → Manage → Pull or Deploy → **Update from Remote** و بعد **Deploy HEAD Commit**.

### روز مهاجرت به dr-goravanchi.com (بعد از تأیید دکتر)

- مقایسهٔ تک‌تک نشانی‌های سایت‌مپ وردپرس با سایت جدید: همهٔ نشانی‌ها باید 200 بدهند، با همان عنوان، توضیحات و canonical.
- ریدایرکت‌های فعلی افزونهٔ drg-blog و 410های `/detail/` در جدول `redirects` باشند.
- نشانی سایت‌مپ‌های وردپرس (`/wp-sitemap.xml` و …) با 301 به `/sitemap.xml` بروند.
- `APP_URL=https://dr-goravanchi.com` و **`SEO_INDEXABLE=true`**، و `STAGING_*` خالی.
- بعد از جابه‌جایی: ارسال `sitemap.xml` در سرچ کنسول، و تا چند هفته بررسی روزانهٔ خطاهای Coverage.
