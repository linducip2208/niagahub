<?php

namespace App\Http\Controllers;

class DocsController extends Controller
{
    public function index()
    {
        $demoAccounts = $this->demoAccounts();
        $menuStructure = $this->menuStructure();
        $tutorial = $this->tutorial();

        return view('docs.index', compact('demoAccounts', 'menuStructure', 'tutorial'));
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
}
