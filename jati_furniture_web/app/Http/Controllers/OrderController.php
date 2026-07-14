<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('customer');
    }

    public function index(Request $request)
    {
        // Auto-sync semua pesanan pending milik user ini dari Midtrans
        $this->syncAllPendingOrders();

        $query = Order::where('user_id', Auth::id())
            ->with(['orderDetails.product'])
            ->orderBy('created_at', 'desc');

        if ($request->has('status') && in_array($request->status, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);
        
        $counts = [
            'all' => Order::where('user_id', Auth::id())->count(),
            'pending' => Order::where('user_id', Auth::id())->where('status', 'pending')->count(),
            'processing' => Order::where('user_id', Auth::id())->where('status', 'processing')->count(),
            'shipped' => Order::where('user_id', Auth::id())->where('status', 'shipped')->count(),
            'delivered' => Order::where('user_id', Auth::id())->where('status', 'delivered')->count(),
            'cancelled' => Order::where('user_id', Auth::id())->where('status', 'cancelled')->count(),
        ];
        
        $activeTab = $request->status ?? 'all';

        return view('orders.index', compact('orders', 'counts', 'activeTab'));
    }

    public function show(Order $order)
    {
        // Pastikan user yang login adalah pemilik order
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Jika status pembayaran pending dan belum ada snap_token, generate token baru
        if ($order->payment_status === 'pending' && $order->status !== 'cancelled') {
            if (!$order->snap_token) {
                try {
                    $snapToken = $this->getSnapToken($order);
                    $order->update(['snap_token' => $snapToken]);
                } catch (\Exception $e) {
                    logger()->error('Failed to get Midtrans Snap Token: ' . $e->getMessage());
                }
            }
            
            // Auto-sync status dari Midtrans 
            $this->syncMidtransStatus($order);
        }

        $order->refresh();
        $order->load(['orderDetails.product']);
        return view('orders.show', compact('order'));
    }

    /**
     * Sinkronisasi status semua pesanan pending milik user yang sedang login
     */
    private function syncAllPendingOrders()
    {
        $serverKey = config('midtrans.server_key');
        if (empty($serverKey)) return;

        $pendingOrders = Order::where('user_id', Auth::id())
            ->where('payment_status', 'pending')
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('snap_token')
            ->where('snap_token', 'not like', 'demo-token-%')
            ->get();

        foreach ($pendingOrders as $order) {
            $this->syncMidtransStatus($order);
        }
    }

    /**
     * Cek status transaksi langsung ke API Midtrans dan update database
     */
    private function syncMidtransStatus(Order $order)
    {
        $serverKey = config('midtrans.server_key');
        if (empty($serverKey)) return;
        if (!$order->snap_token || str_starts_with($order->snap_token, 'demo-token-')) return;
        if ($order->payment_status !== 'pending') return;

        try {
            $baseUrl = config('midtrans.is_production') 
                ? 'https://api.midtrans.com' 
                : 'https://api.sandbox.midtrans.com';

            $response = \Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')
                ->timeout(10)
                ->get($baseUrl . '/v2/' . $order->order_number . '/status');

            if ($response->successful()) {
                $json = $response->json();
                $transactionStatus = $json['transaction_status'] ?? null;

                if (in_array($transactionStatus, ['capture', 'settlement'])) {
                    $order->update(['payment_status' => 'paid', 'status' => 'processing']);
                    logger()->info('Midtrans sync: Order ' . $order->order_number . ' -> PAID');
                } else if (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                    $order->update(['payment_status' => 'failed', 'status' => 'cancelled']);
                    foreach ($order->orderDetails as $detail) {
                        if ($detail->product) {
                            $detail->product->increment('stock', $detail->quantity);
                        }
                    }
                    logger()->info('Midtrans sync: Order ' . $order->order_number . ' -> CANCELLED');
                }
            }
        } catch (\Exception $e) {
            logger()->error('Midtrans sync error for ' . $order->order_number . ': ' . $e->getMessage());
        }
    }

    private function getSnapToken($order)
    {
        $serverKey = config('midtrans.server_key');
        if (empty($serverKey)) {
            // Fallback untuk mode demo/tanpa key
            return 'demo-token-' . Str::random(20);
        }

        $itemDetails = [];
        foreach ($order->orderDetails as $detail) {
            $itemDetails[] = [
                'id' => $detail->product_id,
                'price' => (int) $detail->price,
                'quantity' => (int) $detail->quantity,
                'name' => substr($detail->product->name, 0, 50),
            ];
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->shipping_name,
                'email' => $order->user->email,
                'phone' => $order->shipping_phone,
                'billing_address' => [
                    'first_name' => $order->shipping_name,
                    'phone' => $order->shipping_phone,
                    'address' => $order->shipping_address,
                ],
                'shipping_address' => [
                    'first_name' => $order->shipping_name,
                    'phone' => $order->shipping_phone,
                    'address' => $order->shipping_address,
                ],
            ],
            'item_details' => $itemDetails,
            // Hanya tampilkan metode Bank Transfer/VA (bisa disimulasikan via Midtrans Simulator)
            // E-wallet (DANA, GoPay, ShopeePay) dinonaktifkan karena memerlukan redirect halaman
            'enabled_payments' => [
                'bca_va',        // BCA Virtual Account
                'bni_va',        // BNI Virtual Account
                'bri_va',        // BRI Virtual Account
                'echannel',      // Mandiri Bill Payment
                'permata_va',    // Permata Virtual Account
                'other_va',      // Bank lainnya
            ],
        ];

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->withBasicAuth($serverKey, '')
        ->post('https://app.sandbox.midtrans.com/snap/v1/transactions', $payload);

        if ($response->successful()) {
            return $response->json()['token'];
        }

        throw new \Exception('Midtrans API Error: ' . $response->body());
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'shipping_phone' => 'required|string',
            'shipping_name' => 'required|string',
        ]);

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
                'user_id' => auth()->id(),
                'order_number' => $orderNumber,
                'shipping_address' => $request->shipping_address,
                'shipping_phone' => $request->shipping_phone,
                'shipping_name' => $request->shipping_name,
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

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('update', $order);

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,failed',
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui');
    }
} 