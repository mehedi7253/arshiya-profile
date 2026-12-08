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

        // Send Email Notification to Admin if SMTP is configured
        $setting = SiteSetting::first();
        if ($setting && !empty($setting->mail_host) && !empty($setting->admin_notify_email)) {
            try {
                $itemsList = collect($validated['items'])
                    ->map(fn($i) => "- {$i['name']} ({$i['sku']}) x {$i['qty']}")
                    ->implode("\n");

                $body = "New Corporate RFQ Request (#RFQ-" . (1000 + $rfq->id) . ")\n\n"
                    . "Company: {$validated['company_name']}\n"
                    . "Contact Person: {$validated['contact_person']}\n"
                    . "Phone: {$validated['phone']}\n"
                    . "Email: " . ($validated['email'] ?? 'N/A') . "\n\n"
                    . "Requested Items:\n{$itemsList}\n\n"
                    . "Notes: " . ($validated['notes'] ?? 'None');

                \Illuminate\Support\Facades\Mail::raw($body, function ($msg) use ($setting, $rfq) {
                    $msg->to($setting->admin_notify_email)
                        ->subject("New RFQ Quote Request #RFQ-" . (1000 + $rfq->id));
                });
            } catch (\Exception $e) {
                // Silently ignore mail failure so RFQ still saves in DB
            }
        }

        return response()->json([
            'success' => true,
            'rfq_id'  => 'RFQ-' . (1000 + $rfq->id),
            'message' => 'আপনার কোটেশন রিকোয়েস্ট সফলভাবে জমা হয়েছে!'
        ]);
    }
}
