<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\BannerSetting;
use App\Models\Contact;
use App\Models\DashboardPreview;
use App\Models\EmailSetting;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\FooterSetting;
use App\Models\GeneralSetting;
use App\Models\HowItWork;
use App\Models\ImpactStat;
use App\Models\Institution;
use App\Models\InstitutionType;
use App\Models\NavbarItem;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Student;
use App\Models\Subscription;
use App\Models\SupportTicket;
use App\Models\Testimonial;
use App\Models\User;
use App\Observers\CacheInvalidationObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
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
        Paginator::defaultView('vendor.pagination.tailwind');

        foreach ([
            BannerSetting::class,
            Contact::class,
            DashboardPreview::class,
            EmailSetting::class,
            Faq::class,
            Feature::class,
            FooterSetting::class,
            GeneralSetting::class,
            HowItWork::class,
            ImpactStat::class,
            Institution::class,
            InstitutionType::class,
            NavbarItem::class,
            Payment::class,
            Plan::class,
            Student::class,
            Subscription::class,
            SupportTicket::class,
            Testimonial::class,
            User::class,
        ] as $modelClass) {
            $modelClass::observe(CacheInvalidationObserver::class);
        }

        try {
            if (Schema::hasTable('email_settings')) {
                $emailArr = Cache::rememberForever('email_settings', fn () => EmailSetting::first()?->toArray());
                if ($emailArr) {
                    $setting = (object) $emailArr;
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
            }
        } catch (Throwable) {
            // Ignore during early boot / before migrations
        }

        try {
            if (Schema::hasTable('general_settings')) {
                $generalArr = Cache::rememberForever('general_settings', fn () => GeneralSetting::first()?->toArray());
                View::share('generalSetting', $generalArr ? (object) $generalArr : null);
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
