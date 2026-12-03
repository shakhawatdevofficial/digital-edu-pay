<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\BannerSetting;
use App\Models\Contact;
use App\Models\Coupon;
use App\Models\Subscription;
use App\Models\DgePaySetting;
use App\Models\EmailSetting;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\GeneralSetting;
use App\Models\HowItWork;
use App\Models\ImpactStat;
use App\Models\Institution;
use App\Models\InstitutionCategory;
use App\Models\InstitutionType;
use App\Models\NavbarItem;
use App\Models\Plan;
use App\Models\SmsSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Show the profile edit page.
     */
    public function profile()
    {
        return view('admin.profile', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Update the authenticated user's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'regex:/^01[3-9][0-9]{8}$/'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'phone.regex' => 'Please enter a valid 11-digit Bangladeshi phone number (e.g. 017XXXXXXXX).',
        ]);

        if ($request->hasFile('photo')) {
            if ($user->photo && file_exists(public_path($user->photo))) {
                @unlink(public_path($user->photo));
            }
            $file = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profiles'), $filename);
            $validated['photo'] = 'uploads/profiles/' . $filename;
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Show the change password page.
     */
    public function password()
    {
        return view('admin.change-password');
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    /**
     * Show the email / SMTP settings page.
     */
    public function emailSettings()
    {
        $setting = EmailSetting::first();

        return view('admin.settings.email', [
            'mail' => [
                'mailer' => $setting?->mail_mailer ?? config('mail.default', 'smtp'),
                'host' => $setting?->mail_host ?? config('mail.mailers.smtp.host', ''),
                'port' => $setting?->mail_port ?? config('mail.mailers.smtp.port', '587'),
                'username' => $setting?->mail_username ?? config('mail.mailers.smtp.username', ''),
                'password' => $setting?->mail_password ?? config('mail.mailers.smtp.password', ''),
                'encryption' => $setting?->mail_encryption ?? config('mail.mailers.smtp.encryption', 'tls'),
                'from_address' => $setting?->mail_from_address ?? config('mail.from.address', ''),
                'from_name' => $setting?->mail_from_name ?? config('mail.from.name', config('app.name')),
            ],
        ]);
    }

    /**
     * Update SMTP settings in the database.
     */
    public function updateEmailSettings(Request $request)
    {
        $validated = $request->validate([
            'mail_mailer' => ['required', 'string', 'in:smtp,sendmail,log'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'string', 'in:tls,ssl,null'],
            'mail_from_address' => ['required', 'email', 'max:255'],
            'mail_from_name' => ['required', 'string', 'max:255'],
        ]);

        EmailSetting::updateOrCreate(
            ['id' => 1],
            [
                'mail_mailer' => $validated['mail_mailer'],
                'mail_host' => $validated['mail_host'] ?? '',
                'mail_port' => $validated['mail_port'] ?? 587,
                'mail_username' => $validated['mail_username'] ?? '',
                'mail_password' => $validated['mail_password'] ?? '',
                'mail_encryption' => $validated['mail_encryption'] === 'null' ? null : ($validated['mail_encryption'] ?? 'tls'),
                'mail_from_address' => $validated['mail_from_address'],
                'mail_from_name' => $validated['mail_from_name'],
            ]
        );

        return back()->with('success', 'SMTP email settings saved to database successfully.');
    }

    /**
     * Send a test email using the database mail configuration.
     */
    public function sendTestEmail(Request $request)
    {
        $validated = $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
        ]);

        if ($setting = EmailSetting::first()) {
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

            Mail::purge($setting->mail_mailer);
        }

        try {
            Mail::raw('This is a test email from Digital Edu Pay to verify your SMTP configuration.', function ($message) use ($validated) {
                $message->to($validated['test_email'])
                    ->subject('Digital Edu Pay — SMTP Test Email');
            });

            return back()->with('test_success', 'Test email sent successfully to ' . $validated['test_email'] . '.');
        } catch (Throwable $e) {
            return back()->withErrors(['test_email' => 'Failed to send test email: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the SMS gateway settings page.
     */
    public function smsSettings()
    {
        $setting = SmsSetting::first();

        return view('admin.settings.sms', [
            'sms' => [
                'base_url' => $setting?->base_url ?? 'https://mobilesms.store',
                'api_token' => $setting?->api_token ?? '',
                'sid' => $setting?->sid ?? '',
            ],
        ]);
    }

    /**
     * Fetch SMS balance asynchronously as JSON.
     */
    public function smsBalance()
    {
        $setting = SmsSetting::first();
        if (! $setting || ! $setting->base_url || ! $setting->api_token) {
            return response()->json(['balance' => null]);
        }

        try {
            $response = Http::timeout(8)->get(rtrim($setting->base_url, '/') . '/api/v3/balance', [
                'api_token' => $setting->api_token,
            ]);
            $data = $response->json();
            if ($response->successful() && ($data['status'] ?? '') === 'SUCCESS') {
                $balanceInfo = $data['smsinfo']['balance_info'] ?? [];
                $matched = collect($balanceInfo)->firstWhere('sender_id', $setting->sid) ?? ($balanceInfo[0] ?? null);

                return response()->json(['balance' => $matched['sms_balance'] ?? null]);
            }
        } catch (Throwable) {
            // Fall through
        }

        return response()->json(['balance' => null]);
    }

    /**
     * Update SMS gateway settings in the database.
     */
    public function updateSmsSettings(Request $request)
    {
        $validated = $request->validate([
            'base_url' => ['required', 'url', 'max:255'],
            'api_token' => ['required', 'string', 'max:255'],
            'sid' => ['required', 'string', 'max:20'],
        ]);

        SmsSetting::updateOrCreate(
            ['id' => 1],
            [
                'base_url' => rtrim($validated['base_url'], '/'),
                'api_token' => $validated['api_token'],
                'sid' => $validated['sid'],
            ]
        );

        return back()->with('success', 'SMS gateway settings saved to database successfully.');
    }

    /**
     * Send a test SMS using GenNet Push SMS API v3.0.0.
     */
    public function sendTestSms(Request $request)
    {
        $validated = $request->validate([
            'test_phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'test_message' => ['required', 'string', 'max:1000'],
        ], [
            'test_phone.regex' => 'Please enter a valid 11-digit Bangladeshi phone number (e.g. 017XXXXXXXX).',
        ]);

        $setting = SmsSetting::first();
        if (! $setting || ! $setting->api_token || ! $setting->sid) {
            return back()->withErrors(['test_phone' => 'Please save your SMS API Token and Sender ID (SID) first.']);
        }

        try {
            $response = Http::timeout(15)->post(rtrim($setting->base_url, '/') . '/api/v3/send-sms', [
                'api_token' => $setting->api_token,
                'sid' => $setting->sid,
                'msisdn' => '88' . $validated['test_phone'],
                'sms' => $validated['test_message'],
                'csms_id' => strtoupper(Str::random(20)),
            ]);

            $data = $response->json();

            if ($response->successful() && ($data['status'] ?? '') === 'SUCCESS') {
                return back()->with('test_success', 'Test SMS sent successfully to ' . $validated['test_phone'] . '.');
            }

            $errMsg = $data['error_message'] ?? $response->body();

            return back()->withErrors(['test_phone' => 'SMS API Error: ' . ($errMsg ?: 'Unknown error')]);
        } catch (Throwable $e) {
            return back()->withErrors(['test_phone' => 'Failed to connect to SMS gateway: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the DGEPay settings page.
     */
    public function dgepaySettings()
    {
        $setting = DgePaySetting::first();

        return view('admin.settings.dgepay', [
            'dgepay' => [
                'base_url' => $setting?->base_url ?? '',
                'client_id' => $setting?->client_id ?? '',
                'client_secret_key' => $setting?->client_secret_key ?? '',
                'client_api_key' => $setting?->client_api_key ?? '',
            ],
        ]);
    }

    /**
     * Update DGEPay settings in the database.
     */
    public function updateDgepaySettings(Request $request)
    {
        $validated = $request->validate([
            'base_url' => ['required', 'url', 'max:255'],
            'client_id' => ['required', 'string', 'max:255'],
            'client_secret_key' => ['required', 'string', 'max:255'],
            'client_api_key' => ['required', 'string', 'max:255'],
        ]);

        DgePaySetting::updateOrCreate(
            ['id' => 1],
            [
                'base_url' => rtrim($validated['base_url'], '/'),
                'client_id' => $validated['client_id'],
                'client_secret_key' => $validated['client_secret_key'],
                'client_api_key' => $validated['client_api_key'],
            ]
        );

        return back()->with('success', 'DGEPay settings saved to database successfully.');
    }

    /**
     * Show the general & SEO settings page.
     */
    public function generalSettings()
    {
        $setting = GeneralSetting::first();

        return view('admin.settings.general', [
            'general' => [
                'site_title' => $setting?->site_title ?? 'Digital Edu Pay',
                'vat_percentage' => $setting?->vat_percentage ?? 5,
                'logo' => $setting?->logo ?? 'assets/images/logo.png',
                'favicon' => $setting?->favicon ?? 'assets/images/favicon.jfif',
                'meta_title' => $setting?->meta_title ?? '',
                'meta_description' => $setting?->meta_description ?? '',
                'meta_keywords' => $setting?->meta_keywords ?? '',
            ],
        ]);
    }

    /**
     * Update general & SEO settings in the database.
     */
    public function updateGeneralSettings(Request $request)
    {
        $validated = $request->validate([
            'site_title' => ['required', 'string', 'max:255'],
            'vat_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'mimes:jpg,jpeg,png,webp,ico,jfif', 'max:1024'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'meta_keywords' => ['nullable', 'string', 'max:1000'],
        ]);

        $setting = GeneralSetting::first();
        $data = [
            'site_title' => $validated['site_title'],
            'vat_percentage' => $validated['vat_percentage'],
            'meta_title' => $validated['meta_title'] ?? '',
            'meta_description' => $validated['meta_description'] ?? '',
            'meta_keywords' => $validated['meta_keywords'] ?? '',
        ];

        if ($request->hasFile('logo')) {
            if ($setting?->logo && str_starts_with($setting->logo, 'uploads/') && file_exists(public_path($setting->logo))) {
                @unlink(public_path($setting->logo));
            }
            $file = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            $data['logo'] = 'uploads/settings/' . $filename;
        }

        if ($request->hasFile('favicon')) {
            if ($setting?->favicon && str_starts_with($setting->favicon, 'uploads/') && file_exists(public_path($setting->favicon))) {
                @unlink(public_path($setting->favicon));
            }
            $file = $request->file('favicon');
            $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            $data['favicon'] = 'uploads/settings/' . $filename;
        }

        GeneralSetting::updateOrCreate(['id' => 1], $data);

        return back()->with('success', 'General & SEO settings saved to database successfully.');
    }

    /**
     * Show the pricing plans management page.
     */
    public function plans()
    {
        $plans = Plan::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.plans.index', compact('plans'));
    }

    /**
     * Store a new pricing plan.
     */
    public function storePlan(Request $request)
    {
        $data = $this->validatePlan($request);
        Plan::create($data);

        return back()->with('success', 'Pricing plan created successfully.');
    }

    /**
     * Update an existing pricing plan.
     */
    public function updatePlan(Request $request, Plan $plan)
    {
        $data = $this->validatePlan($request);
        $plan->update($data);

        return back()->with('success', 'Pricing plan updated successfully.');
    }

    /**
     * Delete a pricing plan.
     */
    public function destroyPlan(Plan $plan)
    {
        $plan->delete();

        return back()->with('success', 'Pricing plan deleted successfully.');
    }

    /**
     * Validate and normalize plan input.
     */
    protected function validatePlan(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'setup_charge' => ['required', 'numeric', 'min:0'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'range_max' => ['nullable', 'array'],
            'range_max.*' => ['nullable', 'integer', 'min:1'],
            'range_prices' => ['nullable', 'array'],
            'range_prices.*' => ['nullable', 'integer', 'min:0'],
            'range_yearly_prices' => ['nullable', 'array'],
            'range_yearly_prices.*' => ['nullable', 'integer', 'min:0'],
            'features' => ['nullable', 'array'],
            'features.*' => ['nullable', 'string', 'max:255'],
        ]);

        $ranges = [];
        foreach ($request->input('range_max', []) as $idx => $max) {
            $price = $request->input("range_prices.{$idx}");
            $yearlyPrice = $request->input("range_yearly_prices.{$idx}");
            if ($max !== null && $max !== '' && $price !== null && $price !== '') {
                $maxInt = (int) $max;
                $ranges[] = [
                    'label' => "Max {$maxInt} Students",
                    'max_students' => $maxInt,
                    'price' => (int) $price,
                    'yearly_price' => ($yearlyPrice !== null && $yearlyPrice !== '') ? (int) $yearlyPrice : ((int) $price * 12),
                ];
            }
        }

        $features = array_values(array_filter(
            array_map(fn ($f) => trim((string) $f), $request->input('features', [])),
            fn ($f) => $f !== ''
        ));

        return [
            'name' => $validated['name'],
            'setup_charge' => $validated['setup_charge'],
            'subtitle' => $validated['subtitle'] ?? null,
            'is_popular' => $request->boolean('is_popular'),
            'is_custom' => $request->boolean('is_custom'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'ranges' => $ranges,
            'features' => $features,
        ];
    }

    /**
     * Show the customer reviews / testimonials page.
     */
    public function testimonials()
    {
        $testimonials = Testimonial::latest()->paginate(9);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Store a new customer review.
     */
    public function storeTestimonial(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'review_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/testimonials'), $filename);
            $validated['photo'] = 'uploads/testimonials/' . $filename;
        }

        Testimonial::create($validated);

        return back()->with('success', 'Customer review added successfully.');
    }

    /**
     * Update an existing customer review.
     */
    public function updateTestimonial(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($testimonial->photo && str_starts_with($testimonial->photo, 'uploads/') && file_exists(public_path($testimonial->photo))) {
                @unlink(public_path($testimonial->photo));
            }
            $file = $request->file('photo');
            $filename = 'review_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/testimonials'), $filename);
            $validated['photo'] = 'uploads/testimonials/' . $filename;
        }

        $testimonial->update($validated);

        return back()->with('success', 'Customer review updated successfully.');
    }

    /**
     * Delete a customer review.
     */
    public function destroyTestimonial(Testimonial $testimonial)
    {
        if ($testimonial->photo && str_starts_with($testimonial->photo, 'uploads/') && file_exists(public_path($testimonial->photo))) {
            @unlink(public_path($testimonial->photo));
        }

        $testimonial->delete();

        return back()->with('success', 'Customer review deleted successfully.');
    }

    /**
     * Show the FAQs management page.
     */
    public function faqs()
    {
        $faqs = Faq::orderBy('sort_order')->orderBy('id')->paginate(10);

        return view('admin.faqs.index', compact('faqs'));
    }

    /**
     * Store a new FAQ.
     */
    public function storeFaq(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        Faq::create($validated);

        return back()->with('success', 'FAQ added successfully.');
    }

    /**
     * Update an existing FAQ.
     */
    public function updateFaq(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $faq->update($validated);

        return back()->with('success', 'FAQ updated successfully.');
    }

    /**
     * Delete an FAQ.
     */
    public function destroyFaq(Faq $faq)
    {
        $faq->delete();

        return back()->with('success', 'FAQ deleted successfully.');
    }

    /**
     * Show the institution types management page.
     */
    public function institutionTypes()
    {
        $items = InstitutionType::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.institution-types.index', compact('items'));
    }

    /**
     * Store a new institution type.
     */
    public function storeInstitutionType(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'icon' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'in:indigo,purple,blue,emerald,orange'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        InstitutionType::create($validated);

        return back()->with('success', 'Institution type added successfully.');
    }

    /**
     * Update an existing institution type.
     */
    public function updateInstitutionType(Request $request, InstitutionType $institutionType)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'icon' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'in:indigo,purple,blue,emerald,orange'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $institutionType->update($validated);

        return back()->with('success', 'Institution type updated successfully.');
    }

    /**
     * Delete an institution type.
     */
    public function destroyInstitutionType(InstitutionType $institutionType)
    {
        $institutionType->delete();

        return back()->with('success', 'Institution type deleted successfully.');
    }

    /**
     * Show the Our Impact stats management page.
     */
    public function impactStats()
    {
        $stats = ImpactStat::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.impact-stats.index', compact('stats'));
    }

    /**
     * Store a new impact stat.
     */
    public function storeImpactStat(Request $request)
    {
        $validated = $request->validate([
            'value' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'in:indigo,purple,blue,emerald,orange'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        ImpactStat::create($validated);

        return back()->with('success', 'Impact stat added successfully.');
    }

    /**
     * Update an existing impact stat.
     */
    public function updateImpactStat(Request $request, ImpactStat $impactStat)
    {
        $validated = $request->validate([
            'value' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'in:indigo,purple,blue,emerald,orange'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $impactStat->update($validated);

        return back()->with('success', 'Impact stat updated successfully.');
    }

    /**
     * Delete an impact stat.
     */
    public function destroyImpactStat(ImpactStat $impactStat)
    {
        $impactStat->delete();

        return back()->with('success', 'Impact stat deleted successfully.');
    }

    /**
     * Show the features management page.
     */
    public function features()
    {
        $features = Feature::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.features.index', compact('features'));
    }

    /**
     * Store a new feature.
     */
    public function storeFeature(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'icon' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'in:blue,emerald,orange,indigo,purple'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        Feature::create($validated);

        return back()->with('success', 'Feature added successfully.');
    }

    /**
     * Update an existing feature.
     */
    public function updateFeature(Request $request, Feature $feature)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'icon' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'in:blue,emerald,orange,indigo,purple'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $feature->update($validated);

        return back()->with('success', 'Feature updated successfully.');
    }

    /**
     * Delete a feature.
     */
    public function destroyFeature(Feature $feature)
    {
        $feature->delete();

        return back()->with('success', 'Feature deleted successfully.');
    }

    /**
     * Show the How It Works steps management page.
     */
    public function howItWorks()
    {
        $steps = HowItWork::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.how-it-works.index', compact('steps'));
    }

    /**
     * Store a new How It Works step.
     */
    public function storeHowItWork(Request $request)
    {
        $validated = $request->validate([
            'step_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        HowItWork::create($validated);

        return back()->with('success', 'Step added successfully.');
    }

    /**
     * Update an existing How It Works step.
     */
    public function updateHowItWork(Request $request, HowItWork $howItWork)
    {
        $validated = $request->validate([
            'step_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $howItWork->update($validated);

        return back()->with('success', 'Step updated successfully.');
    }

    /**
     * Delete a How It Works step.
     */
    public function destroyHowItWork(HowItWork $howItWork)
    {
        $howItWork->delete();

        return back()->with('success', 'Step deleted successfully.');
    }

    /**
     * Show the Navbar links management page.
     */
    public function navbar()
    {
        $items = NavbarItem::orderBy('sort_order')->orderBy('id')->paginate(10);

        return view('admin.navbar.index', compact('items'));
    }


    /**
     * Store a new navbar item.
     */
    public function storeNavbarItem(Request $request)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        NavbarItem::create([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'is_active_pill' => $request->boolean('is_active_pill'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Navbar link added successfully.');
    }

    /**
     * Update an existing navbar item.
     */
    public function updateNavbarItem(Request $request, NavbarItem $navbarItem)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $navbarItem->update([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'is_active_pill' => $request->boolean('is_active_pill'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Navbar link updated successfully.');
    }

    /**
     * Delete a navbar item.
     */
    public function destroyNavbarItem(NavbarItem $navbarItem)
    {
        $navbarItem->delete();

        return back()->with('success', 'Navbar link deleted successfully.');
    }

    /**
     * Show the Banner settings page.
     */
    public function banner()
    {
        $banner = BannerSetting::first();

        return view('admin.banner.index', compact('banner'));
    }

    /**
     * Update the Banner settings in the database.
     */
    public function updateBanner(Request $request)
    {
        $validated = $request->validate([
            'badge_text' => ['nullable', 'string', 'max:255'],
            'title_prefix' => ['required', 'string', 'max:100'],
            'title_highlight' => ['nullable', 'string', 'max:100'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'highlights' => ['nullable', 'array'],
            'highlights.*' => ['nullable', 'string', 'max:255'],
            'primary_btn_text' => ['required', 'string', 'max:100'],
            'primary_btn_url' => ['required', 'string', 'max:255'],
            'secondary_btn_text' => ['nullable', 'string', 'max:100'],
            'secondary_btn_url' => ['nullable', 'string', 'max:255'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $banner = BannerSetting::first();
        $data = [
            'badge_text' => $validated['badge_text'] ?? '',
            'title_prefix' => $validated['title_prefix'],
            'title_highlight' => $validated['title_highlight'] ?? '',
            'subtitle' => $validated['subtitle'] ?? '',
            'description' => $validated['description'] ?? '',
            'highlights' => array_values(array_filter(
                array_map(fn ($h) => trim((string) $h), $request->input('highlights', [])),
                fn ($h) => $h !== ''
            )),
            'primary_btn_text' => $validated['primary_btn_text'],
            'primary_btn_url' => $validated['primary_btn_url'],
            'secondary_btn_text' => $validated['secondary_btn_text'] ?? '',
            'secondary_btn_url' => $validated['secondary_btn_url'] ?? '',
        ];

        if ($request->hasFile('banner_image')) {
            if ($banner?->banner_image && str_starts_with($banner->banner_image, 'uploads/') && file_exists(public_path($banner->banner_image))) {
                @unlink(public_path($banner->banner_image));
            }
            $file = $request->file('banner_image');
            $filename = 'banner_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banner'), $filename);
            $data['banner_image'] = 'uploads/banner/' . $filename;
        }

        BannerSetting::updateOrCreate(['id' => 1], $data);

        return back()->with('success', 'Banner settings updated successfully.');
    }

    /**
     * Show all contact form submissions.
     */
    public function contacts()
    {
        $contacts = Contact::latest()->paginate(10);

        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * Mark a contact message as read.
     */
    public function markContactRead(Contact $contact)
    {
        $contact->update(['is_read' => true]);

        return back()->with('success', 'Message marked as read.');
    }

    /**
     * Delete a contact message.
     */
    public function destroyContact(Contact $contact)
    {
        $contact->delete();

        return back()->with('success', 'Contact message deleted successfully.');
    }

    /**
     * Show the Institution Categories page.
     */
    public function institutionCategories()
    {
        $categories = InstitutionCategory::latest()->paginate(10);

        return view('admin.institution-categories.index', compact('categories'));
    }

    /**
     * Store a new institution category with auto-generated unique slug.
     */
    public function storeInstitutionCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $slug = $this->generateUniqueSlug($validated['name']);

        InstitutionCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'status' => $request->boolean('status'),
        ]);

        return back()->with('success', 'Institution category created successfully.');
    }

    /**
     * Update an existing institution category.
     */
    public function updateInstitutionCategory(Request $request, InstitutionCategory $institutionCategory)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $slug = $this->generateUniqueSlug($validated['name'], $institutionCategory->id);

        $institutionCategory->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'status' => $request->boolean('status'),
        ]);

        return back()->with('success', 'Institution category updated successfully.');
    }

    /**
     * Toggle an institution category's status.
     */
    public function toggleInstitutionCategoryStatus(InstitutionCategory $institutionCategory)
    {
        $institutionCategory->update([
            'status' => ! $institutionCategory->status,
        ]);

        return back()->with('success', 'Status updated successfully.');
    }

    /**
     * Delete an institution category.
     */
    public function destroyInstitutionCategory(InstitutionCategory $institutionCategory)
    {
        $institutionCategory->delete();

        return back()->with('success', 'Institution category deleted successfully.');
    }

    /**
     * Generate a unique slug for InstitutionCategory.
     */
    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $count = 1;

        while (
            InstitutionCategory::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$count}";
            $count++;
        }

        return $slug;
    }

    /**
     * Show all institutions.
     */
    public function institutions()
    {
        $institutions = Institution::with(['user', 'category', 'plan'])->latest()->paginate(10);
        $categories = InstitutionCategory::where('status', true)->orderBy('name')->get();

        return view('admin.institutions.index', compact('institutions', 'categories'));
    }

    /**
     * Manually store a new institution and its school admin user.
     */
    public function storeInstitution(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'institution_category_id' => ['required', 'exists:institution_categories,id'],
            'eiin' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin_phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'phone.regex' => 'Official phone must be a valid 11-digit Bangladeshi number.',
            'admin_phone.regex' => 'Admin phone must be a valid 11-digit Bangladeshi number.',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'inst_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/institutions'), $filename);
            $logoPath = 'uploads/institutions/' . $filename;
        }

        DB::transaction(function () use ($validated, $logoPath, $request) {
            $user = User::create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'phone' => $validated['admin_phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'school',
                'is_active' => true,
            ]);

            Institution::create([
                'user_id' => $user->id,
                'institution_category_id' => $validated['institution_category_id'],
                'name' => $validated['name'],
                'slug' => $this->generateUniqueInstitutionSlug($validated['name']),
                'eiin' => $validated['eiin'] ?? null,
                'logo' => $logoPath,
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'address' => $validated['address'],
                'status' => $request->boolean('status'),
            ]);
        });

        return back()->with('success', 'Institution created successfully.');
    }

    /**
     * Update an existing institution and its owner details.
     */
    public function updateInstitution(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'institution_category_id' => ['required', 'exists:institution_categories,id'],
            'eiin' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
        ]);

        $data = [
            'institution_category_id' => $validated['institution_category_id'],
            'name' => $validated['name'],
            'slug' => $this->generateUniqueInstitutionSlug($validated['name'], $institution->id),
            'eiin' => $validated['eiin'] ?? null,
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'status' => $request->boolean('status'),
        ];

        if ($request->hasFile('logo')) {
            if ($institution->logo && file_exists(public_path($institution->logo))) {
                @unlink(public_path($institution->logo));
            }
            $file = $request->file('logo');
            $filename = 'inst_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/institutions'), $filename);
            $data['logo'] = 'uploads/institutions/' . $filename;
        }

        DB::transaction(function () use ($institution, $data, $validated) {
            $institution->update($data);
            if ($institution->user) {
                $institution->user->update([
                    'name' => $validated['admin_name'],
                    'phone' => $validated['admin_phone'],
                ]);
            }
        });

        return back()->with('success', 'Institution updated successfully.');
    }

    /**
     * Toggle an institution's active status.
     */
    public function toggleInstitutionStatus(Institution $institution)
    {
        $institution->update([
            'status' => ! $institution->status,
        ]);

        return back()->with('success', 'Institution status updated.');
    }

    /**
     * Delete an institution.
     */
    public function destroyInstitution(Institution $institution)
    {
        if ($institution->logo && file_exists(public_path($institution->logo))) {
            @unlink(public_path($institution->logo));
        }

        $institution->delete();

        return back()->with('success', 'Institution deleted successfully.');
    }

    /**
     * Generate a unique slug for Institution.
     */
    protected function generateUniqueInstitutionSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $count = 1;

        while (
            Institution::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$count}";
            $count++;
        }

        return $slug;
    }

    /**
     * Show all admin notifications.
     */
    public function notifications()
    {
        $notifications = AdminNotification::latest()->paginate(15);

        return view('admin.notifications.index', compact('notifications'));
    }

    /**
     * Mark all admin notifications as read.
     */
    public function readNotification(\App\Models\AdminNotification $notification)
    {
        $notification->update(['is_read' => true]);

        return redirect($notification->url ?: route('admin.notifications.index'));
    }

    public function markAllNotificationsRead()
    {
        AdminNotification::where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Delete all admin notifications.
     */
    public function deleteAllNotifications()
    {
        AdminNotification::truncate();

        return back()->with('success', 'All notifications deleted.');
    }

    /**
     * Delete a single notification.
     */
    public function destroyNotification(AdminNotification $notification)
    {
        $notification->delete();

        return back()->with('success', 'Notification deleted.');
    }

    /**
     * Show all coupons.
     */
    public function coupons()
    {
        $coupons = Coupon::with('plan')->latest()->paginate(10);
        $plans = Plan::where('is_custom', false)->orderBy('sort_order')->get();

        return view('admin.coupons.index', compact('coupons', 'plans'));
    }

    /**
     * Store a new coupon.
     */
    public function storeCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'discount_type' => ['required', 'in:flat,percentage'],
            'discount_value' => ['required', 'numeric', 'min:0'],
            'plan_id' => ['nullable', 'exists:plans,id'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'per_user_limit' => ['required', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        Coupon::create([
            'code' => strtoupper(trim($validated['code'])),
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'plan_id' => $validated['plan_id'] ?? null,
            'max_uses' => $validated['max_uses'] ?? null,
            'per_user_limit' => $validated['per_user_limit'],
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $request->boolean('status'),
        ]);

        return back()->with('success', 'Coupon created successfully.');
    }

    /**
     * Update an existing coupon.
     */
    public function updateCoupon(Request $request, Coupon $coupon)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($coupon->id)],
            'discount_type' => ['required', 'in:flat,percentage'],
            'discount_value' => ['required', 'numeric', 'min:0'],
            'plan_id' => ['nullable', 'exists:plans,id'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'per_user_limit' => ['required', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $coupon->update([
            'code' => strtoupper(trim($validated['code'])),
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'plan_id' => $validated['plan_id'] ?? null,
            'max_uses' => $validated['max_uses'] ?? null,
            'per_user_limit' => $validated['per_user_limit'],
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $request->boolean('status'),
        ]);

        return back()->with('success', 'Coupon updated successfully.');
    }

    /**
     * Toggle a coupon's status.
     */
    public function toggleCouponStatus(Coupon $coupon)
    {
        $coupon->update(['status' => ! $coupon->status]);

        return back()->with('success', 'Coupon status updated.');
    }

    /**
     * Delete a coupon.
     */
    public function destroyCoupon(Coupon $coupon)
    {
        $coupon->delete();

        return back()->with('success', 'Coupon deleted successfully.');
    }

    /**
     * Display all school subscriptions.
     */
    public function subscriptions()
    {
        $subscriptions = Subscription::with(['user', 'plan'])
            ->latest()
            ->paginate(10);
        $plans = Plan::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.subscriptions.index', compact('subscriptions', 'plans'));
    }

    /**
     * Update a school subscription.
     */
    public function updateSubscription(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'plan_id' => 'required|integer|exists:plans,id',
            'student_range' => 'nullable|string|max:255',
            'monthly_fee' => 'required|numeric|min:0',
            'setup_charge' => 'required|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'status' => 'required|in:active,expired,cancelled',
        ]);

        $subscription->update($validated);

        return back()->with('success', 'Subscription updated successfully.');
    }

    /**
     * Delete a school subscription.
     */
    public function destroySubscription(Subscription $subscription)
    {
        $subscription->delete();

        return back()->with('success', 'Subscription deleted successfully.');
    }

    /**
     * Display all school SMS configurations (excluding admin).
     */
    public function schoolSmsSettings()
    {
        $smsSettings = SmsSetting::with('user')
            ->whereNotNull('user_id')
            ->whereHas('user', fn ($q) => $q->where('role', '!=', 'admin'))
            ->latest()
            ->paginate(10);

        $schools = User::with('institution')
            ->where('role', 'school')
            ->get()
            ->sortBy(fn ($u) => strtolower($u->institution?->name ?? $u->name))
            ->values();

        return view('admin.school-sms.index', compact('smsSettings', 'schools'));
    }

    /**
     * Store a new school SMS configuration.
     */
    public function storeSchoolSms(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'base_url' => 'required|url|max:255',
            'api_token' => 'required|string|max:255',
            'sid' => 'required|string|max:100',
        ]);

        SmsSetting::updateOrCreate(
            ['user_id' => $validated['user_id']],
            [
                'base_url' => $validated['base_url'],
                'api_token' => $validated['api_token'],
                'sid' => $validated['sid'],
                'is_active' => $request->boolean('is_active', true),
            ]
        );

        return back()->with('success', 'School SMS configuration saved successfully.');
    }

    /**
     * Update an existing school SMS configuration.
     */
    public function updateSchoolSms(Request $request, SmsSetting $smsSetting)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'base_url' => 'required|url|max:255',
            'api_token' => 'required|string|max:255',
            'sid' => 'required|string|max:100',
        ]);

        $smsSetting->update([
            'user_id' => $validated['user_id'],
            'base_url' => $validated['base_url'],
            'api_token' => $validated['api_token'],
            'sid' => $validated['sid'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'School SMS configuration updated successfully.');
    }

    /**
     * Toggle school SMS configuration status.
     */
    public function toggleSchoolSmsStatus(SmsSetting $smsSetting)
    {
        $smsSetting->update(['is_active' => ! $smsSetting->is_active]);

        return back()->with('success', 'SMS configuration status updated.');
    }

    /**
     * Delete a school SMS configuration.
     */
    public function destroySchoolSms(SmsSetting $smsSetting)
    {
        $smsSetting->delete();

        return back()->with('success', 'School SMS configuration deleted successfully.');
    }

    /**
     * Display all institute DGEPay configurations (excluding admin).
     */
    public function instituteDgepaySettings()
    {
        $dgepaySettings = DgePaySetting::with('user.institution')
            ->whereNotNull('user_id')
            ->whereHas('user', fn ($q) => $q->where('role', '!=', 'admin'))
            ->latest()
            ->paginate(10);

        $schools = User::with('institution')
            ->where('role', 'school')
            ->get()
            ->sortBy(fn ($u) => strtolower($u->institution?->name ?? $u->name))
            ->values();

        return view('admin.institute-dgepay.index', compact('dgepaySettings', 'schools'));
    }

    /**
     * Store a new institute DGEPay configuration.
     */
    public function storeInstituteDgepay(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'base_url' => 'required|url|max:255',
            'client_id' => 'required|string|max:255',
            'client_secret_key' => 'required|string|max:255',
            'client_api_key' => 'required|string|max:255',
        ]);

        DgePaySetting::updateOrCreate(
            ['user_id' => $validated['user_id']],
            [
                'base_url' => $validated['base_url'],
                'client_id' => $validated['client_id'],
                'client_secret_key' => $validated['client_secret_key'],
                'client_api_key' => $validated['client_api_key'],
            ]
        );

        return back()->with('success', 'Institute DGEPay configuration saved successfully.');
    }

    /**
     * Update an existing institute DGEPay configuration.
     */
    public function updateInstituteDgepay(Request $request, DgePaySetting $dgePaySetting)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'base_url' => 'required|url|max:255',
            'client_id' => 'required|string|max:255',
            'client_secret_key' => 'required|string|max:255',
            'client_api_key' => 'required|string|max:255',
        ]);

        $dgePaySetting->update($validated);

        return back()->with('success', 'Institute DGEPay configuration updated successfully.');
    }

    /**
     * Delete an institute DGEPay configuration.
     */
    public function destroyInstituteDgepay(DgePaySetting $dgePaySetting)
    {
        $dgePaySetting->delete();

        return back()->with('success', 'Institute DGEPay configuration deleted successfully.');
    }
}
