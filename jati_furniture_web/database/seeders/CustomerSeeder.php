<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        Review::truncate();
        OrderDetail::whereHas('order', function($q) {
            $q->where('user_id', '!=', 1); // keep admin details if any, or just truncate all non-admin
        })->delete();
        Order::where('user_id', '!=', 1)->delete(); // Delete non-admin orders
        User::where('role', 'customer')->delete();
        Schema::enableForeignKeyConstraints();

        // 1. Definisikan 9 Akun Customer
        $customersData = [
            [
                'name' => 'Budi Santoso',
                'email' => 'customer1@vinzzfurniture.com',
                'phone' => '081234567801',
                'address' => 'Jl. Kemang Raya No. 12, Jakarta Selatan',
            ],
            [
                'name' => 'Ani Wijaya',
                'email' => 'customer2@vinzzfurniture.com',
                'phone' => '081234567802',
                'address' => 'Jl. Dharmahusada No. 45, Surabaya',
            ],
            [
                'name' => 'Ahmad Hidayat',
                'email' => 'customer3@vinzzfurniture.com',
                'phone' => '081234567803',
                'address' => 'Jl. Dago No. 102, Bandung',
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'customer4@vinzzfurniture.com',
                'phone' => '081234567804',
                'address' => 'Jl. Sisingamangaraja No. 8, Medan',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'customer5@vinzzfurniture.com',
                'phone' => '081234567805',
                'address' => 'Jl. Pemuda No. 67, Semarang',
            ],
            [
                'name' => 'Rian Hidayat',
                'email' => 'customer6@vinzzfurniture.com',
                'phone' => '081234567806',
                'address' => 'Jl. Malioboro No. 34, Yogyakarta',
            ],
            [
                'name' => 'Diana Putri',
                'email' => 'customer7@vinzzfurniture.com',
                'phone' => '081234567807',
                'address' => 'Jl. AP Pettarani No. 90, Makassar',
            ],
            [
                'name' => 'Eko Prasetyo',
                'email' => 'customer8@vinzzfurniture.com',
                'phone' => '081234567808',
                'address' => 'Jl. Sudirman No. 15, Palembang',
            ],
            [
                'name' => 'Fitriani',
                'email' => 'customer9@vinzzfurniture.com',
                'phone' => '081234567809',
                'address' => 'Jl. Teuku Umar No. 200, Denpasar',
            ],
        ];

        $createdCustomers = [];
        foreach ($customersData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => $data['phone'],
                'address' => $data['address'],
            ]);
            $createdCustomers[] = $user;
        }

        // Ambil beberapa produk untuk digunakan sebagai detail order
        $products = Product::where('is_active', true)->take(5)->get();
        if ($products->isEmpty()) {
            return;
        }

        // 2. Seeding Transaksi & Ulasan

        // Customer 1-3: Order Selesai & Lunas -> Budi Santoso, Ani Wijaya, Ahmad Hidayat
        // Mereka bisa review, dan kita juga buat ulasan pre-seeded untuk mereka
        $comments = [
            'Budi Santoso' => 'Meja makannya sangat kokoh dan pengerjaannya halus. Sangat direkomendasikan untuk hunian minimalis!',
            'Ani Wijaya' => 'Sofa jatinya empuk sekali dan desainnya cantik. Pengiriman ke Surabaya cepat dan aman.',
            'Ahmad Hidayat' => 'Kursi kayu jati ini sangat presisi ukurannya dan kualitas cat melamiknya rapi. Sangat bernilai untuk harganya.'
        ];

        for ($i = 0; $i < 3; $i++) {
            $customer = $createdCustomers[$i];
            $product = $products[$i % $products->count()];
            
            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'shipping_address' => $customer->address,
                'shipping_phone' => $customer->phone,
                'shipping_name' => $customer->name,
                'status' => 'delivered',
                'payment_status' => 'paid',
                'total_amount' => $product->price * 1,
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price,
                'subtotal' => $product->price,
            ]);

            // Seeding ulasan dari customer ini untuk produk tersebut
            Review::create([
                'user_id' => $customer->id,
                'product_id' => $product->id,
                'rating' => 5,
                'comment' => $comments[$customer->name] ?? 'Kualitas produk sangat bagus dan pelayanan memuaskan.',
            ]);
        }

        // Customer 4-6: Order Lunas & Sedang Diproses -> Siti Rahma, Dewi Lestari, Rian Hidayat
        // Mereka memiliki hak review tetapi belum menulis review
        for ($i = 3; $i < 6; $i++) {
            $customer = $createdCustomers[$i];
            $product = $products[($i + 1) % $products->count()];
            
            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'shipping_address' => $customer->address,
                'shipping_phone' => $customer->phone,
                'shipping_name' => $customer->name,
                'status' => 'processing',
                'payment_status' => 'paid',
                'total_amount' => $product->price * 1,
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price,
                'subtotal' => $product->price,
            ]);
        }

        // Customer 7-9: Order Belum Dibayar (Pending) -> Diana Putri, Eko Prasetyo, Fitriani
        // Mereka tidak bisa review karena belum dibayar lunas
        for ($i = 6; $i < 9; $i++) {
            $customer = $createdCustomers[$i];
            $product = $products[($i + 2) % $products->count()];
            
            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'shipping_address' => $customer->address,
                'shipping_phone' => $customer->phone,
                'shipping_name' => $customer->name,
                'status' => 'pending',
                'payment_status' => 'pending',
                'total_amount' => $product->price * 1,
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price,
                'subtotal' => $product->price,
            ]);
        }
    }
}
