# NiagaHub — Laravel Open Source eCommerce for Indonesia

> Based on Bagisto 2.4.x (Laravel 12 + Vue.js) with full Indonesian localization: payments, shipping, language & business workflow.

**Owner / Developer: Lindu Cipta**
**WhatsApp: [+6281296052010](https://wa.me/6281296052010) — click to chat**

---

## 🌐 Language / Bahasa / اللغة

- [🇬🇧 English](#-english)
- [🇮🇩 Bahasa Indonesia](#-bahasa-indonesia)
- [🇸🇦 العربية](#-العربية-arabic)

---

<a id="-english"></a>
## 🇬🇧 English

### 1. About NiagaHub

NiagaHub is an open-source, multi-channel eCommerce platform built on **Laravel 12, PHP 8.3, MySQL 8, Vue.js 3 and Tailwind CSS**.

It covers the full online-store lifecycle:

**Storefront (Shop) + Admin Panel + Checkout + Payments + Shipping + Marketing + Reports — in one monorepo.**

Key differentiator vs. vanilla Bagisto: **Indonesia-ready out of the box** — Midtrans / Xendit / DOKU / Tripay / iPaymu / OY! / Flip / QRIS Manual / Bank Transfer (BCA, BRI, BNI, Mandiri) and JNE / J&T / SiCepat / AnterAja / Biteship / KiriminAja shipping.

### 2. Contact & Support

- **Developer:** Lindu Cipta
- **WhatsApp:** [+6281296052010](https://wa.me/6281296052010)
- **Chat now:** https://wa.me/6281296052010?text=Halo%20Lindu%20Cipta%2C%20saya%20tertarik%20dengan%20NiagaHub
- Custom development, installation, migration, themes, payment/shipping integration, and managed hosting are available via WhatsApp.

### 3. Complete Feature List

#### 3.1 Catalog & Products
- 7 product types: **Simple, Configurable, Grouped, Bundle, Downloadable, Virtual, Booking**.
- EAV attribute system: custom attributes, attribute families, groups, swatches, image/file/price/select/multiselect options.
- Category tree (nested set), category banners, SEO slug + meta per category/product.
- Product reviews & ratings, Q&A-ready models, related / cross-sell / up-sell products.
- Bulk product management, quick search, mass update, per-channel / per-locale pricing and inventory.
- Booking products: event tickets, rentals, appointments, table slots with date/time availability.
- Downloadable products: samples + secure download links with expiry and download limits.
- Inventory sources (multi-warehouse), stock threshold alerts on admin dashboard.

#### 3.2 Sales — Orders, Invoices, Shipments, Refunds
- Full order lifecycle: pending → processing → completed / cancelled / closed.
- Invoices (PDF print), shipments with tracking number, credit memos / refunds (partial & full).
- Guest checkout + registered checkout, one-page checkout with address, shipping, payment, summary steps.
- Cash on Delivery, Money Transfer (proof-of-payment flow), saved transactions list.
- Order comments, admin reorder, cancel/refund from admin with stock auto-restore.
- Dashboard KPIs: today's sales, total sales, stock threshold products, top categories.

#### 3.3 Customers & Access Control
- Customer registration, login, password reset, address book, order history, wishlist, product reviews.
- Customer groups with per-group pricing, tax class and discount rules.
- Admin roles & permissions (ACL per menu: sales, catalog, customers, marketing, reporting, settings).
- Admin users with 2FA (Google2FA), locale preference, password policy.
- GDPR: data requests (access/update/delete), cookie consent, data export.

#### 3.4 Payments — Indonesia + Global
- **Indonesia (`Webkul\PaymentId`):** Midtrans (VA BCA/BNI/BRI, GoPay, ShopeePay, QRIS, credit cards, retail), Xendit (20+ methods), DOKU, Tripay (low-fee gateway), iPaymu (incl. sharia flow), OY! Indonesia (+ disbursement), Flip (zero-fee bank transfer), QRIS Manual (upload receipt), Bank Transfer BCA / BRI / BNI / Mandiri (manual verification).
- **Global:** PayPal (Smart Buttons + server SDK), Stripe (cards, Link), Razorpay, PayU, PhonePe, Cash on Delivery, Money Transfer.
- Sandbox / production toggle per method, sort order, item description control, webhook/callback controllers (`MidtransController`, `PaymentRedirectController`).

#### 3.5 Shipping — Indonesia + Global
- **Indonesia:** JNE (REG/YES/OKE), J&T (REG/ECO), SiCepat (REG/BEST), AnterAja (REG/ND), Biteship aggregator (JNE, J&T, SiCepat, AnterAja, GoSend, GrabExpress via API), KiriminAja aggregator (JNE, J&T, SiCepat, AnterAja, POS via API) with fallback rate.
- **Global:** Flat Rate (per unit / per order), Free Shipping (min-order threshold).
- Per-channel shipping configuration, per-product weight/dimension shipping calculation.

#### 3.6 Marketing & Promotions
- Cart Rules (coupon codes, auto-apply, buy-X-get-Y, free shipping, % / fixed discounts, usage limits per customer).
- Catalog Rules (scheduled price reductions per channel/customer group).
- Email marketing: templates, events, campaigns, newsletter subscribers with unsubscribe.
- SEO toolkit: URL rewrites, search terms, search synonyms, sitemap generator (`Webkul\Sitemap`), meta automation.
- Theme CMS pages, banners, sliders, social-share buttons.

#### 3.7 CMS, Localization & Multi-Store
- CMS pages with channel + locale assignment, WYSIWYG, SEO meta.
- **22 locales:** ar, bn, ca, de, en, es, fa, fr, he, hi_IN, id, it, ja, nl, pl, pt_BR, ro, ru, sin, tr, uk, zh_CN (+ `ro`).
- Multi-channel (domain/subdomain per store), multi-currency with live exchange-rate import, per-channel theme/locale/inventory/payment/shipping.
- RTL support (ar, fa, he), translatable product/category/CMS content.

#### 3.8 Admin Experience
- Vue 3 + Blade admin panel, dark-mode-ready Tailwind UI, DataGrid component (search, sort, filter, mass action, export CSV/XLSX).
- Sales / customer / product reports with date-range charts and export.
- Notifications (admin + customer), activity-ready audit models.
- Full Page Cache (FPC), ImageCache (auto-resize), DebugBar, scheduled indexers (`product:price-index`, Elasticsearch).

#### 3.9 Extensions Included
- **RMA** (returns: reasons, rules, statuses, custom fields), **EU Withdrawal**, **Omnibus** (EU price history), **BookingProduct**, **MagicAI** (AI content generation for product/CMS text), **SocialLogin** (Google, Facebook, X, GitHub via Socialite), **DataTransfer** (CSV/XLSX import-export jobs with profiles & history), **Marketing automation**, **Notification**, **Sitemap**, **ImageCache**, **FPC**.

#### 3.10 Tech Stack
- Backend: Laravel 12, Konekt Concord modules, Prettus L5 Repositories, Sanctum, Socialite, Cashier.
- Frontend: Vue 3, Tailwind CSS, Vite (separate builds for `Admin`, `Shop`, `Installer`), Blade components.
- Data: MySQL 8 (primary), PostgreSQL 16 compatible, Redis (cache/queue), Elasticsearch 8 (catalog search).
- Docs: in-app docs at `/docs` (`DocsController` + `resources/views/docs/index.blade.php`).

### 4. Requirements
- PHP >= 8.3 with `calendar, curl, intl, mbstring, openssl, pdo, pdo_mysql, tokenizer`.
- Composer 2, Node.js 20 + npm, MySQL 8 (or PostgreSQL 16), Redis, Elasticsearch 7.17/8.x (optional but recommended).
- Apache/Nginx with `public/` as web root.

### 5. Quick Install
```bash
git clone https://github.com/linducip2208/niagahub.git
cd niagahub
cp .env.example .env
composer install
php artisan key:generate
php artisan storage:link
# Option A — wizard:
php artisan serve
# open http://localhost:8000/install
# Option B — one command:
php artisan bagisto:install --skip-env-check --skip-admin-creation
npm --prefix packages/Webkul/Admin install && npm --prefix packages/Webkul/Admin run build
npm --prefix packages/Webkul/Shop install && npm --prefix packages/Webkul/Shop run build
```

Docker (MySQL 8, Redis, Elasticsearch 7.17, Kibana, Mailpit):
```bash
docker compose up -d
```

### 6. Useful Commands
```bash
php artisan migrate
php artisan db:seed
php artisan bagisto:translations:check
vendor/bin/pint --dirty
vendor/bin/pest --parallel
```

Production update (`update-production.sh`):
```bash
php artisan down --secret="update-2026"
git pull origin main
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan up
```

### 7. License
MIT. Bagisto core © Webkul. NiagaHub Indonesia layer © Lindu Cipta.

---

<a id="-bahasa-indonesia"></a>
## 🇮🇩 Bahasa Indonesia

### 1. Tentang NiagaHub

NiagaHub adalah platform toko online open-source multi-channel berbasis **Laravel 12, PHP 8.3, MySQL 8, Vue.js 3, dan Tailwind CSS**.

Satu paket lengkap: **Toko (Shop) + Panel Admin + Checkout + Pembayaran + Pengiriman + Marketing + Laporan.**

Keunggulan utama: **siap pakai untuk Indonesia** — pembayaran Midtrans / Xendit / DOKU / Tripay / iPaymu / OY! / Flip / QRIS Manual / Transfer Bank (BCA, BRI, BNI, Mandiri) dan ekspedisi JNE / J&T / SiCepat / AnterAja / Biteship / KiriminAja.

### 2. Kontak & Bantuan

- **Pengembang:** Lindu Cipta
- **WhatsApp:** [+6281296052010](https://wa.me/6281296052010)
- **Chat sekarang:** https://wa.me/6281296052010?text=Halo%20Lindu%20Cipta%2C%20saya%20tertarik%20dengan%20NiagaHub
- Tersedia jasa: instalasi, migrasi toko fisik ke online, custom tema, integrasi payment/shipping, dan managed hosting via WhatsApp.

### 3. Daftar Fitur Lengkap

#### 3.1 Katalog & Produk
- 7 tipe produk: **Simple, Configurable (varian), Grouped, Bundle, Downloadable, Virtual, Booking**.
- Sistem atribut EAV: atribut custom, family atribut, swatch warna/gambar, opsi harga/file/gambar.
- Kategori bertingkat (nested set), banner kategori, slug SEO + meta per produk/kategori.
- Review & rating produk, produk terkait / cross-sell / up-sell.
- Harga & stok per channel / per bahasa, manajemen massal, pencarian cepat.
- Produk Booking: tiket event, rental, reservasi, jadwal appointment.
- Produk Downloadable: sample + link download aman (batas unduhan & kedaluwarsa).
- Multi-gudang (inventory sources), peringatan stok menipis di dashboard admin.

#### 3.2 Penjualan — Order, Invoice, Pengiriman, Refund
- Alur order: pending → processing → completed / cancelled / closed.
- Invoice (cetak PDF), pengiriman dengan nomor resi, credit memo / refund parsial & penuh.
- Checkout satu halaman (alamat, pengiriman, pembayaran, ringkasan) untuk tamu & member.
- COD, transfer bank (dengan upload bukti), daftar transaksi tersimpan.
- Komentar order, reorder dari admin, batal/refund otomatis mengembalikan stok.
- KPI dashboard: penjualan hari ini, total penjualan, produk stok kritis, kategori terlaris.

#### 3.3 Pelanggan & Hak Akses
- Registrasi, login, lupa password, buku alamat, riwayat belanja, wishlist, review.
- Grup pelanggan dengan harga & diskon khusus per grup.
- Role & permission admin (ACL per menu: sales, katalog, pelanggan, marketing, laporan, settings).
- Admin dengan 2FA (Google2FA), preferensi bahasa.
- GDPR: permintaan akses/ubah/hapus data, persetujuan cookie, ekspor data.

#### 3.4 Pembayaran — Indonesia + Global
- **Indonesia (`Webkul\PaymentId`):** Midtrans (VA BCA/BNI/BRI, GoPay, ShopeePay, QRIS, kartu kredit, gerai retail), Xendit (20+ metode), DOKU, Tripay (biaya rendah), iPaymu (termasuk alur syariah), OY! Indonesia (+ disbursement), Flip (transfer tanpa biaya admin), QRIS Manual (upload bukti), Transfer BCA / BRI / BNI / Mandiri (verifikasi manual).
- **Global:** PayPal, Stripe, Razorpay, PayU, PhonePe, COD, Money Transfer.
- Mode sandbox/produksi per metode, urutan tampil, webhook/callback (`MidtransController`, `PaymentRedirectController`).

#### 3.5 Pengiriman — Indonesia + Global
- **Indonesia:** JNE (REG/YES/OKE), J&T (REG/ECO), SiCepat (REG/BEST), AnterAja (REG/ND), Biteship (JNE, J&T, SiCepat, AnterAja, GoSend, GrabExpress via API), KiriminAja (JNE, J&T, SiCepat, AnterAja, POS via API) + tarif fallback.
- **Global:** Flat Rate (per item / per order), Gratis Ongkir (batas minimal belanja).
- Konfigurasi per channel, hitung ongkir dari berat & dimensi produk.

#### 3.6 Marketing & Promosi
- Cart Rules (kupon, otomatis, beli-X-gratis-Y, gratis ongkir, diskon % / nominal, batas pakai).
- Catalog Rules (diskon terjadwal per channel/grup pelanggan).
- Email marketing: template, event, kampanye, subscriber newsletter.
- SEO: URL rewrite, search terms, sinonim pencarian, sitemap generator, meta otomatis.
- Halaman CMS, banner, slider, tombol share sosial media.

#### 3.7 CMS, Multi-Bahasa & Multi-Toko
- Halaman CMS per channel + bahasa, editor WYSIWYG, meta SEO.
- **22 bahasa:** ar, bn, ca, de, en, es, fa, fr, he, hi_IN, id, it, ja, nl, pl, pt_BR, ro, ru, sin, tr, uk, zh_CN.
- Multi-channel (domain/subdomain per toko), multi-mata uang dengan kurs otomatis, tema/bahasa/stok/payment/shipping per channel.
- Dukungan RTL (Arab, Persia, Ibrani), konten produk/kategori/CMS bisa diterjemahkan.

#### 3.8 Pengalaman Admin
- Panel admin Vue 3 + Blade, UI Tailwind, komponen DataGrid (cari, sortir, filter, aksi massal, ekspor CSV/XLSX).
- Laporan penjualan / pelanggan / produk dengan grafik rentang tanggal + ekspor.
- Notifikasi (admin + pelanggan), indexer terjadwal, pencarian Elasticsearch.
- Full Page Cache (FPC), ImageCache (resize otomatis), DebugBar.

#### 3.9 Ekstensi Bawaan
- **RMA** (retur: alasan, aturan, status, custom field), **EU Withdrawal**, **Omnibus** (riwayat harga EU), **BookingProduct**, **MagicAI** (AI untuk deskripsi produk/konten), **SocialLogin** (Google, Facebook, X, GitHub), **DataTransfer** (import-ekspor CSV/XLSX dengan profil & riwayat), **Notifikasi**, **Sitemap**, **ImageCache**, **FPC**.

#### 3.10 Teknologi
- Backend: Laravel 12, modul Konekt Concord, Prettus L5 Repository, Sanctum, Socialite, Cashier.
- Frontend: Vue 3, Tailwind CSS, Vite (build terpisah `Admin`, `Shop`, `Installer`), komponen Blade.
- Data: MySQL 8 (utama), kompatibel PostgreSQL 16, Redis (cache/antrean), Elasticsearch 8 (pencarian katalog).
- Dokumentasi dalam aplikasi di `/docs`.

### 4. Kebutuhan Sistem
- PHP >= 8.3 (`calendar, curl, intl, mbstring, openssl, pdo, pdo_mysql, tokenizer`).
- Composer 2, Node.js 20 + npm, MySQL 8 (atau PostgreSQL 16), Redis, Elasticsearch 7.17/8.x (disarankan).
- Apache/Nginx dengan web root `public/`.

### 5. Cara Instal Cepat
```bash
git clone https://github.com/linducip2208/niagahub.git
cd niagahub
cp .env.example .env
composer install
php artisan key:generate
php artisan storage:link
# Opsi A — wizard:
php artisan serve
# buka http://localhost:8000/install
# Opsi B — satu perintah:
php artisan bagisto:install --skip-env-check --skip-admin-creation
npm --prefix packages/Webkul/Admin install && npm --prefix packages/Webkul/Admin run build
npm --prefix packages/Webkul/Shop install && npm --prefix packages/Webkul/Shop run build
```

Docker (MySQL 8, Redis, Elasticsearch 7.17, Kibana, Mailpit):
```bash
docker compose up -d
```

### 6. Perintah Penting
```bash
php artisan migrate
php artisan db:seed
php artisan bagisto:translations:check
vendor/bin/pint --dirty
vendor/bin/pest --parallel
```

Update produksi (`update-production.sh`):
```bash
php artisan down --secret="update-2026"
git pull origin main
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan up
```

### 7. Lisensi
MIT. Bagisto core © Webkul. Lapisan Indonesia NiagaHub © Lindu Cipta.

---

<a id="-العربية-arabic"></a>
## 🇸🇦 العربية (Arabic)

<div dir="rtl" lang="ar">

### 1. ما هي NiagaHub؟

**NiagaHub** هي منصة تجارة إلكترونية مفتوحة المصدر ومتعددة القنوات، مبنية على **Laravel 12 و PHP 8.3 و MySQL 8 و Vue.js 3 و Tailwind CSS**.

حزمة متكاملة: **المتجر + لوحة الإدارة + الدفع + الشحن + التسويق + التقارير — في مشروع واحد.**

أهم ميزة: **جاهزة للسوق الإندونيسي** — بوابات Midtrans / Xendit / DOKU / Tripay / iPaymu / OY! / Flip / QRIS اليدوي / التحويل البنكي (BCA و BRI و BNI و Mandiri) وشركات الشحن JNE / J&T / SiCepat / AnterAja / Biteship / KiriminAja.

### 2. التواصل والدعم

- **المطور:** Lindu Cipta
- **واتساب:** [+6281296052010](https://wa.me/6281296052010)
- **ابدأ المحادثة الآن:** https://wa.me/6281296052010?text=Halo%20Lindu%20Cipta%2C%20saya%20tertarik%20dengan%20NiagaHub
- التثبيت، والترحيل، وتخصيص القوالب، وربط الدفع والشحن، والاستضافة المدارة — متوفرة عبر واتساب.

### 3. قائمة الميزات الكاملة

#### 3.1 الكتالوج والمنتجات
- 7 أنواع منتجات: **بسيط، قابل للتخصيص، مجمّع، حزمة، قابل للتنزيل، افتراضي، حجز.**
- نظام السمات EAV: سمات مخصصة، عائلات السمات، ألوان وصور، خيارات الأسعار والملفات.
- شجرة فئات متداخلة، بانرات، روابط SEO ووصف ميتا لكل منتج وفئة.
- تقييمات ومراجعات، منتجات ذات صلة / بيع متقاطع / بيع إضافي.
- الأسعار والمخزون حسب القناة واللغة، إدارة جماعية، بحث سريع.
- منتجات الحجز: تذاكر الفعاليات، الإيجار، المواعيد.
- المنتجات القابلة للتنزيل: عينات + روابط آمنة بحدود وصلاحية.
- مستودعات متعددة وتنبيهات انخفاض المخزون في لوحة الإدارة.

#### 3.2 المبيعات — الطلبات والفواتير والشحن والاسترداد
- دورة الطلب الكاملة: معلق ← قيد المعالجة ← مكتمل / ملغي / مغلق.
- فواتير (طباعة PDF)، شحنات برقم تتبع، استرداد جزئي وكامل.
- دفع一页 واحد للزوار والأعضاء (العنوان، الشحن، الدفع، الملخص).
- الدفع عند الاستلام، التحويل البنكي (مع رفع الإثبات)، قائمة المعاملات.
- تعليقات الطلبات، إعادة الطلب من الإدارة، استعادة المخزون تلقائياً عند الإلغاء.
- مؤشرات اللوحة: مبيعات اليوم، إجمالي المبيعات، المنتجات منخفضة المخزون، أفضل الفئات.

#### 3.3 العملاء والصلاحيات
- تسجيل الدخول، كلمة المرور، دفتر العناوين، سجل الطلبات، المفضلة، المراجعات.
- مجموعات العملاء بأسعار وخصومات خاصة.
- أدوار وصلاحيات الإدارة (ACL لكل قائمة).
- تحقق بخطوتين (Google2FA)، تفضيل اللغة.
- GDPR: طلبات الوصول والتعديل والحذف، موافقة الكوكيز، تصدير البيانات.

#### 3.4 الدفع — إندونيسيا + عالمي
- **إندونيسيا:** Midtrans (تحويل بنكي BCA/BNI/BRI و GoPay و ShopeePay و QRIS والبطاقات)، Xendit (أكثر من 20 طريقة)، DOKU و Tripay و iPaymu و OY! و Flip و QRIS اليدوي والتحويل إلى BCA / BRI / BNI / Mandiri.
- **عالمي:** PayPal و Stripe و Razorpay و PayU و PhonePe والدفع عند الاستلام والتحويل البنكي.
- وضع تجريبي/إنتاجي لكل طريقة، ترتيب العرض، Webhook.

#### 3.5 الشحن — إندونيسيا + عالمي
- **إندونيسيا:** JNE و J&T و SiCepat و AnterAja و Biteship (JNE و J&T و SiCepat و AnterAja و GoSend و GrabExpress عبر API) و KiriminAja مع سعر احتياطي.
- **عالمي:** سعر ثابت (لكل قطعة / لكل طلب)، شحن مجاني (بحد أدنى).
- إعدادات لكل قناة وحساب من الوزن والأبعاد.

#### 3.6 التسويق والعروض
- قواعد السلة (كوبونات، تلقائي، اشترِ X واحصل على Y، شحن مجاني، خصم % / ثابت).
- قواعد الكتالوج (تخفيضات مجدولة).
- التسويق بالبريد: قوالب وأحداث وحملات ومشتركو النشرة.
- SEO: إعادة كتابة الروابط، مصطلحات البحث، المرادفات، مولد خريطة الموقع.
- صفحات CMS وبانرات وسلايدر وأزرار المشاركة.

#### 3.7 المحتوى وتعدد اللغات والمتاجر
- صفحات CMS لكل قناة ولغة، محرر WYSIWYG، ميتا SEO.
- **22 لغة:** العربية والإنجليزية والإندونيسية وغيرها، مع دعم RTL.
- متاجر متعددة (نطاق لكل متجر)، عملات متعددة بأسعار صرف تلقائية.
- محتوى المنتجات والفئات قابل للترجمة.

#### 3.8 لوحة الإدارة
- Vue 3 + Blade وواجهة Tailwind ومكون DataGrid (بحث وفرز وتصفية وإجراءات جماعية وتصدير).
- تقارير المبيعات والعملاء والمنتجات برسوم بيانية وتصدير.
- إشعارات، فهرسة مجدولة، بحث Elasticsearch.
- تخزين مؤقت كامل (FPC)، تخزين الصور، شريط التصحيح.

#### 3.9 الإضافات المضمنة
- **RMA** (المرتجعات)، وانسحاب الاتحاد الأوروبي، و Omnibus، والحجز، و MagicAI (ذكاء اصطناعي للمحتوى)، وتسجيل الدخول الاجتماعي (Google و Facebook و X و GitHub)، واستيراد وتصدير البيانات، والإشعارات، وخريطة الموقع.

#### 3.10 التقنيات
- الخلفية: Laravel 12 ووحدات Concord ومستودعات L5 و Sanctum و Socialite.
- الواجهة: Vue 3 و Tailwind و Vite.
- البيانات: MySQL 8 ومتوافق مع PostgreSQL 16 و Redis و Elasticsearch 8.
- توثيق داخل التطبيق في `/docs`.

### 4. المتطلبات
- PHP >= 8.3 مع `calendar و curl و intl و mbstring و openssl و pdo و pdo_mysql و tokenizer`.
- Composer 2 و Node.js 20 و MySQL 8 (أو PostgreSQL 16) و Redis و Elasticsearch.
- Apache/Nginx مع جذر `public/`.

### 5. التثبيت السريع
```bash
git clone https://github.com/linducip2208/niagahub.git
cd niagahub
cp .env.example .env
composer install
php artisan key:generate
php artisan storage:link
php artisan bagisto:install --skip-env-check --skip-admin-creation
npm --prefix packages/Webkul/Admin install && npm --prefix packages/Webkul/Admin run build
npm --prefix packages/Webkul/Shop install && npm --prefix packages/Webkul/Shop run build
```

### 6. الرخصة
MIT. نواة Bagisto © Webkul. طبقة إندونيسيا NiagaHub © Lindu Cipta.

</div>

---

## 📞 Contact / Kontak / تواصل

| | |
|---|---|
| Developer / Pengembang / المطور | **Lindu Cipta** |
| WhatsApp | **+6281296052010** |
| Chat link | https://wa.me/6281296052010 |

[![Chat on WhatsApp](https://img.shields.io/badge/Chat-WhatsApp-25D366?logo=whatsapp&logoColor=white)](https://wa.me/6281296052010)
