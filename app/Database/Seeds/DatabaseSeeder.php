<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users (Akun Admin Default)
        $this->db->table('users')->insert([
            'name'       => 'Admin Teras Nyai',
            'email'      => 'admin@terasnyai.com',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'role'       => 'admin',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Seed Categories
        $categories = [
            [
                'id'          => 1,
                'name'        => 'Es Teler Signature',
                'slug'        => 'es-teler-signature',
                'description' => 'Varian es teler manis segar dengan topping melimpah dan kuah rahasia Nya\'i.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 2,
                'name'        => 'Olahan Ayam Pedas',
                'slug'        => 'olahan-ayam-pedas',
                'description' => 'Ayam goreng rempah gurih dengan sambal korek pedas nagih.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 3,
                'name'        => 'Minuman Segar',
                'slug'        => 'minuman-segar',
                'description' => 'Aneka racikan minuman dingin pelepas dahaga.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 4,
                'name'        => 'Camilan Pedas',
                'slug'        => 'camilan-pedas',
                'description' => 'Teman santai dengan bumbu gurih dan pedas berlevel.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];
        $this->db->table('categories')->insertBatch($categories);

        // 3. Seed Products
        $products = [
            [
                'id'           => 1,
                'category_id'  => 1,
                'name'         => 'Es Teler Sultan Nya\'i',
                'slug'         => 'es-teler-sultan-nyai',
                'description'  => 'Kombinasi buah segar, alpukat pulen, nangka wangi, keju parut, dan kuah racikan khas Nya\'i.',
                'price'        => 18000,
                'thumbnail'    => 'es-teler-sultan.jpg',
                'is_featured'  => 1,
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 2,
                'category_id'  => 2,
                'name'         => 'Ayam Goreng Bawang Putih',
                'slug'         => 'ayam-goreng-bawang-putih',
                'description'  => 'Ayam marinasi rempah bawang putih yang gurih-wangi, renyah di luar dan juicy di dalam.',
                'price'        => 22000,
                'thumbnail'    => 'ayam-bawang-putih.jpg',
                'is_featured'  => 1,
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 3,
                'category_id'  => 2,
                'name'         => 'Ayam Basah Sambal Korek',
                'slug'         => 'ayam-basah-sambal-korek',
                'description'  => 'Potongan ayam empuk berpadu siraman sambal korek pedas nampol khas Teras Nya\'i.',
                'price'        => 23000,
                'thumbnail'    => 'ayam-sambal-korek.jpg',
                'is_featured'  => 1,
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 4,
                'category_id'  => 3,
                'name'         => 'Es Matcha Creamy Nya\'i',
                'slug'         => 'es-matcha-creamy-nyai',
                'description'  => 'Perpaduan bubuk matcha pilihan dengan susu segar creamy yang pas manisnya.',
                'price'        => 15000,
                'thumbnail'    => 'es-matcha-creamy.jpg',
                'is_featured'  => 0,
                'is_available' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];
        $this->db->table('products')->insertBatch($products);

        // 4. Seed Product Images (Galeri Foto Produk)
        $productImages = [
            [
                'product_id' => 1,
                'image_path' => 'es-teler-sultan.jpg',
                'is_primary' => 1,
                'created_at' => $now,
            ],
            [
                'product_id' => 2,
                'image_path' => 'ayam-bawang-putih.jpg',
                'is_primary' => 1,
                'created_at' => $now,
            ],
            [
                'product_id' => 3,
                'image_path' => 'ayam-sambal-korek.jpg',
                'is_primary' => 1,
                'created_at' => $now,
            ],
        ];
        $this->db->table('product_images')->insertBatch($productImages);
    }
}