<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class GuestReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::whereNull('user_id')
            ->with('product')
            ->latest()
            ->paginate(10);

        return view('admin.guest-reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Ulasan tamu berhasil disetujui!');
    }

    public function reject(Review $review)
    {
        $review->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Ulasan tamu telah ditolak!');
    }
}
