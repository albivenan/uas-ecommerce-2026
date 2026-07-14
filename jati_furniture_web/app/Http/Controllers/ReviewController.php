<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only('store');
        $this->middleware('customer')->only('store');
    }

    public function storeGuest(Request $request, Product $product)
    {
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        Review::create([
            'user_id' => null,
            'product_id' => $product->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Ulasan tamu Anda berhasil dikirim dan sedang menunggu persetujuan dari admin!');
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        // Cek apakah user sudah pernah memesan produk ini dan berstatus paid atau delivered
        $hasOrdered = Order::where('user_id', Auth::id())
            ->where(function($q) {
                $q->where('payment_status', 'paid')
                  ->orWhere('status', 'delivered');
            })
            ->whereHas('orderDetails', function($q) use ($product) {
                $q->where('product_id', $product->id);
            })
            ->exists();

        if (!$hasOrdered) {
            return redirect()->back()->with('error', 'Anda hanya dapat memberikan ulasan untuk produk yang telah Anda beli dan bayar lunas.');
        }

        // Cek apakah sudah pernah mengulas produk ini sebelumnya
        $alreadyReviewed = Review::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();

        if ($alreadyReviewed) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Ulasan Anda berhasil dikirim!');
    }
}
