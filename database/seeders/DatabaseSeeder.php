<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna Awal (Implementasi Hash secara mandiri)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Administrator Laragon',
                'password' => Hash::make('password123'),
            ]
        );

        $demoUser = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'     => 'Staff Pengguna',
                'password' => Hash::make('password123'),
            ]
        );

        // Buat API Personal Access Token awal untuk demonstrasi REST API
        $admin->tokens()->delete();
        $adminToken = $admin->createToken('demo-postman-token')->plainTextToken;

        // 2. Data Awal Produk (Katalog Lengkap)
        $productsData = [
            [
                'name'        => 'MacBook Pro 16" M3 Max',
                'price'       => 45999000,
                'stock'       => 8,
                'description' => 'Laptop workstation profesional dengan chip Apple Silicon M3 Max, 36GB RAM, dan 1TB SSD.',
            ],
            [
                'name'        => 'Dell XPS 15 OLED',
                'price'       => 28500000,
                'stock'       => 12,
                'description' => 'Layar 3.5K OLED touchscreen, Intel Core i9 Generasi ke-13, RAM 32GB, grafis NVIDIA RTX 4060.',
            ],
            [
                'name'        => 'Logitech MX Master 3S',
                'price'       => 1650000,
                'stock'       => 35,
                'description' => 'Mouse ergonomis nirkabel dengan sensor 8K DPI dan scroll magnetik ultra-cepat MagSpeed.',
            ],
            [
                'name'        => 'Keychron Q1 Pro Wireless Custom Keyboard',
                'price'       => 3250000,
                'stock'       => 15,
                'description' => 'Mechanical keyboard QMK/VIA custom barebone CNC aluminum body dengan switch Gateron Jupiter.',
            ],
            [
                'name'        => 'LG UltraFine 27" 4K Monitor',
                'price'       => 7800000,
                'stock'       => 6,
                'description' => 'Monitor IPS 4K UHD dengan koneksi USB Type-C 90W power delivery dan akurasi warna 99% sRGB.',
            ],
            [
                'name'        => 'Sony WH-1000XM5 Noise Canceling Headphones',
                'price'       => 5499000,
                'stock'       => 18,
                'description' => 'Headphone peredam bising terbaik industri dengan mikrofon auto NC optimizer dan LDAC hi-res audio.',
            ],
            [
                'name'        => 'Samsung Galaxy S24 Ultra 512GB',
                'price'       => 21999000,
                'stock'       => 9,
                'description' => 'Smartphone flagship dengan Snapdragon 8 Gen 3 for Galaxy, Quad Telephoto camera, dan S Pen.',
            ],
            [
                'name'        => 'iPad Air 11" M2 128GB',
                'price'       => 10499000,
                'stock'       => 14,
                'description' => 'Tablet bertenaga chip Apple M2 dengan Liquid Retina Display dan dukungan Apple Pencil Pro.',
            ],
            [
                'name'        => 'Anker Prime 20,000mAh Power Bank (200W)',
                'price'       => 1899000,
                'stock'       => 25,
                'description' => 'Powerbank performa tinggi dengan output daya multi-port 200W dan smart digital display.',
            ],
            [
                'name'        => 'CalDigit TS4 Thunderbolt 4 Docking Station',
                'price'       => 6200000,
                'stock'       => 4,
                'description' => '18 port konektivitas premium dengan 98W charging dan dukungan dual 6K display.',
            ],
        ];

        foreach ($productsData as $data) {
            Product::firstOrCreate(
                ['name' => $data['name']],
                $data
            );
        }

        // 3. Tambahkan 2 produk berstatus Soft-Deleted untuk demonstrasi fitur Trash & Restore
        $trash1 = Product::firstOrCreate(
            ['name' => 'Kabel HDMI 2.1 Ultra High Speed (Versi Lama)'],
            [
                'price'       => 150000,
                'stock'       => 0,
                'description' => 'Produk diarsipkan karena model telah diganti dengan versi braided.',
            ]
        );
        if (!$trash1->trashed()) {
            $trash1->delete();
        }

        $trash2 = Product::firstOrCreate(
            ['name' => 'USB Flashdisk 16GB USB 2.0 (Discontinued)'],
            [
                'price'       => 65000,
                'stock'       => 2,
                'description' => 'Produk lama dihentikan penjualannya.',
            ]
        );
        if (!$trash2->trashed()) {
            $trash2->delete();
        }
    }
}