<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@busanaamanah.test'],
            ['name' => 'Admin Demo', 'password' => 'AmanahDemo!2026'],
        );

        $items = [
            ['Gamis Aisyah', 'Wanita', 185000, 12, 'Gamis berpotongan A-line yang anggun untuk aktivitas sehari-hari dan acara keluarga. Bagian depan memiliki bukaan praktis, saku samping, serta siluet longgar yang nyaman dan tidak membatasi gerak.', 'Nida premium, ringan, lembut, dan tidak menerawang', ['S', 'M', 'L', 'XL'], ['Hitam', 'Mocca'], 'gamis-aisyah.jpg', true],
            ['Gamis Abaya Premium', 'Wanita', 250000, 9, 'Abaya panjang berpotongan lurus dengan jatuh kain yang elegan. Lengan longgar dan bukaan depan rapi memberi kenyamanan untuk pengajian, silaturahmi, maupun acara istimewa.', 'Wollycrepe premium, lembut, flowy, dan mudah dirawat', ['M', 'L', 'XL', 'XXL'], ['Sand', 'Olive'], 'gamis-abaya.webp', true],
            ['Gamis Motif Floral', 'Wanita', 195000, 8, 'Gamis bermotif floral lembut dengan potongan longgar dan rok yang mengalir. Paduan motif dan warna netral menghadirkan tampilan feminin yang santun untuk acara keluarga atau pemakaian harian.', 'Polyester blend berfuring, ringan dengan motif warna tahan lama', ['S', 'M', 'L', 'XL'], ['Cream Floral', 'Dusty Rose'], 'gamis-motif-floral.jpg', false],
            ['Tunik Muslimah', 'Wanita', 135000, 14, 'Tunik panjang dengan kerah sederhana dan detail kancing depan. Potongan nyaman di pinggul mudah dipadukan dengan kulot, rok, atau celana bahan untuk bekerja dan kegiatan santai.', 'Katun rayon, sejuk, ringan, dan menyerap keringat', ['S', 'M', 'L', 'XL'], ['Dusty Blue', 'Milo'], 'tunik-muslimah.jpg', true],
            ['Setelan Kulot Muslimah', 'Wanita', 210000, 7, 'Setelan dua potong terdiri dari tunik longgar dan celana kulot berpinggang elastis. Desain serasi ini memberi keleluasaan bergerak dan tampilan rapi tanpa perlu mencari paduan tambahan.', 'Twill ringan, tidak mudah kusut dan nyaman dipakai seharian', ['M', 'L', 'XL'], ['Taupe', 'Terracotta'], 'setelan-kulot.jpg', false],
            ['Khimar Premium', 'Wanita', 85000, 18, 'Khimar instan dengan drape lembut yang menutup dada dan bagian belakang dengan nyaman. Jahitan tepi rapi dan model praktis membantu pemakaian tanpa banyak peniti.', 'Jersey premium, lentur, adem, dan tidak menerawang', ['All Size'], ['Hitam', 'Mauve'], 'khimar-premium.jpg', false],
            ['Pashmina Ceruty', 'Wanita', 55000, 26, 'Pashmina ringan dengan tekstur khas ceruty dan ukuran leluasa untuk beragam gaya lilit. Mudah dibentuk serta cocok dipadukan dengan gamis maupun busana kerja.', 'Ceruty babydoll, ringan, lembut, dan jatuh', ['175 x 75 cm'], ['Latte', 'Moss'], 'pashmina-ceruty.jpg', false],
            ['Mukena Premium', 'Wanita', 175000, 10, 'Mukena dua potong dengan potongan lapang dan detail tepi yang manis. Bahan ringan membantu sirkulasi udara dan nyaman digunakan di rumah maupun saat bepergian.', 'Parasut silk premium, ringan, cepat kering, dan ringkas', ['All Size'], ['Abu Misty', 'Lavender'], 'mukena-travel.jpg', false],
            ['Koko Al-Fatih', 'Pria', 125000, 15, 'Baju koko lengan panjang dengan kerah tegak, kancing depan, dan detail bordir geometris yang halus. Potongannya rapi untuk salat, bekerja, serta acara keluarga.', 'Katun, sejuk, lembut, dan menyerap keringat', ['M', 'L', 'XL', 'XXL'], ['Sage', 'Cream'], 'koko-al-fatih.jpg', true],
            ['Koko Premium', 'Pria', 165000, 11, 'Koko premium dengan kerah mandarin, bukaan kancing yang kokoh, dan potongan regular fit. Detail jahitan rapi memberi tampilan bersih dan nyaman untuk acara formal maupun ibadah.', 'Katun premium bertekstur, adem dan tidak kaku', ['M', 'L', 'XL', 'XXL'], ['Mocca', 'Navy'], 'koko-premium.jpg', true],
            ['Kurta Modern', 'Pria', 175000, 9, 'Kurta modern dengan panjang tunik, kerah mandarin, plaket kancing, dan belahan samping agar mudah bergerak. Siluet sederhana cocok untuk salat Jumat, perjalanan, dan jamuan keluarga.', 'Tencel blend, halus, ringan, dan jatuh rapi', ['M', 'L', 'XL', 'XXL'], ['Charcoal', 'Olive'], 'kurta-modern.jpg', false],
            ['Koko Casual', 'Pria', 110000, 16, 'Koko casual lengan pendek dengan kerah tegak dan detail saku dada. Mudah dipadukan dengan celana panjang atau sarung untuk gaya santun yang praktis setiap hari.', 'Katun poplin, ringan, sejuk, dan mudah disetrika', ['M', 'L', 'XL', 'XXL'], ['Sky Blue', 'Putih'], 'koko-casual.jpg', false],
            ['Setelan Muslim Pria', 'Pria', 225000, 6, 'Setelan terdiri dari atasan koko panjang dan celana senada dengan potongan nyaman. Model serasi dengan detail minimalis siap dikenakan untuk ibadah, acara resmi, atau momen Lebaran.', 'Katun twill lembut, cukup tebal, dan tetap breathable', ['M', 'L', 'XL', 'XXL'], ['Abu', 'Navy'], 'setelan-muslim-pria.jpg', false],
            ['Koko Anak', 'Anak', 85000, 13, 'Baju koko anak dengan kerah tegak, kancing depan, dan potongan yang memberi ruang gerak saat bermain. Detailnya dibuat sederhana agar mudah dipakai untuk mengaji dan acara keluarga.', 'Katun blend, lembut, ringan, dan nyaman untuk anak', ['4', '6', '8', '10', '12'], ['Sand', 'Putih'], 'koko-anak.jpg', true],
            ['Gamis Anak', 'Anak', 110000, 10, 'Gamis anak lengan panjang dengan rok lebar yang nyaman untuk bergerak. Potongan santun dilengkapi detail lembut dan tersedia ukuran bertahap untuk menemani kegiatan maupun momen istimewa.', 'Katun rayon lembut, ringan, dan nyaman di kulit anak', ['4', '6', '8', '10', '12'], ['Grey', 'Dusty Pink'], 'gamis-anak.jpg', false],
            ['Couple Keluarga Lebaran', 'Keluarga', 550000, 5, 'Paket busana Lebaran serasi untuk ayah, ibu, dan anak dengan warna serta motif yang saling melengkapi. Set keluarga ini dirancang agar tiap anggota tetap nyaman dengan potongan sesuai kebutuhan masing-masing.', 'Katun premium bermotif, lembut, breathable, dan nyaman', ['Dewasa M-XXL', 'Anak 4-12'], ['Sage Motif'], 'couple-keluarga-lebaran.jpg', true],
            ['Family Set Premium', 'Keluarga', 750000, 4, 'Paket keluarga premium berisi busana senada untuk ayah, ibu, dan anak. Detail motif etnik yang halus dan pilihan potongan yang berbeda untuk tiap anggota membuat tampilan keluarga rapi saat perayaan.', 'Calista blend premium, halus, ringan, dan tidak mudah kusut', ['Dewasa M-XXL', 'Anak 4-12'], ['Beige Etnik'], 'family-set-premium.jpg', true],
            ['Couple Koko Ayah dan Anak', 'Keluarga', 225000, 7, 'Sepasang baju koko senada untuk ayah dan anak dengan kerah tegak dan aksen kontras yang rapi. Paket ini memudahkan keluarga tampil kompak untuk salat berjamaah, silaturahmi, dan Lebaran.', 'Katun halus, sejuk, menyerap keringat, dan nyaman dipakai', ['Ayah M-XXL', 'Anak 4-12'], ['Sky Blue'], 'couple-koko-ayah-anak.jpg', false],
            ['Couple Gamis Ibu dan Anak', 'Keluarga', 275000, 6, 'Paket gamis serasi untuk ibu dan anak perempuan dengan warna senada, detail feminin, dan potongan santun. Bahannya ringan untuk kegiatan panjang dan nyaman dipakai di acara keluarga.', 'Katun rayon lembut, flowy, dan sejuk', ['Ibu M-XXL', 'Anak 4-12'], ['Tosca'], 'couple-gamis-ibu-anak.jpg', false],
            ['Paket Sarimbit Keluarga', 'Keluarga', 650000, 5, 'Paket sarimbit untuk keluarga dengan atasan ayah dan anak serta gamis ibu dan anak perempuan dalam palet warna yang selaras. Pilihan praktis untuk foto keluarga, hari raya, dan pertemuan istimewa.', 'Katun premium bermotif, adem, lembut, dan mudah dirawat', ['Dewasa M-XXL', 'Anak 4-12'], ['Lilac'], 'paket-sarimbit-keluarga.jpg', false],
        ];

        $desiredSlugs = [];

        foreach ($items as [$name, $categoryName, $price, $stock, $description, $material, $sizes, $colors, $image, $featured]) {
            $slug = Str::slug($name);
            $desiredSlugs[] = $slug;
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'description' => 'Koleksi busana muslim kategori ' . strtolower($categoryName) . '.'],
            );

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => $description,
                    'material' => $material,
                    'price' => $price,
                    'stock' => $stock,
                    'sizes' => $sizes,
                    'colors' => $colors,
                    'image' => 'seed-products/' . $image,
                    'is_featured' => $featured,
                    'is_active' => true,
                ],
            );
        }

        // Keep the prior demo records available to the admin while replacing their public sample collection.
        Product::whereIn('slug', [
            'gamis-syari-premium', 'gamis-abaya-zahra', 'gamis-polos-naira', 'tunik-muslimah-safiya',
            'setelan-kulot-muslimah', 'khimar-premium-maryam', 'hijab-khimar-aulia', 'pashmina-ceruty-babydoll',
            'hijab-segi-empat-voal', 'hijab-khimar', 'mukena-travel-khadijah', 'dress-muslimah-amina',
        ])->whereNotIn('slug', $desiredSlugs)->update(['is_active' => false]);
    }
}
