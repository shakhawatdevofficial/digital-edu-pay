<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\EmailSetting;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            if (Schema::hasTable('email_settings') && ($setting = EmailSetting::first())) {
                config([
                    'mail.default' => $setting->mail_mailer,
                    'mail.mailers.smtp.host' => $setting->mail_host,
                    'mail.mailers.smtp.port' => $setting->mail_port,
                    'mail.mailers.smtp.username' => $setting->mail_username,
                    'mail.mailers.smtp.password' => $setting->mail_password,
                    'mail.mailers.smtp.encryption' => $setting->mail_encryption,
                    'mail.from.address' => $setting->mail_from_address,
                    'mail.from.name' => $setting->mail_from_name,
                ]);
            }
        } catch (Throwable) {
            // Ignore during early boot / before migrations
        }

        try {
            if (Schema::hasTable('general_settings')) {
                View::share('generalSetting', GeneralSetting::first());
            }
        } catch (Throwable) {
            // Ignore during early boot / before migrations
        }

        View::composer('admin.*', function ($view) {
            try {
                if (Schema::hasTable('admin_notifications')) {
                    $view->with('adminNotifications', AdminNotification::latest()->take(3)->get());
                    $view->with('adminUnreadCount', AdminNotification::where('is_read', false)->count());
                } else {
                    $view->with('adminNotifications', collect());
                    $view->with('adminUnreadCount', 0);
                }
            } catch (Throwable) {
                $view->with('adminNotifications', collect());
                $view->with('adminUnreadCount', 0);
            }
        });
    }
}
