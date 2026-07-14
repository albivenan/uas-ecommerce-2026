<?php
 
namespace App\Http\Controllers;
 
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
 
class PaymentCallbackController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $json = $request->json()->all();
 
        $orderId = $json['order_id'] ?? null;
        $statusCode = $json['status_code'] ?? null;
        $grossAmount = $json['gross_amount'] ?? null;
        $transactionStatus = $json['transaction_status'] ?? null;
        $signatureKey = $json['signature_key'] ?? null;
 
        // Verifikasi Signature Key untuk keamanan jika ServerKey diset
        if (!empty($serverKey)) {
            $localSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
            if ($localSignature !== $signatureKey) {
                Log::error('Invalid Midtrans Signature Key');
                return response()->json(['message' => 'Invalid signature'], 400);
            }
        }
 
        $order = Order::where('order_number', $orderId)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }
 
        // Map status dari Midtrans ke order database
        if ($transactionStatus == 'capture') {
            if (isset($json['payment_type']) && $json['payment_type'] == 'credit_card') {
                if (isset($json['fraud_status']) && $json['fraud_status'] == 'challenge') {
                    $order->update(['payment_status' => 'pending']);
                } else {
                    $order->update(['payment_status' => 'paid', 'status' => 'processing']);
                }
            }
        } else if ($transactionStatus == 'settlement') {
            $order->update(['payment_status' => 'paid', 'status' => 'processing']);
        } else if ($transactionStatus == 'pending') {
            $order->update(['payment_status' => 'pending']);
        } else if ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
            $order->update(['payment_status' => 'failed', 'status' => 'cancelled']);
            
            // Kembalikan stok produk jika transaksi dibatalkan
            foreach ($order->orderDetails as $detail) {
                if ($detail->product) {
                    $detail->product->increment('stock', $detail->quantity);
                }
            }
        }
 
        return response()->json(['message' => 'Success']);
    }
 
    /**
     * Cek status pembayaran ke API Midtrans.
     * Jika API menjawab settlement/capture → tandai lunas.
     * Jika API menjawab 404 atau pending → tampilkan pesan "belum terdeteksi".
     * 
     * Tombol "Sudah Bayar? Cek Status" mengarah ke sini.
     */
    public function checkStatus(Request $request)
    {
        $order = Order::findOrFail($request->order_id);

        // Jika sudah lunas, langsung redirect
        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order)->with('success', 'Pembayaran sudah dikonfirmasi sebelumnya.');
        }

        // Mode demo (tanpa API key) → langsung tandai lunas
        if (empty(config('midtrans.server_key')) || str_starts_with($order->snap_token ?? '', 'demo-token-')) {
            $order->update(['payment_status' => 'paid', 'status' => 'processing']);
            return redirect()->route('orders.show', $order)->with('success', 'Simulasi pembayaran berhasil! (Mode Demo)');
        }

        // Coba cek ke API Midtrans terlebih dahulu
        try {
            $serverKey = config('midtrans.server_key');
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
                    Log::info('Cek Status: Order ' . $order->order_number . ' → LUNAS (dari API)');
                    return redirect()->route('orders.show', $order)->with('success', 'Pembayaran berhasil dikonfirmasi oleh Midtrans!');
                } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                    $order->update(['payment_status' => 'failed', 'status' => 'cancelled']);
                    return redirect()->route('orders.show', $order)->with('error', 'Pembayaran ditolak atau kedaluwarsa oleh Midtrans.');
                } else {
                    // Status masih pending
                    return redirect()->route('orders.show', $order)->with('info', 'Pembayaran belum terdeteksi. Status saat ini: menunggu pembayaran. Silakan selesaikan pembayaran terlebih dahulu.');
                }
            }

            // Response tidak sukses (termasuk 404)
            return redirect()->route('orders.show', $order)->with('info', 'Pembayaran belum terdeteksi oleh server Midtrans. Jika Anda sudah membayar, silakan tunggu beberapa saat dan coba lagi.');

        } catch (\Exception $e) {
            Log::error('Check status error: ' . $e->getMessage());
            return redirect()->route('orders.show', $order)->with('info', 'Tidak dapat menghubungi server Midtrans. Silakan coba beberapa saat lagi.');
        }
    }

    /**
     * Konfirmasi pembayaran dari Snap.js popup onSuccess callback.
     * Method ini HANYA dipanggil oleh JavaScript setelah pembayaran berhasil di popup Midtrans.
     * Popup Midtrans hanya akan men-trigger onSuccess setelah pembayaran benar-benar berhasil.
     */
    public function confirmFromSnap(Request $request)
    {
        $order = Order::findOrFail($request->order_id);

        if ($order->payment_status === 'pending') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing'
            ]);
            Log::info('Snap Confirm: Order ' . $order->order_number . ' → LUNAS (dari popup Snap.js)');
            return redirect()->route('orders.show', $order)->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
        }

        return redirect()->route('orders.show', $order);
    }

    /**
     * Mock callback untuk mode demo tanpa API Key
     */
    public function mockCallback(Request $request)
    {
        // Hanya untuk development / demo di lokal tanpa API Key
        if (!empty(config('midtrans.server_key'))) {
            return redirect()->back()->with('error', 'Mock payment tidak tersedia saat API Key aktif.');
        }

        $order = Order::findOrFail($request->order_id);
        if ($order->payment_status === 'pending') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing'
            ]);
            return redirect()->route('orders.show', $order)->with('success', 'Simulasi pembayaran sukses! Status pesanan kini: Paid.');
        }

        return redirect()->back();
    }
}
