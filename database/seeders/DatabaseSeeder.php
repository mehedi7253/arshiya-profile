<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, SiteSetting, Banner, Client, Product, Review};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Login Credentials
        User::create([
            'name'     => 'Arshiya Admin',
            'email'    => 'admin@arshiyatechnology.com',
            'password' => Hash::make('12345678'),
        ]);

        // Mission, Vision & Settings
        SiteSetting::create([
            'company_name'      => 'Arshiya Technology',
            'tagline'           => 'The Click of Confidence',
            'phone'             => '01632652745',
            'whatsapp'          => '8801632652745',
            'email'             => 'arshiyatechnology@gmail.com',
            'address'           => 'Dhaka, Bangladesh (Nationwide Corporate Delivery)',
            'mission'           => 'The Click of Confidence Customer reliability is our main assets. We want make our Customer happy with confidence.',
            'vision'            => 'To achieve customer satisfaction, confidence by providing premium quality products and professional service on time in the most cost effective and environment friendly manner.',
            'about_title'       => 'Your Trusted Partner for Genuine & Compatible Printing Solutions',
            'about_description' => 'Arshiya Technology supplies high-yield ASTA laser toner cartridges, OEM printer consumables, and enterprise IT accessories to banks, universities, government projects, and leading corporate groups across Bangladesh.',
            'facebook_url'      => 'https://www.facebook.com/ArshiyaTechnology/',
            'daraz_url'         => 'https://www.daraz.com.bd',
        ]);

        // Banners
        Banner::insert([
            ['title' => 'All Types of Printers Chinese Cartridges - ASTA', 'image' => 'uploads/banners/51601878.jpg', 'sort_order' => 1, 'is_active' => true],
            ['title' => 'Choose Genuine IT Accessories & Toners', 'image' => 'uploads/banners/62843425.jpeg', 'sort_order' => 2, 'is_active' => true],
            ['title' => 'Dedicate to Reduce Office Cost - ASTA', 'image' => 'uploads/banners/66207046.webp', 'sort_order' => 3, 'is_active' => true],
            ['title' => 'High-Quality Laser Toner Cartridge - ASTA', 'image' => 'uploads/banners/79208614.jpg', 'sort_order' => 4, 'is_active' => true],
        ]);

        // Corporate Clients
        Client::insert([
            ['name' => 'AJ Group', 'sector' => 'Industrial & Manufacturing', 'logo' => 'uploads/clients/1_2.jpg', 'is_active' => true],
            ['name' => 'UPHCSDP-II', 'sector' => 'Healthcare & Development Project', 'logo' => 'uploads/clients/2_2.jpg', 'is_active' => true],
            ['name' => 'Agrani Bank PLC', 'sector' => 'Commercial Banking', 'logo' => 'uploads/clients/3_2.jpg', 'is_active' => true],
            ['name' => 'IFAD Group', 'sector' => 'Automotive & Conglomerate', 'logo' => 'uploads/clients/4.jpg', 'is_active' => true],
            ['name' => 'Jagannath University', 'sector' => 'Public Higher Education', 'logo' => 'uploads/clients/5.jpg', 'is_active' => true],
        ]);

        // Sample Products
        Product::insert([
            ['name' => 'ASTA CE285A (85A) Black Laser Toner', 'sku' => 'ASTA-CE285A', 'category' => 'toner', 'brand' => 'ASTA', 'compatibility' => 'HP LaserJet P1102 / M1132 / M1212nf', 'yield_or_spec' => '1,600 Pages', 'description' => 'High-density imported toner powder for crisp monochrome prints.', 'is_active' => true],
            ['name' => 'HP 58A (CF258A) Original LaserJet Toner', 'sku' => 'CF258A', 'category' => 'toner', 'brand' => 'HP OEM', 'compatibility' => 'LaserJet Pro M404dn / M428fdw', 'yield_or_spec' => '3,000 Pages', 'description' => '100% genuine HP JetIntelligence cartridge for heavy corporate printing.', 'is_active' => true],
            ['name' => 'Logitech MK270R Wireless Keyboard & Mouse', 'sku' => 'LOGI-MK270R', 'category' => 'accessories', 'brand' => 'Logitech', 'compatibility' => 'Windows / macOS / Linux', 'yield_or_spec' => '2.4GHz Wireless', 'description' => 'Spill-resistant corporate desktop combo with 24-month battery life.', 'is_active' => true],
            ['name' => 'TP-Link Archer AX53 AX3000 Wi-Fi 6 Router', 'sku' => 'ARCHER-AX53', 'category' => 'networking', 'brand' => 'TP-Link', 'compatibility' => 'Dual-Band Gigabit Office LAN', 'yield_or_spec' => '3000 Mbps', 'description' => 'High-capacity enterprise wireless router for multi-device offices.', 'is_active' => true],
        ]);

        // Client Reviews
        Review::insert([
            ['client_name' => 'Mahmudul Hasan', 'designation' => 'Head of IT Procurement', 'company_name' => 'AJ Group', 'rating' => 5, 'review_text' => 'Arshiya Technology consistently supplies genuine toners and IT accessories on schedule. Their corporate pricing reduced our printing cost significantly.', 'is_active' => true],
            ['client_name' => 'Farhana Yasmin', 'designation' => 'Admin & Logistics Officer', 'company_name' => 'UPHCSDP-II', 'rating' => 5, 'review_text' => 'Reliable service and authentic ASTA cartridges. Every batch comes with proper VAT/Tax documentation and zero print defects.', 'is_active' => true],
        ]);
    }
}
