<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\BannerSetting;
use App\Models\Contact;
use App\Models\DashboardPreview;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\FooterSetting;
use App\Models\HowItWork;
use App\Models\ImpactStat;
use App\Models\InstitutionType;
use App\Models\NavbarItem;
use App\Models\Plan;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {

        $plans = Plan::orderBy('sort_order')->orderBy('id')->get();
        $testimonials = Testimonial::latest()->get();
        $faqs = Faq::orderBy('sort_order')->orderBy('id')->get();
        $institutionTypes = InstitutionType::orderBy('sort_order')->orderBy('id')->get();
        $impactStats = ImpactStat::orderBy('sort_order')->orderBy('id')->get();
        $features = Feature::orderBy('sort_order')->orderBy('id')->get();
        $howItWorks = HowItWork::orderBy('sort_order')->orderBy('id')->get();
        $navbarItems = NavbarItem::orderBy('sort_order')->orderBy('id')->get();
        $banner = BannerSetting::first();
        $dashboardPreview = DashboardPreview::first();
        $footerSetting = FooterSetting::first();

        return view('homepage', compact('plans', 'testimonials', 'faqs', 'institutionTypes', 'impactStats', 'features', 'howItWorks', 'navbarItems', 'banner', 'dashboardPreview', 'footerSetting'));
    }

    /**
     * Store a contact form submission via AJAX.
     */
    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'phone.regex' => 'Please enter a valid 11-digit Bangladeshi phone number (e.g. 017XXXXXXXX).',
        ]);

        Contact::create($validated);

        AdminNotification::create([
            'title' => 'New Contact Message',
            'message' => "{$validated['name']} sent a message: {$validated['subject']}",
            'url' => route('admin.contacts.index'),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you! Your message has been sent successfully.',
        ]);
    }
}
