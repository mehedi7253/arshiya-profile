<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Client;
use App\Models\Product;
use App\Models\RfqRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        return view('admin.dashboard', [
            'pendingRfq'    => RfqRequest::where('status', 'pending')->count(),
            'totalProducts' => Product::count(),
            'totalClients'  => Client::count(),
            'totalBanners'  => Banner::count(),
            'recentRfqs'    => RfqRequest::latest()->take(5)->get(),
        ]);
    }
}
