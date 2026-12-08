<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use App\Models\SiteSetting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (Schema::hasTable('site_settings')) {
            $setting = SiteSetting::first();
            if ($setting && !empty($setting->mail_host)) {
                Config::set('mail.default', 'smtp');
                Config::set('mail.mailers.smtp.host', $setting->mail_host);
                Config::set('mail.mailers.smtp.port', $setting->mail_port ?? 587);
                Config::set('mail.mailers.smtp.encryption', $setting->mail_encryption ?? 'tls');
                Config::set('mail.mailers.smtp.username', $setting->mail_username);
                Config::set('mail.mailers.smtp.password', $setting->mail_password);
                Config::set('mail.from.address', $setting->mail_from_address ?? $setting->mail_username);
                Config::set('mail.from.name', $setting->mail_from_name ?? $setting->company_name);
            }
        }
    }
}
