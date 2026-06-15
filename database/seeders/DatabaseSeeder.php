<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Setting;
use App\Models\Gallery;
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
        // 1. Seed Admin User
        User::updateOrCreate(
            ['email' => 'admin@rusorasamakmur.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Seed Settings
        $settings = [
            'whatsapp_number' => '085172341753',
            'phone' => '(021) 8765-4321',
            'email' => 'info@rusorasamakmur.com',
            'address' => 'Jl. Raya Frozen Food No. 123, Kawasan Industri Logistik, Jakarta',
            'ops_days' => 'Senin - Sabtu',
            'ops_hours' => '08.00 - 17.00 WIB',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 3. Seed Categories
        $categoriesData = [
            [
                'name' => 'Nugget',
                'icon' => '🍖',
                'desc' => 'Olahan daging ayam giling bertepung roti renyah berkualitas tinggi.',
                'active' => true,
            ],
            [
                'name' => 'Sosis',
                'icon' => '🌭',
                'desc' => 'Sosis premium bratwurst, cocktail, dan frankfurt dengan rempah barat.',
                'active' => true,
            ],
            [
                'name' => 'Seafood',
                'icon' => '🐟',
                'desc' => 'Olahan ikan, cumi beku, bakso ikan, dan pangan laut beku steril.',
                'active' => true,
            ],
            [
                'name' => 'Dimsum',
                'icon' => '🥟',
                'desc' => 'Pangsit dimsum hangat berkualitas tinggi isi daging ayam dan udang kupas.',
                'active' => true,
            ],
            [
                'name' => 'Kentang',
                'icon' => '🍟',
                'desc' => 'Kentang goreng impor bermacam potongan seperti crinkle cut dan wedges.',
                'active' => true,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'image_url' => $cat['icon'],
                    'description' => $cat['desc'],
                ]
            );
        }

        // 4. Seed Products
        $productsData = [
            // Nugget
            [
                'category_id' => $categories['Nugget']->id,
                'name' => 'Chicken Nugget Premium',
                'price' => 45000.00,
                'size_unit' => '500g',
                'desc' => 'Nugget ayam dengan daging dada pilihan dibalut tepung roti renyah berkualitas tinggi.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb92?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Nugget']->id,
                'name' => 'Bubble Crumb Nugget',
                'price' => 48000.00,
                'size_unit' => '500g',
                'desc' => 'Nugget ayam renyah bertekstur gelembung krispi unik yang gurih di setiap gigitan.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1569058242253-92a9c755a0ec?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Nugget']->id,
                'name' => 'Nugget Stick',
                'price' => 42000.00,
                'size_unit' => '500g',
                'desc' => 'Nugget ayam berbentuk stick panjang praktis disukai anak-anak, sangat cocok untuk camilan cepat.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb92?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Nugget']->id,
                'name' => 'Crispy Chicken Nugget',
                'price' => 47000.00,
                'size_unit' => '500g',
                'desc' => 'Nugget ekstra renyah dengan bumbu bawang putih spesial gurih alami menggugah selera.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb92?auto=format&fit=crop&w=500&q=80',
            ],

            // Sosis
            [
                'category_id' => $categories['Sosis']->id,
                'name' => 'Beef Bratwurst',
                'price' => 65000.00,
                'size_unit' => '500g',
                'desc' => 'Sosis daging sapi ala Jerman yang padat kenyal dengan aroma khas rempah pilihan bumbu barat.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Sosis']->id,
                'name' => 'Cheese Bratwurst',
                'price' => 70000.00,
                'size_unit' => '500g',
                'desc' => 'Sosis bratwurst premium sapi dengan potongan keju cheddar gurih berlimpah meleleh di dalam.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Sosis']->id,
                'name' => 'Chicken Frank',
                'price' => 40000.00,
                'size_unit' => '500g',
                'desc' => 'Sosis daging ayam lembut bumbu ringan dengan rasa gurih yang lezat dan alami.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Sosis']->id,
                'name' => 'Smoked Beef Sausage',
                'price' => 55000.00,
                'size_unit' => '500g',
                'desc' => 'Sosis daging sapi dengan rasa asap pekat menggugah selera makan, sangat pas ditumis.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=500&q=80',
            ],

            // Seafood
            [
                'category_id' => $categories['Seafood']->id,
                'name' => 'Fish Roll',
                'price' => 35000.00,
                'size_unit' => '500g',
                'desc' => 'Olahan daging ikan putih bentuk gulungan dengan manis gurih alami aroma laut segar.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1534482421-64566f976cfa?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Seafood']->id,
                'name' => 'Shrimp Roll',
                'price' => 42000.00,
                'size_unit' => '500g',
                'desc' => 'Gulungan udang cincang berbalut tepung renyah dengan rasa manis udang segar alami.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1534482421-64566f976cfa?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Seafood']->id,
                'name' => 'Crab Claw',
                'price' => 45000.00,
                'size_unit' => '500g',
                'desc' => 'Olahan kepiting premium dibalut adonan krispi dengan capit kepiting asli di ujungnya.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1534482421-64566f976cfa?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Seafood']->id,
                'name' => 'Bakso Ikan Premium',
                'price' => 38000.00,
                'size_unit' => '500g',
                'desc' => 'Bakso kenyal dari daging ikan tenggiri asli segar, sangat pas untuk sup / steamboat.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1534482421-64566f976cfa?auto=format&fit=crop&w=500&q=80',
            ],

            // Dimsum
            [
                'category_id' => $categories['Dimsum']->id,
                'name' => 'Dimsum Ayam',
                'price' => 35000.00,
                'size_unit' => '10 pcs',
                'desc' => 'Siomay dimsum kukus dengan isian daging ayam cincang gurih melimpah dan kulit tipis lembut.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Dimsum']->id,
                'name' => 'Dimsum Udang',
                'price' => 42000.00,
                'size_unit' => '10 pcs',
                'desc' => 'Siomay dimsum dengan isian udang kupas utuh juicy manis segar bumbu khas oriental.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Dimsum']->id,
                'name' => 'Hakau',
                'price' => 45000.00,
                'size_unit' => '10 pcs',
                'desc' => 'Pangsit kukus transparan khas Kanton dengan isian udang utuh renyah manis lezat.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=500&q=80',
            ],

            // Kentang
            [
                'category_id' => $categories['Kentang']->id,
                'name' => 'Shoestring French Fries',
                'price' => 32000.00,
                'size_unit' => '1kg',
                'desc' => 'Kentang goreng potongan tipis memanjang ala restoran cepat saji, sangat garing saat digoreng.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Kentang']->id,
                'name' => 'Crinkle Cut French Fries',
                'price' => 34000.00,
                'size_unit' => '1kg',
                'desc' => 'Kentang goreng potongan bergelombang tebal empuk di dalam renyah di luar.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'category_id' => $categories['Kentang']->id,
                'name' => 'Potato Wedges',
                'price' => 38000.00,
                'size_unit' => '1kg',
                'desc' => 'Potongan kentang tebal berkulit dengan lapisan bumbu gurih herba ala western.',
                'is_active' => true,
                'img' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=500&q=80',
            ],
        ];

        foreach ($productsData as $prod) {
            Product::updateOrCreate(
                ['slug' => Str::slug($prod['name'])],
                [
                    'category_id' => $prod['category_id'],
                    'name' => $prod['name'],
                    'price' => $prod['price'],
                    'size_unit' => $prod['size_unit'],
                    'description' => $prod['desc'],
                    'is_active' => $prod['is_active'],
                    'image_url' => $prod['img'],
                ]
            );
        }

        // 5. Seed Testimonials
        $testimonialsData = [
            [
                'partner_name' => 'Ibu Hajah Aminah',
                'role' => 'Owner Katering Berkah, Jakarta',
                'rating' => 5,
                'content' => 'Sangat puas bermitra dengan Rusorasa Makmur. Pengiriman sosis dan nugget selalu tepat waktu, rantai dingin terjaga sehingga bahan makanan tetap segar saat diolah.',
                'is_visible' => true,
            ],
            [
                'partner_name' => 'Chef Handoko',
                'role' => 'Restoran Selera Nusantara',
                'rating' => 5,
                'content' => 'Kualitas bakso ikan dan dimsum dari Rusorasa Makmur benar-benar premium. Tamu restoran kami menyukai rasa gurih alaminya yang konsisten.',
                'is_visible' => true,
            ],
            [
                'partner_name' => 'Bapak Budi Santoso',
                'role' => 'Reseller Frozen Food, Tangerang',
                'rating' => 5,
                'content' => 'Rusorasa Makmur memberikan harga grosir yang sangat bersaing. CS-nya ramah dan armada pengiriman selalu andal mengantarkan pesanan saya.',
                'is_visible' => true,
            ],
        ];

        foreach ($testimonialsData as $test) {
            Testimonial::updateOrCreate(
                ['partner_name' => $test['partner_name']],
                [
                    'role' => $test['role'],
                    'rating' => $test['rating'],
                    'content' => $test['content'],
                    'is_visible' => $test['is_visible'],
                ]
            );
        }

        // 6. Seed Galleries
        $galleryData = [
            [
                'title' => 'Gudang Penyimpanan',
                'description' => 'Fasilitas gudang penyimpanan modern Rusorasa Makmur.',
                'image_url' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Proses Pengemasan',
                'description' => 'Proses pengemasan produk steril dan higienis bebas bakteri.',
                'image_url' => 'https://images.unsplash.com/photo-1590779033100-9f60a05a013d?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Armada Distribusi',
                'description' => 'Truk pengantar berpendingin khusus menjaga kualitas barang sepanjang jalan.',
                'image_url' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Cold Storage',
                'description' => 'Penyimpanan beku suhu minus terkendali menjaga nutrisi produk beku segar.',
                'image_url' => 'https://images.unsplash.com/photo-1518378188025-22bd89516ee2?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        foreach ($galleryData as $gal) {
            Gallery::updateOrCreate(
                ['title' => $gal['title']],
                [
                    'description' => $gal['description'],
                    'image_url' => $gal['image_url'],
                    'is_visible' => true,
                ]
            );
        }
    }
}
