<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = SiteSetting::firstOrCreate([]);
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = SiteSetting::firstOrCreate([]);

        $data = $request->validate([
            // Company & Contact
            'company_name'       => 'required|string|max:255',
            'tagline'            => 'nullable|string|max:255',
            'phone'              => 'required|string|max:50',
            'whatsapp'           => 'nullable|string|max:50',
            'email'              => 'required|email',
            'address'            => 'nullable|string',
            'facebook_url'       => 'nullable|url',
            'daraz_url'          => 'nullable|url',

            // Mission, Vision & About
            'mission'            => 'required|string',
            'vision'             => 'required|string',
            'about_title'        => 'nullable|string|max:255',
            'about_description'  => 'nullable|string',

            // SEO Meta Data
            'meta_title'         => 'nullable|string|max:255',
            'meta_description'   => 'nullable|string|max:500',
            'meta_keywords'      => 'nullable|string|max:500',

            // SMTP Email Settings
            'mail_host'          => 'nullable|string|max:255',
            'mail_port'          => 'nullable|string|max:10',
            'mail_username'      => 'nullable|string|max:255',
            'mail_password'      => 'nullable|string|max:255',
            'mail_encryption'    => 'nullable|string|max:10',
            'mail_from_address'  => 'nullable|email|max:255',
            'mail_from_name'     => 'nullable|string|max:255',
            'admin_notify_email' => 'nullable|email|max:255',

            // Media Files
            'logo'               => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'favicon'            => 'nullable|image|mimes:png,ico,jpg,jpeg,webp|max:1024',
            'about_image'        => 'nullable|image|mimes:png,jpg,jpeg,webp|max:3072',
            'og_image'           => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        // Keep old SMTP password if left blank
        if (empty($request->mail_password)) {
            unset($data['mail_password']);
        }

        // File Uploads
        foreach (['logo', 'favicon', 'about_image', 'og_image'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $data[$fileField] = 'storage/' . $request->file($fileField)->store('settings', 'public');
            }
        }

        $setting->update($data);

        return back()->with('success', 'All settings (Logo, Favicon, About, SEO and SMTP Email) updated successfully!');
    }

    public function sendTestMail(Request $request)
    {
        $request->validate(['test_email' => 'required|email']);

        try {
            Mail::raw('Congratulations! Your Arshiya Technology SMTP email configuration is working properly.', function ($message) use ($request) {
                $message->to($request->test_email)
                        ->subject('SMTP Test Email — Arshiya Technology');
            });

            return back()->with('success', 'Test email sent successfully: ' . $request->test_email);
        } catch (\Exception $e) {
            return back()->with('error', 'Email could not be sent. Please check your SMTP settings. Error: ' . $e->getMessage());
        }
    }
}
