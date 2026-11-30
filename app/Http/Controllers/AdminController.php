<?php

namespace App\Http\Controllers;

use App\Models\DgePaySetting;
use App\Models\EmailSetting;
use App\Models\GeneralSetting;
use App\Models\SmsSetting;
use Illuminate\Http\Request;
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
                'environment' => $setting?->environment ?? 'sandbox',
                'merchant_name' => $setting?->merchant_name ?? '',
                'onboarded_number' => $setting?->onboarded_number ?? '',
                'pin' => $setting?->pin ?? '',
                'merchant_panel_url' => $setting?->merchant_panel_url ?? '',
                'client_id' => $setting?->client_id ?? '',
                'client_secret_key' => $setting?->client_secret_key ?? '',
                'client_api_key' => $setting?->client_api_key ?? '',
                'base_url' => $setting?->base_url ?? '',
            ],
        ]);
    }

    /**
     * Update DGEPay settings in the database.
     */
    public function updateDgepaySettings(Request $request)
    {
        $validated = $request->validate([
            'environment' => ['required', 'string', 'in:sandbox,live'],
            'merchant_name' => ['required', 'string', 'max:255'],
            'onboarded_number' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'pin' => ['required', 'string', 'max:20'],
            'merchant_panel_url' => ['nullable', 'url', 'max:255'],
            'client_id' => ['required', 'string', 'max:255'],
            'client_secret_key' => ['required', 'string', 'max:255'],
            'client_api_key' => ['required', 'string', 'max:255'],
            'base_url' => ['required', 'url', 'max:255'],
        ], [
            'onboarded_number.regex' => 'Please enter a valid 11-digit Bangladeshi phone number (e.g. 01618121655).',
        ]);

        DgePaySetting::updateOrCreate(
            ['id' => 1],
            [
                'environment' => $validated['environment'],
                'merchant_name' => $validated['merchant_name'],
                'onboarded_number' => $validated['onboarded_number'],
                'pin' => $validated['pin'],
                'merchant_panel_url' => $validated['merchant_panel_url'] ?? '',
                'client_id' => $validated['client_id'],
                'client_secret_key' => $validated['client_secret_key'],
                'client_api_key' => $validated['client_api_key'],
                'base_url' => rtrim($validated['base_url'], '/'),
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
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'mimes:jpg,jpeg,png,webp,ico,jfif', 'max:1024'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'meta_keywords' => ['nullable', 'string', 'max:1000'],
        ]);

        $setting = GeneralSetting::first();
        $data = [
            'site_title' => $validated['site_title'],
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
}
