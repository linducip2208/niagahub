<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCategories();
        $this->seedProducts();
        echo "Demo: 6 categories + 12 products\n";
    }

    protected function seedCategories(): void
    {
        $cats = [
            2 => ['name' => 'Elektronik', 'slug' => 'elektronik', 'desc' => 'Gadget, laptop, aksesoris'],
            3 => ['name' => 'Fashion Pria', 'slug' => 'fashion-pria', 'desc' => 'Baju, celana, sepatu pria'],
            4 => ['name' => 'Fashion Wanita', 'slug' => 'fashion-wanita', 'desc' => 'Dress, hijab, aksesoris'],
            5 => ['name' => 'Kecantikan', 'slug' => 'kecantikan', 'desc' => 'Skincare, makeup, perawatan'],
            6 => ['name' => 'Olahraga', 'slug' => 'olahraga', 'desc' => 'Peralatan olahraga & outdoor'],
            7 => ['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga', 'desc' => 'Peralatan dapur, dekorasi'],
        ];
        foreach ($cats as $id => $cat) {
            DB::table('categories')->updateOrInsert(['id' => $id], ['parent_id' => 1, 'position' => $id, 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('category_translations')->updateOrInsert(['category_id' => $id, 'locale' => 'id'], ['name' => $cat['name'], 'slug' => $cat['slug'], 'description' => $cat['desc']]);
        }
    }

    protected function seedProducts(): void
    {
        $products = [
            ['sku'=>'PHONE001','name'=>'Samsung Galaxy S25 Ultra','price'=>18999000,'cat'=>2,'new'=>1,'feat'=>1,'desc'=>'Flagship terbaru Samsung dengan kamera 200MP, S Pen built-in, dan Galaxy AI.'],
            ['sku'=>'LAPTOP001','name'=>'MacBook Air M4 15"','price'=>21999000,'cat'=>2,'new'=>1,'feat'=>1,'desc'=>'Laptop tipis dengan chip M4, baterai 18 jam, layar Liquid Retina 15 inci.'],
            ['sku'=>'EARBUDS','name'=>'AirPods Pro Gen 3','price'=>3799000,'cat'=>2,'new'=>1,'feat'=>0,'desc'=>'Noise cancellation adaptif, spatial audio, chip H3, tahan air IPX4.'],
            ['sku'=>'SHIRT001','name'=>'Kemeja Oxford Premium','price'=>249000,'cat'=>3,'new'=>0,'feat'=>1,'desc'=>'Kemeja katun premium, slim fit, tersedia 5 warna. Cocok formal dan casual.'],
            ['sku'=>'SNEAKERS','name'=>'Nike Air Max 270','price'=>2599000,'cat'=>3,'new'=>1,'feat'=>0,'desc'=>'Sneakers dengan Air Max cushioning, upper mesh breathable.'],
            ['sku'=>'DRESS001','name'=>'Dress Batik Modern','price'=>349000,'cat'=>4,'new'=>1,'feat'=>1,'desc'=>'Dress batik kontemporer, rayon premium. Size S-XL.'],
            ['sku'=>'HIJAB001','name'=>'Hijab Voal Premium Set','price'=>129000,'cat'=>4,'new'=>0,'feat'=>1,'desc'=>'Hijab voal lembut 3 pcs, tidak mudah kusut, 20+ warna. 180x75cm.'],
            ['sku'=>'SERUM001','name'=>'Vitamin C Serum 20%','price'=>159000,'cat'=>5,'new'=>1,'feat'=>0,'desc'=>'Serum vitamin C + Hyaluronic Acid. Mencerahkan, anti-aging.'],
            ['sku'=>'MATRAS','name'=>'Yoga Mat Anti Slip 6mm','price'=>199000,'cat'=>6,'new'=>0,'feat'=>1,'desc'=>'Matras yoga TPE, anti slip 2 sisi, termasuk strap.'],
            ['sku'=>'PANCI','name'=>'Panci Set Premium 5pcs','price'=>599000,'cat'=>7,'new'=>1,'feat'=>0,'desc'=>'Panci stainless steel food grade: 16/18/20/24cm + wajan 26cm.'],
            ['sku'=>'WATCH','name'=>'Apple Watch Series X','price'=>6999000,'cat'=>2,'new'=>0,'feat'=>1,'desc'=>'Smartwatch dengan blood glucose monitor, ECG, SpO2, GPS.'],
            ['sku'=>'TAS','name'=>'Tas Ransel Laptop 15.6"','price'=>399000,'cat'=>3,'new'=>1,'feat'=>0,'desc'=>'Tas ransel anti air, kompartemen empuk, port USB charging built-in.'],
        ];

        foreach ($products as $i => $p) {
            $pid = $i + 3;
            DB::table('products')->updateOrInsert(['id' => $pid], [
                'sku' => $p['sku'], 'type' => 'simple', 'attribute_family_id' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('product_flat')->updateOrInsert(
                ['product_id' => $pid, 'locale' => 'id'],
                ['sku' => $p['sku'], 'name' => $p['name'], 'url_key' => \Str::slug($p['name']),
                 'price' => $p['price'], 'description' => $p['desc'], 'short_description' => $p['desc'],
                 'status' => 1, 'new' => $p['new'], 'featured' => $p['feat'],
                 'meta_title' => $p['name'], 'meta_description' => $p['desc'],
                 'weight' => 0.5, 'locale' => 'id', 'created_at' => now(), 'updated_at' => now()]
            );
            DB::table('product_categories')->updateOrInsert(['product_id' => $pid, 'category_id' => $p['cat']]);
        }
    }
}
