<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::latest()->get();
        return view('admin.reviews.index', compact('reviews'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_name'  => 'required|string|max:255',
            'designation'  => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'rating'       => 'required|integer|min:1|max:5',
            'review_text'  => 'required|string',
            'avatar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = 'storage/' . $request->file('avatar')->store('reviews', 'public');
        }

        Review::create($data);
        return back()->with('success', 'নতুন ক্লায়েন্ট রিভিউ যুক্ত হয়েছে!');
    }

    public function update(Request $request, Review $review)
    {
        $data = $request->validate([
            'client_name'  => 'required|string|max:255',
            'designation'  => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'rating'       => 'required|integer|min:1|max:5',
            'review_text'  => 'required|string',
            'avatar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['is_active'] = $request->has('is_active');
        if ($request->hasFile('avatar')) {
            $data['avatar'] = 'storage/' . $request->file('avatar')->store('reviews', 'public');
        }

        $review->update($data);
        return back()->with('success', 'রিভিউ আপডেট হয়েছে!');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'রিভিউ ডিলিট করা হয়েছে।');
    }
}
