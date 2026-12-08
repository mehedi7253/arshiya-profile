<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->get();
        return view('admin.clients.index', compact('clients'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'sector' => 'nullable|string|max:255',
            'logo'   => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['logo'] = 'storage/' . $request->file('logo')->store('clients', 'public');
        Client::create($data);

        return back()->with('success', 'নতুন কর্পোরেট ক্লায়েন্ট যুক্ত হয়েছে!');
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'sector' => 'nullable|string|max:255',
            'logo'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['is_active'] = $request->has('is_active');
        if ($request->hasFile('logo')) {
            $data['logo'] = 'storage/' . $request->file('logo')->store('clients', 'public');
        }

        $client->update($data);
        return back()->with('success', 'ক্লায়েন্ট তথ্য আপডেট হয়েছে!');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return back()->with('success', 'ক্লায়েন্ট ডিলিট করা হয়েছে।');
    }
}
