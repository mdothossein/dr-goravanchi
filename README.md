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

### وضعیت هاست (۲۹ آذر ۱۴۰۵)

- LiteSpeed با CloudLinux، بدون SSH. ریشهٔ همهٔ دامنه‌ها باید داخل `public_html` باشد. PHP جداگانه برای هر دامنه بسته است (Site Isolation).
- **کل حساب روی PHP 8.4 است، وردپرس هم.** صفحه‌های اصلی وردپرس قبل و بعد از تغییر مقایسه شدند و هیچ فرقی نداشتند. برگشت به 8.2: Select PHP Version.
- ساب‌دامنهٔ `new.dr-goravanchi.com` ساخته شده و ریشه‌اش `public_html/new.dr-goravanchi.com` است.

### چیدمان

- کد: `/home/drgoravanchicom/apps/dr-goravanchi`، بیرون از پوشهٔ وب.
- پوشهٔ `brand/` در ریشهٔ سایت (گل عباسی `gol-abbasi.webp` و سه لوگوی عضویت دکتر) و `uploads/` در ریپو نیستند و فقط روی هاست‌اند. این فایل‌ها از تصاویر سایت وردپرس (`869d7322-….jpg` و `11111111.jpg`) با پس‌زمینهٔ شفاف ساخته شده‌اند. rsync در `.cpanel.yml` به این دو پوشه دست نمی‌زند.
- ریشهٔ ساب‌دامنه: `public_html/new.dr-goravanchi.com`. در اولین deploy، `.cpanel.yml` آن را به لینک (symlink) به `public/` کد تبدیل می‌کند، پس `.env` و دیتابیس هیچ‌وقت از وب در دسترس نیستند.

### راه‌اندازی یک‌باره

حساب هاست SSH ندارد و cPanel نمی‌تواند با کلید به ریپوی خصوصی وصل شود. برای همین از یک توکن فقط‌خواندنی گیت‌هاب استفاده می‌کنیم. این توکن را فقط صاحب حساب وارد می‌کند:

1. **توکن:** GitHub → Settings → Developer settings → Fine-grained tokens → Generate:
   - Repository access: فقط `dr-goravanchi`
   - Permissions → Contents: **Read-only**
2. **Git Version Control** → Create:
   - Clone URL: `https://TOKEN@github.com/mdothossein/dr-goravanchi.git`
   - Repository Path: `/home/drgoravanchicom/apps/dr-goravanchi`
   - بعد از ساخت، Manage → Basic Information → Checked-Out Branch: **production**.
3. **Deploy:** Manage → Pull or Deploy → **Deploy HEAD Commit**. فایل `.cpanel.yml` این کارها را می‌کند: `.env` را با `APP_URL` ساب‌دامنه می‌سازد، کلید برنامه و دیتابیس را می‌سازد، ریشهٔ ساب‌دامنه را لینک می‌کند، migrate را اجرا می‌کند و کش‌ها را می‌سازد.
4. **رمز staging:** در File Manager، فایل `apps/dr-goravanchi/.env` را باز کنید و `STAGING_USER` و `STAGING_PASSWORD` را پر کنید. `SEO_INDEXABLE=false` بماند.
   از Directory Privacy cPanel استفاده نکنید: روی `public/.htaccess` که در گیت است می‌نویسد و deployهای بعدی را خراب می‌کند.
5. **SSL:** SSL/TLS Status → AutoSSL برای ساب‌دامنه.

### هر به‌روزرسانی

Git Version Control → Manage → Pull or Deploy → **Update from Remote** و بعد **Deploy HEAD Commit**.

### روز مهاجرت به dr-goravanchi.com (بعد از تأیید دکتر)

- مقایسهٔ تک‌تک نشانی‌های سایت‌مپ وردپرس با سایت جدید: همهٔ نشانی‌ها باید 200 بدهند، با همان عنوان، توضیحات و canonical.
- ریدایرکت‌های فعلی افزونهٔ drg-blog و 410های `/detail/` در جدول `redirects` باشند.
- نشانی سایت‌مپ‌های وردپرس (`/wp-sitemap.xml` و …) با 301 به `/sitemap.xml` بروند.
- `APP_URL=https://dr-goravanchi.com` و **`SEO_INDEXABLE=true`**، و `STAGING_*` خالی.
- بعد از جابه‌جایی: ارسال `sitemap.xml` در سرچ کنسول، و تا چند هفته بررسی روزانهٔ خطاهای Coverage.
