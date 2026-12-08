<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{SiteSetting, Banner, Client, Product, Review, RfqRequest};

class FrontendController extends Controller
{
    public function index()
    {
        return view('frontend.home', [
            'setting'  => SiteSetting::first(),
            'banners'  => Banner::where('is_active', true)->orderBy('sort_order')->get(),
            'clients'  => Client::where('is_active', true)->get(),
            'products' => Product::where('is_active', true)->latest()->get(),
            'reviews'  => Review::where('is_active', true)->latest()->get(),
        ]);
    }

    public function submitRfq(Request $request)
    {
        $validated = $request->validate([
            'company_name'   => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone'          => 'required|string|max:30',
            'email'          => 'nullable|email',
            'items'          => 'required|array|min:1',
            'notes'          => 'nullable|string',
        ]);

        $rfq = RfqRequest::create($validated);

        return response()->json([
            'success' => true,
            'rfq_id'  => 'RFQ-' . (1000 + $rfq->id),
            'message' => 'আপনার কোটেশন রিকোয়েস্ট সফলভাবে জমা হয়েছে!'
        ]);
    }
}
