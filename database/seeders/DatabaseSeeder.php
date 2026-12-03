<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@sembakoku.com'],
            [
                'name'     => 'Admin SembakoKu',
                'password' => Hash::make('password'),
                'phone'    => '081298452211',
                'address'  => 'Ruko Sembako Modern Blok A No. 15, Jakarta Selatan',
                'role'     => 'admin',
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'customer@sembakoku.com'],
            [
                'name'     => 'Dewi Anggraini',
                'password' => Hash::make('password'),
                'phone'    => '081234567890',
                'address'  => 'Jl. Melati No. 21, Kebayoran Baru, Jakarta Selatan',
                'role'     => 'customer',
            ]
        );

        // 2. Categories
        $categoriesData = [
            ['name' => 'Beras', 'slug' => 'beras', 'icon' => '🌾', 'description' => 'Beras pulen dan berkualitas dari petani lokal'],
            ['name' => 'Minyak', 'slug' => 'minyak', 'icon' => '🍳', 'description' => 'Minyak goreng jernih dan higienis'],
            ['name' => 'Gula', 'slug' => 'gula', 'icon' => '🍬', 'description' => 'Gula pasir manis alami'],
            ['name' => 'Telur', 'slug' => 'telur', 'icon' => '🥚', 'description' => 'Telur ayam segar setiap hari'],
            ['name' => 'Mie Instan', 'slug' => 'mie-instan', 'icon' => '🍜', 'description' => 'Aneka mie instan favorit keluarga'],
            ['name' => 'Minuman', 'slug' => 'minuman', 'icon' => '☕', 'description' => 'Kopi, teh, sirup, dan susu'],
            ['name' => 'Bumbu Dapur', 'slug' => 'bumbu-dapur', 'icon' => '🧂', 'description' => 'Garam, kecap, saus, dan tepung bumbu'],
            ['name' => 'Kebutuhan Rumah Tangga', 'slug' => 'kebutuhan-rumah-tangga', 'icon' => '🧼', 'description' => 'Deterjen, sabun, sampo, pasta gigi, dan tisu'],
        ];

        $categories = [];
        foreach ($categoriesData as $cData) {
            $categories[$cData['slug']] = Category::firstOrCreate(
                ['slug' => $cData['slug']],
                $cData
            );
        }

        // 3. Products
        $productsData = [
            [
                'name'        => 'Beras Premium 5 Kg',
                'category'    => 'beras',
                'price'       => 75000,
                'stock'       => 48,
                'unit'        => 'sak',
                'description' => 'Beras kualitas super pulen alami, tanpa pemutih dan tanpa pengawet.',
                'image'       => 'images/products/beras_premium_5_kg.png',
                'is_active'   => true,
            ],
            [
                'name'        => 'Minyak Goreng 1 Liter',
                'category'    => 'minyak',
                'price'       => 20000,
                'stock'       => 65,
                'unit'        => 'pouch',
                'description' => 'Minyak goreng kelapa sawit murni dengan fortifikasi vitamin A.',
                'image'       => 'images/products/minyak_goreng_1_liter.png',
                'is_active'   => true,
            ],
            [
                'name'        => 'Gula Pasir 1 Kg',
                'category'    => 'gula',
                'price'       => 18000,
                'stock'       => 40,
                'unit'        => 'kg',
                'description' => 'Gula tebu murni berkualitas tinggi dengan butiran kristal putih bersih.',
                'image'       => 'images/products/gula_pasir_1_kg.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Telur Ayam 1 Kg',
                'category'    => 'telur',
                'price'       => 30000,
                'stock'       => 6,
                'unit'        => 'kg',
                'description' => 'Telur ayam negeri segar langsung dari peternakan terpercaya.',
                'image'       => 'images/products/telur_ayam_1_kg.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Deterjen Bubuk',
                'category'    => 'kebutuhan-rumah-tangga',
                'price'       => 22000,
                'stock'       => 0,
                'unit'        => 'pack',
                'description' => 'Deterjen pembersih noda membandel dengan keharuman segar tahan lama.',
                'image'       => 'images/products/deterjen_bubuk.png',
                'is_active'   => false,
            ],
            [
                'name'        => 'Mie Instan Goreng',
                'category'    => 'mie-instan',
                'price'       => 3500,
                'stock'       => 120,
                'unit'        => 'bungkus',
                'description' => 'Mie instan goreng lezat dan gurih dengan bumbu spesial.',
                'image'       => 'images/products/mie_instan_goreng.png',
                'is_active'   => true,
            ],
            [
                'name'        => 'Teh Celup',
                'category'    => 'minuman',
                'price'       => 6500,
                'stock'       => 50,
                'unit'        => 'box',
                'description' => 'Teh hitam celup pilihan dengan aroma wangi dan rasa mantap.',
                'image'       => 'images/products/teh_celup.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Saus Sambal',
                'category'    => 'bumbu-dapur',
                'price'       => 16000,
                'stock'       => 30,
                'unit'        => 'botol',
                'description' => 'Saus sambal pedas nikmat dari cabai segar berkualitas.',
                'image'       => 'images/products/saus_sambal.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Kecap Manis',
                'category'    => 'bumbu-dapur',
                'price'       => 21000,
                'stock'       => 45,
                'unit'        => 'botol',
                'description' => 'Kecap manis kental dari kedelai hitam pilihan.',
                'image'       => 'images/products/kecap_manis.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Margarin',
                'category'    => 'bumbu-dapur',
                'price'       => 8000,
                'stock'       => 60,
                'unit'        => 'sachet',
                'description' => 'Margarin serbaguna untuk memasak, memanggang, dan olesan roti.',
                'image'       => 'images/products/margarin.png',
                'is_active'   => true,
            ],
            [
                'name'        => 'Susu Kental Manis',
                'category'    => 'minuman',
                'price'       => 12000,
                'stock'       => 40,
                'unit'        => 'kaleng',
                'description' => 'Susu kental manis gurih cocok untuk campuran kopi, teh, dan roti.',
                'image'       => 'images/products/susu_kental_manis.png',
                'is_active'   => true,
            ],
            [
                'name'        => 'Garam Halus',
                'category'    => 'bumbu-dapur',
                'price'       => 4000,
                'stock'       => 80,
                'unit'        => 'bungkus',
                'description' => 'Garam beryodium murni untuk menambah cita rasa setiap masakan.',
                'image'       => 'images/products/garam_halus.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Tepung Bumbu',
                'category'    => 'bumbu-dapur',
                'price'       => 6000,
                'stock'       => 55,
                'unit'        => 'pack',
                'description' => 'Tepung bumbu krispi serbaguna untuk gorengan renyah sempurna.',
                'image'       => 'images/products/tepung_bumbu.png',
                'is_active'   => true,
            ],
            [
                'name'        => 'Kopi Hitam',
                'category'    => 'minuman',
                'price'       => 15000,
                'stock'       => 35,
                'unit'        => 'pack',
                'description' => 'Kopi hitam murni beraroma mantap khas nusantara.',
                'image'       => 'images/products/kopi_hitam.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Sirup Jeruk',
                'category'    => 'minuman',
                'price'       => 20000,
                'stock'       => 25,
                'unit'        => 'botol',
                'description' => 'Sirup rasa jeruk segar pelepas dahaga keluarga.',
                'image'       => 'images/products/sirup_jeruk.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Susu Bubuk',
                'category'    => 'minuman',
                'price'       => 45000,
                'stock'       => 20,
                'unit'        => 'box',
                'description' => 'Susu bubuk bernutrisi tinggi kaya kalsium dan vitamin.',
                'image'       => 'images/products/susu_bubuk.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Pembersih Lantai',
                'category'    => 'kebutuhan-rumah-tangga',
                'price'       => 15000,
                'stock'       => 40,
                'unit'        => 'botol',
                'description' => 'Cairan pembersih lantai harum dan membunuh kuman secara efektif.',
                'image'       => 'images/products/pembersih_lantai.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Pelembut Pakaian',
                'category'    => 'kebutuhan-rumah-tangga',
                'price'       => 22000,
                'stock'       => 35,
                'unit'        => 'pouch',
                'description' => 'Konsentrat pelembut dan pewangi pakaian wangi sepanjang hari.',
                'image'       => 'images/products/pelembut_pakaian.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Sampo',
                'category'    => 'kebutuhan-rumah-tangga',
                'price'       => 25000,
                'stock'       => 28,
                'unit'        => 'botol',
                'description' => 'Sampo perawatan rambut sehat berkilau dan bebas ketombe.',
                'image'       => 'images/products/sampo.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Pasta Gigi',
                'category'    => 'kebutuhan-rumah-tangga',
                'price'       => 14000,
                'stock'       => 50,
                'unit'        => 'tube',
                'description' => 'Pasta gigi perlindungan gigi berlubang dengan fluoride aktif.',
                'image'       => 'images/products/pasta_gigi.png',
                'is_active'   => true,
            ],
            [
                'name'        => 'Sikat Gigi',
                'category'    => 'kebutuhan-rumah-tangga',
                'price'       => 18000,
                'stock'       => 40,
                'unit'        => 'pack',
                'description' => 'Sikat gigi bulu halus fleksibel membersihkan hingga ke sela gigi.',
                'image'       => 'images/products/sikat_gigi.jpg',
                'is_active'   => true,
            ],
            [
                'name'        => 'Tisu Wajah',
                'category'    => 'kebutuhan-rumah-tangga',
                'price'       => 16000,
                'stock'       => 65,
                'unit'        => 'pack',
                'description' => 'Tisu lembut 2 ply higienis dan nyaman di kulit sensitif.',
                'image'       => 'images/products/tisu_wajah.jpg',
                'is_active'   => true,
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $p) {
            $cat = $categories[$p['category']] ?? null;
            $slug = Str::slug($p['name']);

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $cat ? $cat->id : null,
                    'name'        => $p['name'],
                    'slug'        => $slug,
                    'price'       => $p['price'],
                    'stock'       => $p['stock'],
                    'unit'        => $p['unit'],
                    'description' => $p['description'],
                    'image'       => $p['image'],
                    'is_active'   => $p['is_active'],
                ]
            );
            $createdProducts[$p['name']] = $product;
        }

        // 4. Sample Orders
        $order1 = Order::firstOrCreate(
            ['order_code' => '#SBK-20260824-001'],
            [
                'user_id'              => $customer->id,
                'customer_name'        => 'Dewi Anggraini',
                'customer_phone'       => '081298452211',
                'shipping_address'     => 'Jl. Melati No. 21, Kebayoran Baru, Jakarta Selatan',
                'shipping_city'        => 'Jakarta Selatan',
                'shipping_postal_code' => '12160',
                'notes'                => 'Tolong titip di pos satpam jika tidak ada orang',
                'subtotal'             => 133000,
                'shipping_fee'         => 10000,
                'grand_total'          => 143000,
                'payment_method'       => 'Transfer Bank',
                'payment_bank'         => 'BCA',
                'payment_status'       => 'paid',
                'order_status'         => 'Dikirim',
                'tracking_number'      => 'SBKX20260824001ID',
                'courier_service'      => 'SembakoExpress Instant',
                'courier_name'         => 'Budi Santoso',
                'courier_phone'        => '081298452211',
                'courier_vehicle'      => 'Honda Vario 125 (B 4821 SKA)',
                'estimated_delivery'   => 'Hari ini, sebelum 17:00 WIB',
            ]
        );

        if ($order1->items()->count() === 0) {
            $order1->items()->createMany([
                [
                    'product_id'   => $createdProducts['Beras Premium 5 Kg']->id ?? null,
                    'product_name' => 'Beras Premium 5 Kg',
                    'price'        => 75000,
                    'qty'          => 1,
                    'subtotal'     => 75000,
                ],
                [
                    'product_id'   => $createdProducts['Minyak Goreng 1 Liter']->id ?? null,
                    'product_name' => 'Minyak Goreng 1 Liter',
                    'price'        => 20000,
                    'qty'          => 2,
                    'subtotal'     => 40000,
                ],
                [
                    'product_id'   => $createdProducts['Gula Pasir 1 Kg']->id ?? null,
                    'product_name' => 'Gula Pasir 1 Kg',
                    'price'        => 18000,
                    'qty'          => 1,
                    'subtotal'     => 18000,
                ],
            ]);
        }

        $order2 = Order::firstOrCreate(
            ['order_code' => '#SBK-20260823-088'],
            [
                'user_id'              => $customer->id,
                'customer_name'        => 'Agus Setiawan',
                'customer_phone'       => '081387654321',
                'shipping_address'     => 'Jl. Gandaria Tengah II No. 14, Jakarta Selatan',
                'shipping_city'        => 'Jakarta Selatan',
                'shipping_postal_code' => '12130',
                'notes'                => '',
                'subtotal'             => 78000,
                'shipping_fee'         => 10000,
                'grand_total'          => 88000,
                'payment_method'       => 'QRIS All Payment',
                'payment_bank'         => null,
                'payment_status'       => 'paid',
                'order_status'         => 'Selesai',
                'tracking_number'      => 'SBKX20260823088ID',
                'courier_service'      => 'SembakoExpress Reguler',
                'courier_name'         => 'Agus Setiawan',
                'courier_phone'        => '081387654321',
                'courier_vehicle'      => 'Yamaha NMAX (B 3291 PQR)',
                'estimated_delivery'   => 'Telah sampai',
            ]
        );

        if ($order2->items()->count() === 0) {
            $order2->items()->createMany([
                [
                    'product_id'   => $createdProducts['Telur Ayam 1 Kg']->id ?? null,
                    'product_name' => 'Telur Ayam 1 Kg',
                    'price'        => 30000,
                    'qty'          => 2,
                    'subtotal'     => 60000,
                ],
                [
                    'product_id'   => $createdProducts['Margarin']->id ?? null,
                    'product_name' => 'Margarin',
                    'price'        => 8000,
                    'qty'          => 1,
                    'subtotal'     => 8000,
                ],
                [
                    'product_id'   => $createdProducts['Garam Halus']->id ?? null,
                    'product_name' => 'Garam Halus',
                    'price'        => 4000,
                    'qty'          => 2,
                    'subtotal'     => 8000,
                ],
            ]);
        }
    }
}
