<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter berdasarkan rentang harga
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Pencarian berdasarkan nama
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Pengurutan produk
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load(['reviews.user']);

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $canReview = false;
        $hasReviewed = false;

        if (auth()->check() && auth()->user()->isCustomer()) {
            $canReview = \App\Models\Order::where('user_id', auth()->id())
                ->where(function($q) {
                    $q->where('payment_status', 'paid')
                      ->orWhere('status', 'delivered');
                })
                ->whereHas('orderDetails', function($q) use ($product) {
                    $q->where('product_id', $product->id);
                })
                ->exists();

            if ($canReview) {
                $hasReviewed = \App\Models\Review::where('user_id', auth()->id())
                    ->where('product_id', $product->id)
                    ->exists();
            }
        }

        return view('products.show', compact('product', 'relatedProducts', 'canReview', 'hasReviewed'));
    }
}