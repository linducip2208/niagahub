<?php

namespace App\Http\Controllers;

class DocsController extends Controller
{
    public function index()
    {
        $introduction = $this->introduction();
        $gettingStarted = $this->gettingStarted();
        $features = $this->features();
        $demoAccounts = $this->demoAccounts();
        $menuStructure = $this->menuStructure();
        $tutorial = $this->tutorial();
        $docker = $this->dockerProduction();
        $community = $this->community();

        return view('docs.index', compact(
            'introduction',
            'gettingStarted',
            'features',
            'demoAccounts',
            'menuStructure',
            'tutorial',
            'docker',
            'community'
        ));
    }

    protected function introduction(): array
    {
        return [
            'headline' => 'Pandusolusi — Open Source Laravel eCommerce Framework',
            'description' => 'Pandusolusi adalah framework eCommerce open source yang dibangun di atas Laravel dan Vue.js. Dapat membantu memangkas waktu, biaya, dan tenaga untuk membangun toko online atau migrasi dari toko fisik ke online.',
            'highlights' => [
                ['icon' => '⚡', 'title' => 'Laravel 12 + Vue.js', 'desc' => 'Dibangun di atas teknologi terkini. Performa tinggi dengan arsitektur modular.'],
                ['icon' => '🔌', 'title' => '100+ Extension', 'desc' => 'Ekosistem extension siap pakai dari Pandusolusi Marketplace.'],
                ['icon' => '🌍', 'title' => '21 Bahasa', 'desc' => 'Multi-locale support termasuk Bahasa Indonesia, Arab, Jepang, dan lainnya.'],
                ['icon' => '🛒', 'title' => 'Multi-Channel', 'desc' => 'Satu installasi untuk banyak toko dengan channel berbeda.'],
            ],
        ];
    }

    protected function gettingStarted(): array
    {
        return [
            [
                'method' => 'GUI Installer',
                'description' => 'Install Pandusolusi dengan atau tanpa Composer. Buka browser, ikuti wizard instalasi.',
                'link' => 'https://devdocs.bagisto.com/2.4/introduction/installation.html',
            ],
            [
                'method' => 'Docker',
                'description' => 'Gunakan image Docker. Satu container berisi PHP, MySQL, Nginx — langsung jalan.',
                'command' => 'docker run -d --name pandusolusi -p 80:80 webkul/bagisto:latest',
            ],
            [
                'method' => 'Pandusolusi Cloud Hosting',
                'description' => 'Deploy dan scale toko Pandusolusi dengan managed hosting khusus. Auto-scaling, built-in security, one-click updates.',
                'link' => 'https://bagisto.com/en/cloud-hosting/',
            ],
            [
                'method' => 'AWS AMI',
                'description' => 'Deploy Pandusolusi via Amazon Machine Image (AMI) di AWS Marketplace. Tanpa setup manual.',
                'link' => 'https://aws.amazon.com/marketplace/pp/prodview-r3xv62axcqkpa',
            ],
        ];
    }

    protected function features(): array
    {
        return [
            [
                'name' => 'Starter Pack',
                'description' => 'Percepat peluncuran toko online dengan setup dan integrasi yang streamlined.',
                'link' => 'https://store.webkul.com/bagisto-starter-pack.html',
            ],
            [
                'name' => 'B2B eCommerce',
                'description' => 'Fitur B2B lengkap: company-based purchasing, multi-user, quote negotiation, procurement management.',
                'link' => 'https://bagisto.com/en/b2b-commerce-platform/',
            ],
            [
                'name' => 'Multi Vendor Marketplace',
                'description' => 'Ubah toko jadi marketplace. Admin kelola seller, komisi, approval produk. Vendor punya dashboard sendiri.',
                'link' => 'https://bagisto.com/en/laravel-multi-vendor-marketplace/',
            ],
            [
                'name' => 'Multi Tenant (SaaS)',
                'description' => 'Bangun platform SaaS marketplace — banyak vendor bisa buat dan kelola toko sendiri dalam satu sistem.',
                'link' => 'https://bagisto.com/en/laravel-multi-tenant-saas/',
            ],
            [
                'name' => 'Point of Sale (POS)',
                'description' => 'Sistem POS untuk operasional retail: manajemen inventory dan checkout cepat.',
                'link' => 'https://bagisto.com/en/laravel-pos/',
            ],
            [
                'name' => 'Headless Commerce',
                'description' => 'Headless commerce dengan Next.js. Performa blazing-fast dan kustomisasi mudah.',
                'link' => 'https://github.com/bagisto/nextjs-commerce',
            ],
            [
                'name' => 'Mobile eCommerce',
                'description' => 'Aplikasi mobile open source dengan Flutter & Laravel. Revolusi toko online Anda.',
                'link' => 'https://github.com/bagisto/opensource-ecommerce-mobile-app',
            ],
            [
                'name' => 'AI Powered eCommerce',
                'description' => 'Integrasi LLM: GPT-5, Gemini, Mistral, LLaMA, Grok, DeepSeek. Chatbot, auto product description, rekomendasi.',
                'link' => 'https://bagisto.com/en/extensions/laravel-chatbot-using-openai-chatgpt-llm/',
            ],
            [
                'name' => 'Decentralised eCommerce',
                'description' => 'Aplikasi terdesentralisasi di Ethereum & Solana. Smart contract, NFT marketplace, e-signing.',
                'link' => 'https://bagisto.com/en/services/blockchain-commerce/',
            ],
        ];
    }

    protected function demoAccounts(): array
    {
        return [
            ['role' => 'Admin', 'email' => 'admin@example.com', 'password' => 'admin123', 'access' => 'Semua fitur: produk, pesanan, customer, konfigurasi, CMS, blog'],
        ];
    }

    protected function menuStructure(): array
    {
        return [
            ['group' => 'Dashboard', 'items' => ['Dashboard']],
            ['group' => 'Sales', 'items' => ['Orders', 'Invoices', 'Shipments', 'Refunds', 'Transactions']],
            ['group' => 'Catalog', 'items' => ['Products', 'Categories', 'Attributes', 'Families', 'Reviews']],
            ['group' => 'Customers', 'items' => ['Customers', 'Groups', 'Reviews']],
            ['group' => 'CMS', 'items' => ['Pages', 'Blocks', 'Redirects', 'Menus', 'Footer', 'Webhooks']],
            ['group' => 'Blog', 'items' => ['Posts', 'Categories']],
            ['group' => 'Marketing', 'items' => ['Cart Rules', 'Catalog Rules', 'SEO/Sitemap', 'Search Terms']],
            ['group' => 'Settings', 'items' => ['Channels', 'Currencies', 'Exchange Rates', 'Locales', 'Users', 'Roles', 'Themes', 'Taxes']],
            ['group' => 'Configuration', 'items' => ['General', 'Sales (Payment, Shipping, Tax)', 'Customer Settings']],
        ];
    }

    protected function tutorial(): array
    {
        return [
            ['phase' => 'Setup Awal', 'steps' => [
                ['num' => 1, 'title' => 'Aktivasi License', 'desc' => 'Buka /__pair, masukkan activation key dari marketplace whitelabel.co.id. License v3 pairing wajib untuk production. Skip jika DEV_BYPASS=true.'],
                ['num' => 2, 'title' => 'Konfigurasi Channel', 'desc' => 'Settings > Channels > Edit default. Isi nama toko, hostname, logo, favicon, mata uang, locale default.'],
                ['num' => 3, 'title' => 'Setup Mata Uang & Locale', 'desc' => 'Settings > Currencies: pastikan IDR aktif. Settings > Locales: aktifkan Bahasa Indonesia.'],
                ['num' => 4, 'title' => 'Konfigurasi Email', 'desc' => 'Configuration > General > Email Settings. Isi SMTP host, port, username, password untuk kirim email transaksi.'],
                ['num' => 5, 'title' => 'Setup Inventory Source', 'desc' => 'Settings > Inventory Sources > Create. Isi nama gudang, alamat, kota. Ini jadi origin untuk shipping.'],
            ]],
            ['phase' => 'Data Master', 'steps' => [
                ['num' => 6, 'title' => 'Buat Kategori Produk', 'desc' => 'Catalog > Categories. Root category sudah ada. Tambah sub-kategori: Elektronik, Fashion, Kecantikan, dll. Upload logo per kategori.'],
                ['num' => 7, 'title' => 'Setup Atribut Produk', 'desc' => 'Catalog > Attributes. Buat atribut tambahan: Warna, Ukuran, Brand. Assign ke attribute family default.'],
                ['num' => 8, 'title' => 'Input Produk', 'desc' => 'Catalog > Products > Create. Pilih type Simple. Isi nama, SKU, harga, berat. Upload gambar produk. Assign ke kategori.'],
                ['num' => 9, 'title' => 'Input Varian Produk', 'desc' => 'Untuk produk dengan varian (warna/ukuran), pilih type Configurable. Buat child product per varian.'],
                ['num' => 10, 'title' => 'Setup Stok Produk', 'desc' => 'Isi qty di tab Inventories setiap produk. Hubungkan ke Inventory Source yang sudah dibuat.'],
            ]],
            ['phase' => 'Pembayaran', 'steps' => [
                ['num' => 11, 'title' => 'Setup Payment Gateway', 'desc' => 'Configuration > Sales > Payment Methods. Aktifkan: Midtrans (untuk Indonesia), Cash On Delivery, Bank Transfer. Isi API key Midtrans.'],
                ['num' => 12, 'title' => 'Test Pembayaran', 'desc' => 'Buat pesanan dummy. Pastikan flow checkout → redirect ke Midtrans Snap → pembayaran berhasil.'],
            ]],
            ['phase' => 'Pengiriman', 'steps' => [
                ['num' => 13, 'title' => 'Setup Shipping Carrier', 'desc' => 'Configuration > Sales > Carriers. Aktifkan: Free Shipping, Flat Rate, JNE, J&T, SiCepat, AnterAja. Atau Biteship/KiriminAja untuk real-time rate via API.'],
                ['num' => 14, 'title' => 'Setup Origin Shipping', 'desc' => 'Configuration > Sales > Shipping Setting > Origin. Isi alamat gudang. Ini dipakai hitung ongkir.'],
            ]],
            ['phase' => 'Design & Branding', 'steps' => [
                ['num' => 15, 'title' => 'Upload Logo & Favicon', 'desc' => 'Settings > Channels > Edit. Upload logo toko dan favicon. Muncul di header & browser tab.'],
                ['num' => 16, 'title' => 'Setup Theme', 'desc' => 'Settings > Themes. Pilih theme active. Upload slider gambar untuk homepage. Atur footer links.'],
                ['num' => 17, 'title' => 'Buat CMS Homepage', 'desc' => 'CMS > Pages > Create. Centang "Set as Homepage". Tambah section: Hero Carousel, USP Strip, Category Grid, Product Grid, Testimonials, WhatsApp Button. Atur urutan drag-drop.'],
                ['num' => 18, 'title' => 'Setup Menu Navigasi', 'desc' => 'CMS > Menus > Create. Tambah item: Beranda, Elektronik, Fashion, Blog. Drag-drop urutan.'],
                ['num' => 19, 'title' => 'Setup Footer', 'desc' => 'CMS > Footer. Tambah kolom: Tentang Kami, Bantuan, Kontak. Isi links dan konten.'],
            ]],
            ['phase' => 'Konten & SEO', 'steps' => [
                ['num' => 20, 'title' => 'Buat CMS Pages', 'desc' => 'CMS > Pages. Buat halaman statis: About Us, Terms & Conditions, Privacy Policy, Return Policy.'],
                ['num' => 21, 'title' => 'Buat Blog', 'desc' => 'Blog > Posts > Create. Tulis artikel. Assign ke kategori. Set publish date. Aktifkan SEO title & description.'],
                ['num' => 22, 'title' => 'Setup Redirects', 'desc' => 'CMS > Redirects. Buat 301 redirect dari URL lama ke baru. Middleware auto-redirect.'],
                ['num' => 23, 'title' => 'Setup Sitemap', 'desc' => 'Marketing > SEO > Sitemap. Generate XML sitemap. Submit ke Google Search Console.'],
                ['num' => 24, 'title' => 'Setup Search Terms', 'desc' => 'Marketing > SEO > Search Terms. Tambah sinonim dan redirect pencarian.'],
            ]],
            ['phase' => 'Promo & Marketing', 'steps' => [
                ['num' => 25, 'title' => 'Buat Cart Rule (Promo)', 'desc' => 'Marketing > Cart Rules > Create. Atur kondisi: minimal belanja, produk tertentu, customer group. Action: diskon %, potongan nominal, gratis ongkir.'],
                ['num' => 26, 'title' => 'Buat Catalog Rule', 'desc' => 'Marketing > Catalog Rules > Create. Diskon harga produk di katalog tanpa kupon. Auto-apply.'],
                ['num' => 27, 'title' => 'Buat CMS Block Reusable', 'desc' => 'CMS > Blocks > Create. Buat block HTML (promo banner). Pakai shortcode [block:code] di CMS page.'],
            ]],
            ['phase' => 'Monitoring', 'steps' => [
                ['num' => 28, 'title' => 'Dashboard Monitoring', 'desc' => 'Dashboard admin: lihat stats penjualan, order baru, customer baru, top product. Auto-refresh.'],
                ['num' => 29, 'title' => 'Laporan Penjualan', 'desc' => 'Sales > Orders. Filter by date, status. Export CSV/Excel.'],
                ['num' => 30, 'title' => 'Webhook Notification', 'desc' => 'CMS > Webhooks > Create. POST ke URL eksternal saat page dipublish/update/delete.'],
            ]],
        ];
    }

    protected function dockerProduction(): array
    {
        return [
            'overview' => 'Pandusolusi Production Docker Image adalah single-container, ready-to-boot untuk production. Satu `docker run` memberi Anda Pandusolusi yang sudah terinstall, dimigrasi, dan ter-seed.',
            'variants' => [
                ['server' => 'Nginx (default)', 'php' => 'PHP 8.3 FPM', 'tag' => '`-nginx` / `:latest`'],
                ['server' => 'Apache', 'php' => 'PHP 8.3 mod_php', 'tag' => '`-apache`'],
                ['server' => 'OpenLiteSpeed', 'php' => 'lsphp 8.3 (LSAPI)', 'tag' => '`-litespeed`'],
            ],
            'inside' => [
                'Base OS: Ubuntu 24.04',
                'Web Server: Nginx / Apache / OpenLiteSpeed (port 80)',
                'PHP 8.3 dengan bcmath, calendar, curl, exif, gd, gmp, intl, mbstring, mysql, pdo, soap, sockets, xml, zip, imagick',
                'Database: MySQL 8.0 internal (pre-installed dengan migration + seed)',
                'Process Manager: Supervisor (mysql + php runner + web server)',
            ],
            'quickstart' => [
                'pull' => 'docker pull webkul/bagisto:latest',
                'run' => 'docker run -d --name pandusolusi -p 80:80 webkul/bagisto:latest',
                'runAlt' => 'docker run -d --name pandusolusi -p 8080:80 webkul/bagisto:latest',
            ],
            'persistence' => [
                'command' => 'docker run -d --name pandusolusi -p 80:80 -v pandusolusi-mysql:/var/lib/mysql -v pandusolusi-storage:/var/www/bagisto/storage webkul/bagisto:latest',
                'volumes' => [
                    ['volume' => 'pandusolusi-mysql', 'path' => '/var/lib/mysql', 'desc' => 'File database MySQL. Tanpa ini, data hilang saat `docker rm`.'],
                    ['volume' => 'pandusolusi-storage', 'path' => '/var/www/bagisto/storage', 'desc' => 'Upload file, product images, logs, sessions, cached views.'],
                ],
            ],
            'externalDb' => [
                'command' => 'docker run -d --name pandusolusi -p 80:80 -v pandusolusi-storage:/var/www/bagisto/storage -e DB_HOST=your-rds-host.amazonaws.com -e DB_PORT=3306 -e DB_DATABASE=pandusolusi -e DB_USERNAME=pandusolusi_user -e DB_PASSWORD=your_secure_password -e APP_URL=https://your-domain.com webkul/bagisto:latest',
                'note' => 'Saat DB_HOST diisi selain 127.0.0.1/localhost, internal MySQL tidak dijalankan. Entrypoint menunggu hingga 60 detik koneksi ke external MySQL.',
            ],
            'envVars' => [
                ['var' => 'DB_HOST', 'default' => '127.0.0.1', 'desc' => 'Database host. Selain 127.0.0.1 = external DB mode.'],
                ['var' => 'DB_PORT', 'default' => '3306', 'desc' => 'Database port.'],
                ['var' => 'DB_DATABASE', 'default' => 'pandusolusi', 'desc' => 'Nama database.'],
                ['var' => 'DB_USERNAME', 'default' => 'pandusolusi', 'desc' => 'Database user.'],
                ['var' => 'DB_PASSWORD', 'default' => 'pandusolusi', 'desc' => 'Database password.'],
                ['var' => 'APP_URL', 'default' => 'http://localhost', 'desc' => 'URL publik toko.'],
                ['var' => 'APP_CURRENCY', 'default' => 'USD', 'desc' => 'Mata uang default.'],
                ['var' => 'APP_TIMEZONE', 'default' => 'UTC', 'desc' => 'Timezone.'],
                ['var' => 'APP_ADMIN_URL', 'default' => 'admin', 'desc' => 'Path URL admin panel.'],
            ],
            'build' => [
                'command' => 'cd docker/production && docker build -f nginx/Dockerfile -t pandusolusi:custom --build-arg BAGISTO_VERSION=v2.4.7 .',
                'buildArgs' => [
                    ['arg' => 'BAGISTO_VERSION', 'default' => 'v2.4.7', 'desc' => 'Git tag dari repository Pandusolusi.'],
                    ['arg' => 'PHP_VERSION', 'default' => '8.3', 'desc' => 'Versi PHP yang diinstall.'],
                ],
            ],
            'security' => [
                'Ganti default admin password (`admin@example.com` / `admin123`) setelah login pertama.',
                'Set `APP_URL` ke domain asli dengan HTTPS.',
                'Gunakan external MySQL dengan kredensial kuat untuk production.',
                'Pasang reverse proxy (Nginx, Traefik, Caddy) untuk SSL termination.',
                'Jangan expose port 3306 ke publik.',
            ],
        ];
    }

    protected function community(): array
    {
        return [
            'forum' => ['label' => 'Forum', 'url' => 'https://forums.bagisto.com/', 'desc' => 'Diskusi, troubleshooting, dan berbagi pengetahuan dengan komunitas.'],
            'facebook' => ['label' => 'Facebook Group', 'url' => 'https://www.facebook.com/groups/bagisto/', 'desc' => 'Komunitas Facebook untuk dukungan dan update.'],
            'youtube' => ['label' => 'YouTube', 'url' => 'https://www.youtube.com/@bagisto', 'desc' => 'Tutorial video, demo fitur, dan getting started guide.'],
            'twitter' => ['label' => 'Twitter/X', 'url' => 'https://twitter.com/bagistoshop', 'desc' => 'Update terbaru, release notes, dan pengumuman.'],
            'github' => ['label' => 'GitHub', 'url' => 'https://github.com/bagisto/bagisto', 'desc' => 'Source code, issues, dan kontribusi open source.'],
            'docs' => ['label' => 'Dokumentasi Resmi', 'url' => 'https://devdocs.bagisto.com/', 'desc' => 'Dokumentasi developer lengkap untuk semua versi Pandusolusi.'],
            'support' => ['label' => 'Support Portal', 'url' => 'https://webkul.uvdesk.com/', 'desc' => 'Ticket support resmi untuk bantuan teknis.'],
            'email' => ['label' => 'Email Support', 'url' => 'mailto:support@bagisto.com', 'desc' => 'Kirim email langsung ke tim support Pandusolusi.'],
        ];
    }
}
