<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('sort_order')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'image'      => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 1;
        $data['image'] = 'storage/' . $request->file('image')->store('banners', 'public');
        Banner::create($data);

        return back()->with('success', 'New banner has been added successfully!');
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'nullable|boolean',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $data['is_active'] = $request->has('is_active');
        if ($request->hasFile('image')) {
            $data['image'] = 'storage/' . $request->file('image')->store('banners', 'public');
        }

        $banner->update($data);
        return back()->with('success', 'Banner updated successfully!');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return back()->with('success', 'Banner deleted successfully.');
    }
}
