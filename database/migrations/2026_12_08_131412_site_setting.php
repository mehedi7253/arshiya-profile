<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Site Settings (Mission, Vision, About, Contact)
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('Arshiya Technology');
            $table->string('tagline')->default('The Click of Confidence');
            $table->string('logo')->nullable();
            $table->string('phone')->default('01632652745');
            $table->string('whatsapp')->default('8801632652745');
            $table->string('email')->default('arshiyatechnology@gmail.com');
            $table->string('address')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->string('about_title')->nullable();
            $table->longText('about_description')->nullable();
            $table->string('about_image')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('daraz_url')->nullable();
            $table->timestamps();
        });

        // 2. Hero Banners
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image');
            $table->integer('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Corporate Clients & Marquee Partners
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('sector')->nullable();
            $table->string('logo');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Toner & IT Accessories Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique();
            $table->enum('category', ['toner', 'accessories', 'networking']);
            $table->string('brand');
            $table->string('compatibility')->nullable();
            $table->string('yield_or_spec')->nullable();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 5. Client Reviews
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('designation');
            $table->string('company_name');
            $table->string('avatar')->nullable();
            $table->tinyInteger('rating')->default(5);
            $table->text('review_text');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. Corporate RFQ Requests
        Schema::create('rfq_requests', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->json('items');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'quoted', 'delivered'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfq_requests');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('products');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('site_settings');
    }
};
