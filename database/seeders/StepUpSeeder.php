<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Merk;
use App\Models\ProdukSepatu;

class StepUpSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Admin
        $admin = Admin::updateOrCreate(
            ['id_admin' => 1],
            ['nama_admin' => 'Administrator StepUp']
        );

        // 2. Data Merek
        $brands = [
            'Nike',
            'Adidas',
            'New Balance',
            'Puma',
        ];

        $merkIds = [];

        foreach ($brands as $brand) {
            $merk = Merk::firstOrCreate([
                'nama_merk' => $brand,
            ]);

            $merkIds[$brand] = $merk->id_merk;
        }

        // 3. Data Produk
        $products = [
            [
                'nama_sepatu' => 'Nike Air Max',
                'slug' => 'nike-air-max',
                'brand' => 'Nike',
                'ukuran' => '38-44 EU',
                'warna' => 'Black, White',
                'harga' => 1899000,
                'stok' => 15,
                'deskripsi' => 'Nike Air Max dengan desain modern dan nyaman untuk aktivitas sehari-hari.',
            ],
            [
                'nama_sepatu' => 'Adidas Ultraboost',
                'slug' => 'adidas-ultraboost',
                'brand' => 'Adidas',
                'ukuran' => '39-44 EU',
                'warna' => 'Black, White',
                'harga' => 2199000,
                'stok' => 12,
                'deskripsi' => 'Adidas Ultraboost untuk kenyamanan saat beraktivitas.',
            ],
            [
                'nama_sepatu' => 'New Balance 530',
                'slug' => 'new-balance-530',
                'brand' => 'New Balance',
                'ukuran' => '38-43 EU',
                'warna' => 'White, Grey',
                'harga' => 1599000,
                'stok' => 10,
                'deskripsi' => 'New Balance 530 dengan desain retro untuk gaya kasual.',
            ],
            [
                'nama_sepatu' => 'Puma Suede Classic',
                'slug' => 'puma-suede-classic',
                'brand' => 'Puma',
                'ukuran' => '38-43 EU',
                'warna' => 'Black, Blue',
                'harga' => 1299000,
                'stok' => 8,
                'deskripsi' => 'Puma Suede Classic dengan tampilan sederhana dan klasik.',
            ],
            [
                'nama_sepatu' => 'Nike Dunk Low',
                'slug' => 'nike-dunk-low',
                'brand' => 'Nike',
                'ukuran' => '39-43 EU',
                'warna' => 'White, Red',
                'harga' => 1749000,
                'stok' => 9,
                'deskripsi' => 'Nike Dunk Low dengan siluet klasik.',
            ],
            [
                'nama_sepatu' => 'Adidas Samba OG',
                'slug' => 'adidas-samba-og',
                'brand' => 'Adidas',
                'ukuran' => '38-42 EU',
                'warna' => 'Black, White',
                'harga' => 1699000,
                'stok' => 11,
                'deskripsi' => 'Adidas Samba OG dengan gaya klasik dan kasual.',
            ],
            [
                'nama_sepatu' => 'New Balance 9060',
                'slug' => 'new-balance-9060',
                'brand' => 'New Balance',
                'ukuran' => '39-44 EU',
                'warna' => 'Grey, White',
                'harga' => 2399000,
                'stok' => 7,
                'deskripsi' => 'New Balance 9060 dengan tampilan modern.',
            ],
            [
                'nama_sepatu' => 'Puma Palermo',
                'slug' => 'puma-palermo',
                'brand' => 'Puma',
                'ukuran' => '38-42 EU',
                'warna' => 'Blue, White',
                'harga' => 1499000,
                'stok' => 13,
                'deskripsi' => 'Puma Palermo untuk penggunaan sehari-hari.',
            ],
        ];

        foreach ($products as $item) {
            $brand = $item['brand'];
            unset($item['brand']);

            ProdukSepatu::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    ...$item,
                    'id_merk' => $merkIds[$brand],
                    'id_admin' => $admin->id_admin,
                ]
            );
        }
    }
}
