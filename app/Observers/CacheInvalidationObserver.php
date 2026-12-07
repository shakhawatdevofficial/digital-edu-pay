<?php

namespace App\Observers;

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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CacheInvalidationObserver
{
    public function saved(Model $model): void
    {
        $this->invalidate($model);
    }

    public function deleted(Model $model): void
    {
        $this->invalidate($model);
    }

    protected function invalidate(Model $model): void
    {
        if ($model instanceof EmailSetting) {
            Cache::forget('email_settings');
        }

        if ($model instanceof GeneralSetting) {
            Cache::forget('general_settings');
            Cache::forget('homepage_html');
        }

        if (
            $model instanceof Plan ||
            $model instanceof Testimonial ||
            $model instanceof Faq ||
            $model instanceof InstitutionType ||
            $model instanceof ImpactStat ||
            $model instanceof Feature ||
            $model instanceof HowItWork ||
            $model instanceof NavbarItem ||
            $model instanceof BannerSetting ||
            $model instanceof DashboardPreview ||
            $model instanceof FooterSetting
        ) {
            Cache::forget('homepage_data');
            Cache::forget('homepage_html');
        }

        if (
            $model instanceof Institution ||
            $model instanceof Student ||
            $model instanceof Subscription ||
            $model instanceof Payment ||
            $model instanceof SupportTicket ||
            $model instanceof Contact ||
            $model instanceof Plan ||
            $model instanceof User
        ) {
            Cache::forget('admin_dashboard_stats');
        }
    }
}
