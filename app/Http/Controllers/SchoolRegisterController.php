<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\Institution;
use App\Models\InstitutionCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SchoolRegisterController extends Controller
{
    /**
     * Show the 2-step school registration form.
     */
    public function showRegistrationForm()
    {
        $categories = InstitutionCategory::where('status', true)->orderBy('name')->get();

        return view('auth.register', compact('categories'));
    }

    /**
     * Handle school registration, log in the school admin, and redirect to school panel.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            // Step 1: Institution Details
            'name' => ['required', 'string', 'max:255'],
            'institution_category_id' => ['required', 'exists:institution_categories,id'],
            'eiin' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],

            // Step 2: Admin Details
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin_phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'password' => ['required', 'string', 'min:8'],
            'admin_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'phone.regex' => 'Official phone must be a valid 11-digit Bangladeshi number (e.g. 017XXXXXXXX).',
            'admin_phone.regex' => 'Admin phone must be a valid 11-digit Bangladeshi number (e.g. 017XXXXXXXX).',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'inst_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/institutions', $filename, 'public');
            $logoPath = 'storage/uploads/institutions/' . $filename;
        }

        $adminPhotoPath = null;
        if ($request->hasFile('admin_photo')) {
            $file = $request->file('admin_photo');
            $filename = 'admin_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/profiles', $filename, 'public');
            $adminPhotoPath = 'storage/uploads/profiles/' . $filename;
        }

        $institution = DB::transaction(function () use ($validated, $logoPath, $adminPhotoPath) {
            $user = User::create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'phone' => $validated['admin_phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'school',
                'is_active' => true,
                'photo' => $adminPhotoPath,
            ]);

            $slug = $this->generateUniqueSlug($validated['name']);

            return Institution::create([
                'user_id' => $user->id,
                'institution_category_id' => $validated['institution_category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'eiin' => $validated['eiin'] ?? null,
                'logo' => $logoPath,
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'address' => $validated['address'],
                'payment_status' => 'pending',
                'status' => true,
            ]);
        });

        Auth::login($institution->user);
        $request->session()->regenerate();

        AdminNotification::create([
            'title' => 'New School Registered',
            'message' => "{$institution->name} registered by {$validated['admin_name']}.",
            'url' => route('admin.institutions.index'),
        ]);

        return redirect()->route('school.dashboard')->with('success', 'Welcome! Your institution has been registered.');
    }

    /**
     * Generate a unique slug for the institution.
     */
    protected function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $count = 1;

        while (Institution::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$count}";
            $count++;
        }

        return $slug;
    }
}
