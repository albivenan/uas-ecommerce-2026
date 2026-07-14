<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kosong');
        }

        // Validasi ketersediaan stok aktif sebelum menampilkan halaman checkout
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if (!$product || $product->stock < $item['quantity']) {
                $available = $product ? $product->stock : 0;
                return redirect()->route('cart.index')
                    ->with('error', "Stok produk '{$item['name']}' tidak mencukupi untuk dipesan. Tersedia: {$available} unit. Harap perbarui keranjang belanja Anda.");
            }
        }

        $user = auth()->user();
        return view('checkout.index', compact('cart', 'user'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        try {
            DB::beginTransaction();

            // Dapatkan item keranjang
            $cart = session()->get('cart', []);
            if (empty($cart)) {
                throw new \Exception('Keranjang belanja kosong');
            }

            // Generate nomor pesanan
            $orderNumber = 'ORD-' . strtoupper(Str::random(8));

            // Buat pesanan awal
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'shipping_address' => $user->address,
                'shipping_phone' => $user->phone,
                'shipping_name' => $user->name,
                'status' => 'pending',
                'payment_status' => 'pending',
                'total_amount' => 0, // Akan diperbarui setelah menambahkan detail pesanan
            ]);

            $totalAmount = 0;

            // Buat detail pesanan & perbarui stok
            foreach ($cart as $id => $item) {
                // Lock row di database untuk mencegah race condition
                $product = Product::lockForUpdate()->find($id);

                if (!$product) {
                    throw new \Exception("Produk '{$item['name']}' tidak ditemukan.");
                }

                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok produk '{$product->name}' tidak mencukupi. Tersedia: {$product->stock} unit.");
                }

                $orderDetail = OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                $totalAmount += $orderDetail->subtotal;

                // Kurangi stok produk secara aman
                $product->decrement('stock', $item['quantity']);
            }

            // Perbarui total pesanan
            $order->update(['total_amount' => $totalAmount]);

            // Hapus keranjang
            session()->forget('cart');

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
} 