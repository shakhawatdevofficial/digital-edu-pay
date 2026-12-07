<?php

namespace App\Http\Controllers;

use App\Jobs\SendBulkSmsJob;
use App\Models\AdminNotification;
use App\Models\Coupon;
use App\Models\DgePaySetting;
use App\Models\EmailSetting;
use App\Models\GeneralSetting;
use App\Models\Institution;
use App\Models\InstitutionCategory;
use App\Models\ParentNotification;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\SchoolClass;
use App\Models\SmsSetting;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\StudentGroup;
use App\Models\Subscription;
use App\Models\User;
use App\Services\DgePayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SchoolController extends Controller
{
    /**
     * Show the school dashboard.
     */
    public function dashboard(Request $request)
    {
        $schoolId = auth()->id();
        $month = $request->query('month');
        $year = $request->query('year', now()->year);

        $totalStudents = Student::where('user_id', $schoolId)->count();
        $totalParents = User::where('role', 'parent')->where('school_id', $schoolId)->count();
        $totalClasses = SchoolClass::where('user_id', $schoolId)->where('status', true)->count();

        $feeQuery = StudentFee::where('user_id', $schoolId)
            ->when($month, fn ($q) => $q->where('month', $month))
            ->when($year, fn ($q) => $q->where('year', $year));

        $totalCollected = (clone $feeQuery)->where('status', 'paid')->sum('total_amount');
        $totalDue = (clone $feeQuery)->where('status', 'unpaid')->sum('total_amount');

        $activeSubscription = Subscription::with('plan')
            ->where('user_id', $schoolId)
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->latest()
            ->first();

        $recentPayments = (clone $feeQuery)->with(['student', 'schoolClass'])
            ->where('status', 'paid')
            ->latest('paid_at')
            ->take(5)
            ->get();

        $pendingDues = (clone $feeQuery)->with(['student', 'schoolClass'])
            ->where('status', 'unpaid')
            ->latest()
            ->take(5)
            ->get();

        return view('school.dashboard', compact(
            'totalStudents',
            'totalParents',
            'totalClasses',
            'totalCollected',
            'totalDue',
            'activeSubscription',
            'recentPayments',
            'pendingDues',
            'month',
            'year'
        ));
    }

    /**
     * Show comprehensive fee and collection reports for the school.
     */
    public function reports(Request $request)
    {
        $schoolId = auth()->id();
        $month = $request->query('month');
        $year = $request->query('year', now()->year);
        $classId = $request->query('class_id');
        $status = $request->query('status');

        $baseQuery = StudentFee::where('user_id', $schoolId)
            ->when($month, fn ($q) => $q->where('month', $month))
            ->when($year, fn ($q) => $q->where('year', $year))
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId));

        $totalInvoices = (clone $baseQuery)->count();
        $totalCollected = (clone $baseQuery)->where('status', 'paid')->sum('total_amount');
        $totalCash = (clone $baseQuery)
            ->where('status', 'paid')
            ->where('payment_method', 'like', '%Cash%')
            ->sum('total_amount');
        $totalOnline = (clone $baseQuery)
            ->where('status', 'paid')
            ->where(function ($q) {
                $q->whereNull('payment_method')
                    ->orWhere('payment_method', 'not like', '%Cash%');
            })
            ->sum('total_amount');
        $totalDue = (clone $baseQuery)->where('status', 'unpaid')->sum('total_amount');
        $totalDiscount = (clone $baseQuery)->sum('discount_amount');

        $fees = (clone $baseQuery)
            ->with(['student', 'schoolClass', 'paidByParent'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $classes = SchoolClass::where('user_id', $schoolId)->orderBy('name')->get();

        return view('school.reports.index', compact(
            'fees',
            'classes',
            'totalInvoices',
            'totalCollected',
            'totalDue',
            'totalDiscount',
            'month',
            'year',
            'classId',
            'status'
        ));
    }

    /**
     * Show the authenticated school's institution details.
     */
    public function myInstitution()
    {
        $institution = Institution::where('user_id', auth()->id())->first();
        $categories = InstitutionCategory::where('status', true)->orderBy('name')->get();

        return view('school.institution', compact('institution', 'categories'));
    }

    /**
     * Update the authenticated school's institution details.
     */
    public function updateMyInstitution(Request $request)
    {
        $institution = Institution::where('user_id', auth()->id())->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'institution_category_id' => 'nullable|integer|exists:institution_categories,id',
            'eiin' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->storeAs('uploads/institutions', $filename, 'public');
            $validated['logo'] = 'storage/uploads/institutions/'.$filename;
        }

        $institution->update($validated);

        return back()->with('success', 'Institution details updated successfully.');
    }

    /**
     * Display all classes for the authenticated school.
     */
    public function myClasses()
    {
        $classes = SchoolClass::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('school.classes.index', compact('classes'));
    }

    /**
     * Store a new class for the authenticated school.
     */
    public function storeClass(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'nullable|string|max:100',
            'monthly_fee' => 'required|numeric|min:0',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['institution_id'] = Institution::where('user_id', auth()->id())->value('id');
        $validated['status'] = $request->boolean('status', true);

        SchoolClass::create($validated);

        return back()->with('success', 'Class added successfully.');
    }

    /**
     * Update an existing class.
     */
    public function updateClass(Request $request, SchoolClass $schoolClass)
    {
        abort_if((int) $schoolClass->user_id !== (int) auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'nullable|string|max:100',
            'monthly_fee' => 'required|numeric|min:0',
        ]);

        $validated['status'] = $request->boolean('status');
        $schoolClass->update($validated);

        return back()->with('success', 'Class updated successfully.');
    }

    /**
     * Toggle class status.
     */
    public function toggleClassStatus(SchoolClass $schoolClass)
    {
        abort_if((int) $schoolClass->user_id !== (int) auth()->id(), 403);

        $schoolClass->update(['status' => ! $schoolClass->status]);

        return back()->with('success', 'Class status updated.');
    }

    /**
     * Delete a class.
     */
    public function destroyClass(SchoolClass $schoolClass)
    {
        abort_if((int) $schoolClass->user_id !== (int) auth()->id(), 403);

        $schoolClass->delete();

        return back()->with('success', 'Class deleted successfully.');
    }

    /**
     * Display all student groups for the authenticated school.
     */
    public function studentGroups()
    {
        $groups = StudentGroup::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('school.student-groups.index', compact('groups'));
    }

    /**
     * Store a new student group.
     */
    public function storeStudentGroup(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:flat,percentage',
            'discount_amount' => 'required|numeric|min:0',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['institution_id'] = Institution::where('user_id', auth()->id())->value('id');
        StudentGroup::create($validated);

        return back()->with('success', 'Student group added successfully.');
    }

    /**
     * Update an existing student group.
     */
    public function updateStudentGroup(Request $request, StudentGroup $studentGroup)
    {
        abort_if((int) $studentGroup->user_id !== (int) auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:flat,percentage',
            'discount_amount' => 'required|numeric|min:0',
        ]);

        $studentGroup->update($validated);

        return back()->with('success', 'Student group updated successfully.');
    }

    /**
     * Delete a student group.
     */
    public function destroyStudentGroup(StudentGroup $studentGroup)
    {
        abort_if((int) $studentGroup->user_id !== (int) auth()->id(), 403);

        $studentGroup->delete();

        return back()->with('success', 'Student group deleted successfully.');
    }

    /**
     * Display all parents for the authenticated school.
     */
    public function showParent(User $parent)
    {
        abort_if($parent->role !== 'parent' || (int) $parent->school_id !== (int) auth()->id(), 403);

        $parent->load(['students.schoolClass', 'students.studentGroup']);

        return view('school.parents.show', compact('parent'));
    }

    public function parents(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $parents = User::with('students')
            ->where('role', 'parent')
            ->where('school_id', auth()->id())
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('school.parents.index', compact('parents', 'search'));
    }

    /**
     * Store a new parent for the authenticated school.
     */
    public function storeParent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|regex:/^[0-9]{1,11}$/',
            'password' => 'required|string|min:6',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->storeAs('uploads/parents', $filename, 'public');
            $photoPath = 'storage/uploads/parents/'.$filename;
        }

        $parent = new User();
        $parent->school_id = auth()->id();
        $parent->institution_id = Institution::where('user_id', auth()->id())->value('id');
        $parent->name = $validated['name'];
        $parent->email = $validated['email'];
        $parent->phone = $validated['phone'];
        $parent->password = Hash::make($validated['password']);
        $parent->role = 'parent';
        $parent->photo = $photoPath;
        $parent->save();

        $connectedStudents = $parent->students()->with(['school.institution', 'schoolClass'])->get();
        \Illuminate\Support\Facades\Mail::to($parent->email)->queue(
            new \App\Mail\ParentWelcomeMail($parent, $validated['password'], $connectedStudents)
        );

        return back()->with('success', 'Parent added successfully and credentials queued for email.');
    }

    /**
     * Update an existing parent.
     */
    public function updateParent(Request $request, User $parent)
    {
        abort_if($parent->role !== 'parent' || (int) $parent->school_id !== (int) auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($parent->id)],
            'phone' => 'required|string|regex:/^[0-9]{1,11}$/',
            'password' => 'nullable|string|min:6',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->storeAs('uploads/parents', $filename, 'public');
            $parent->photo = 'storage/uploads/parents/'.$filename;
        }

        $parent->name = $validated['name'];
        $parent->email = $validated['email'];
        $parent->phone = $validated['phone'];
        if (! empty($validated['password'])) {
            $parent->password = Hash::make($validated['password']);
        }
        $parent->save();

        return back()->with('success', 'Parent updated successfully.');
    }

    /**
     * Delete a parent.
     */
    public function destroyParent(User $parent)
    {
        abort_if($parent->role !== 'parent' || (int) $parent->school_id !== (int) auth()->id(), 403);

        $parent->delete();

        return back()->with('success', 'Parent deleted successfully.');
    }

    /**
     * Display all students for the authenticated school.
     */
    public function showStudent(Student $student)
    {
        abort_if((int) $student->user_id !== (int) auth()->id(), 403);

        $student->load(['schoolClass', 'studentGroup', 'parents']);

        $feesQuery = StudentFee::where('student_id', $student->id);
        $summary = [
            'total_invoices' => (clone $feesQuery)->count(),
            'total_paid' => (clone $feesQuery)->where('status', 'paid')->sum('total_amount'),
            'total_due' => (clone $feesQuery)->where('status', '!=', 'paid')->sum('total_amount'),
        ];

        $fees = $feesQuery->with(['schoolClass', 'paidByParent'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('school.students.show', compact('student', 'fees', 'summary'));
    }

    public function students(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $classId = $request->query('class_id');
        $groupId = $request->query('group_id');

        $students = Student::with(['schoolClass', 'studentGroup', 'parents'])
            ->where('user_id', auth()->id())
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId))
            ->when($groupId, fn ($q) => $q->where('student_group_id', $groupId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('roll_number', 'like', "%{$search}%")
                        ->orWhereHas('schoolClass', fn ($cq) => $cq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('parents', fn ($pq) => $pq->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $classes = SchoolClass::where('user_id', auth()->id())->where('status', true)->orderBy('name')->get();
        $groups = StudentGroup::where('user_id', auth()->id())->orderBy('name')->get();
        $parents = User::where('role', 'parent')->where('school_id', auth()->id())->orderBy('name')->get();

        return view('school.students.index', compact('students', 'classes', 'groups', 'parents', 'search', 'classId', 'groupId'));
    }

    /**
     * Store a new student (with existing or newly created parent).
     */
    public function storeStudent(Request $request)
    {
        $activeSub = Subscription::where('user_id', auth()->id())
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->latest()
            ->first();

        if ($activeSub && ! empty($activeSub->student_range) && ! str_contains($activeSub->student_range, '+')) {
            if (preg_match_all('/\d+/', $activeSub->student_range, $matches) && ! empty($matches[0])) {
                $maxStudents = max(array_map('intval', $matches[0]));
                $currentCount = Student::where('user_id', auth()->id())->count();
                if ($currentCount >= $maxStudents) {
                    return back()
                        ->withInput()
                        ->with('error', "Student limit reached ({$currentCount}/{$maxStudents}). Please upgrade your subscription plan to add more students.");
                }
            }
        }

        $rules = [
            'name' => 'required|string|max:255',
            'school_class_id' => 'required|integer|exists:school_classes,id',
            'student_group_id' => 'nullable|integer|exists:student_groups,id',
            'roll_number' => 'required|integer|min:1',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'parent_mode' => 'required|in:existing,create',
            'parent_ids' => 'nullable|array',
            'parent_ids.*' => 'integer|exists:users,id',
        ];

        if ($request->input('parent_mode') === 'create') {
            $rules['new_parent_name'] = 'required|string|max:255';
            $rules['new_parent_email'] = 'required|email|max:255|unique:users,email';
            $rules['new_parent_phone'] = 'required|string|regex:/^[0-9]{1,11}$/';
            $rules['new_parent_password'] = 'required|string|min:6';
            $rules['new_parent_photo'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
        }

        $validated = $request->validate($rules);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->storeAs('uploads/students', $filename, 'public');
            $photoPath = 'storage/uploads/students/'.$filename;
        }

        DB::transaction(function () use ($request, $validated, $photoPath) {
            $student = Student::create([
                'user_id' => auth()->id(),
                'institution_id' => Institution::where('user_id', auth()->id())->value('id'),
                'school_class_id' => $validated['school_class_id'],
                'student_group_id' => $validated['student_group_id'] ?? null,
                'name' => $validated['name'],
                'roll_number' => $validated['roll_number'],
                'photo' => $photoPath,
            ]);

            if ($validated['parent_mode'] === 'create') {
                $parentPhoto = null;
                if ($request->hasFile('new_parent_photo')) {
                    $pFile = $request->file('new_parent_photo');
                    $pFilename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $pFile->getClientOriginalName());
                    $pFile->storeAs('uploads/parents', $pFilename, 'public');
                    $parentPhoto = 'storage/uploads/parents/'.$pFilename;
                }

                $newParent = new User();
                $newParent->school_id = auth()->id();
                $newParent->institution_id = Institution::where('user_id', auth()->id())->value('id');
                $newParent->name = $validated['new_parent_name'];
                $newParent->email = $validated['new_parent_email'];
                $newParent->phone = $validated['new_parent_phone'];
                $newParent->password = Hash::make($validated['new_parent_password']);
                $newParent->role = 'parent';
                $newParent->photo = $parentPhoto;
                $newParent->save();

                $student->parents()->sync([$newParent->id]);
                $student->load(['school.institution', 'schoolClass', 'studentGroup']);
                \Illuminate\Support\Facades\Mail::to($newParent->email)->queue(
                    new \App\Mail\StudentConnectedMail($newParent, $student, $validated['new_parent_password'])
                );
            } elseif (! empty($validated['parent_ids'])) {
                $validParentIds = User::where('role', 'parent')
                    ->where('school_id', auth()->id())
                    ->whereIn('id', $validated['parent_ids'])
                    ->pluck('id')
                    ->all();
                $student->parents()->sync($validParentIds);
                $student->load(['school.institution', 'schoolClass', 'studentGroup']);
                foreach (User::whereIn('id', $validParentIds)->get() as $existingParent) {
                    if (!empty($existingParent->email)) {
                        \Illuminate\Support\Facades\Mail::to($existingParent->email)->queue(
                            new \App\Mail\StudentConnectedMail($existingParent, $student)
                        );
                    }
                }
            }
        });

        return back()->with('success', 'Student added successfully.');
    }

    /**
     * Update an existing student.
     */
    public function updateStudent(Request $request, Student $student)
    {
        abort_if((int) $student->user_id !== (int) auth()->id(), 403);

        $rules = [
            'name' => 'required|string|max:255',
            'school_class_id' => 'required|integer|exists:school_classes,id',
            'student_group_id' => 'nullable|integer|exists:student_groups,id',
            'roll_number' => 'required|integer|min:1',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'parent_mode' => 'required|in:existing,create',
            'parent_ids' => 'nullable|array',
            'parent_ids.*' => 'integer|exists:users,id',
        ];

        if ($request->input('parent_mode') === 'create') {
            $rules['new_parent_name'] = 'required|string|max:255';
            $rules['new_parent_email'] = 'required|email|max:255|unique:users,email';
            $rules['new_parent_phone'] = 'required|string|regex:/^[0-9]{1,11}$/';
            $rules['new_parent_password'] = 'required|string|min:6';
            $rules['new_parent_photo'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->storeAs('uploads/students', $filename, 'public');
            $student->photo = 'storage/uploads/students/'.$filename;
        }

        DB::transaction(function () use ($request, $validated, $student) {
            $student->update([
                'school_class_id' => $validated['school_class_id'],
                'student_group_id' => $validated['student_group_id'] ?? null,
                'name' => $validated['name'],
                'roll_number' => $validated['roll_number'],
                'photo' => $student->photo,
            ]);

            if ($validated['parent_mode'] === 'create') {
                $parentPhoto = null;
                if ($request->hasFile('new_parent_photo')) {
                    $pFile = $request->file('new_parent_photo');
                    $pFilename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $pFile->getClientOriginalName());
                    $pFile->storeAs('uploads/parents', $pFilename, 'public');
                    $parentPhoto = 'storage/uploads/parents/'.$pFilename;
                }

                $newParent = new User();
                $newParent->school_id = auth()->id();
                $newParent->institution_id = Institution::where('user_id', auth()->id())->value('id');
                $newParent->name = $validated['new_parent_name'];
                $newParent->email = $validated['new_parent_email'];
                $newParent->phone = $validated['new_parent_phone'];
                $newParent->password = Hash::make($validated['new_parent_password']);
                $newParent->role = 'parent';
                $newParent->photo = $parentPhoto;
                $newParent->save();

                $student->parents()->syncWithoutDetaching([$newParent->id]);
            } else {
                $validParentIds = User::where('role', 'parent')
                    ->where('school_id', auth()->id())
                    ->whereIn('id', $validated['parent_ids'] ?? [])
                    ->pluck('id')
                    ->all();
                $student->parents()->sync($validParentIds);
            }
        });

        return back()->with('success', 'Student updated successfully.');
    }

    /**
     * Delete a student.
     */
    public function destroyStudent(Student $student)
    {
        abort_if((int) $student->user_id !== (int) auth()->id(), 403);

        $student->delete();

        return back()->with('success', 'Student deleted successfully.');
    }

    /**
     * Show school email settings.
     */
    public function emailSettings()
    {
        $setting = EmailSetting::where('user_id', auth()->id())->first();

        return view('school.settings.email', compact('setting'));
    }

    /**
     * Update school email settings.
     */
    public function updateEmailSettings(Request $request)
    {
        $validated = $request->validate([
            'mail_mailer' => 'required|string|max:50',
            'mail_host' => 'required|string|max:255',
            'mail_port' => 'required|integer',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'nullable|string|max:50',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name' => 'required|string|max:255',
        ]);

        EmailSetting::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return back()->with('success', 'Email settings saved successfully.');
    }

    /**
     * Send a test email using the school's SMTP settings.
     */
    public function sendTestEmail(Request $request)
    {
        $request->validate(['test_email' => 'required|email']);
        $setting = EmailSetting::where('user_id', auth()->id())->first();

        if (! $setting || empty($setting->mail_host)) {
            return back()->with('error', 'Please save your SMTP settings first.');
        }

        try {
            config([
                'mail.default' => $setting->mail_mailer ?: 'smtp',
                'mail.mailers.smtp.host' => $setting->mail_host,
                'mail.mailers.smtp.port' => $setting->mail_port,
                'mail.mailers.smtp.username' => $setting->mail_username,
                'mail.mailers.smtp.password' => $setting->mail_password,
                'mail.mailers.smtp.encryption' => $setting->mail_encryption ?: null,
                'mail.from.address' => $setting->mail_from_address,
                'mail.from.name' => $setting->mail_from_name,
            ]);

            Mail::raw('This is a test email from your Digital Edu Pay School Panel.', function ($message) use ($request, $setting) {
                $message->to($request->test_email)
                    ->from($setting->mail_from_address, $setting->mail_from_name)
                    ->subject('Test Email — Digital Edu Pay');
            });

            return back()->with('success', 'Test email sent successfully to '.$request->test_email);
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to send test email: '.$e->getMessage());
        }
    }

    /**
     * Show school SMS settings.
     */
    public function smsSettings()
    {
        $setting = SmsSetting::where('user_id', auth()->id())->first();

        return view('school.settings.sms', compact('setting'));
    }

    /**
     * Update school SMS settings.
     */
    public function updateSmsSettings(Request $request)
    {
        $validated = $request->validate([
            'base_url' => 'required|url|max:255',
            'api_token' => 'required|string|max:255',
            'sid' => 'required|string|max:100',
        ]);

        SmsSetting::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return back()->with('success', 'SMS settings saved successfully.');
    }

    /**
     * Send a test SMS using the school's SMS settings.
     */
    public function sendTestSms(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:500',
        ]);

        $setting = SmsSetting::where('user_id', auth()->id())->first();
        if (! $setting || empty($setting->api_token)) {
            return back()->with('error', 'Please save your SMS settings first.');
        }

        try {
            $response = Http::post(rtrim($setting->base_url, '/').'/api/v3/send-sms', [
                'api_token' => $setting->api_token,
                'sid' => $setting->sid,
                'msisdn' => $request->phone,
                'sms' => $request->message,
                'csms_id' => uniqid('sms_'),
            ]);

            if ($response->successful()) {
                return back()->with('success', 'Test SMS sent successfully.');
            }

            return back()->with('error', 'SMS API returned error: '.$response->body());
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to send test SMS: '.$e->getMessage());
        }
    }

    /**
     * Show school DGePay settings.
     */
    public function dgepaySettings()
    {
        $setting = DgePaySetting::where('user_id', auth()->id())->first();

        return view('school.settings.dgepay', compact('setting'));
    }

    /**
     * Update school DGePay settings.
     */
    public function updateDgepaySettings(Request $request)
    {
        $validated = $request->validate([
            'base_url' => 'required|url|max:255',
            'client_id' => 'required|string|max:255',
            'client_secret_key' => 'required|string|max:255',
            'client_api_key' => 'required|string|max:255',
        ]);

        DgePaySetting::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return back()->with('success', 'DGEPay settings saved successfully.');
    }

    /**
     * Show the Send Message (Bulk SMS) page.
     */
    public function sendMessageIndex(Request $request)
    {
        $smsSetting = SmsSetting::where('user_id', auth()->id())->first();
        $isSmsConfigured = $smsSetting && $smsSetting->is_active && ! empty($smsSetting->api_token);

        $classId = $request->query('class_id');
        $section = $request->query('section');
        $groupId = $request->query('group_id');
        $search = trim((string) $request->query('search', ''));

        $classes = SchoolClass::where('user_id', auth()->id())->where('status', true)->orderBy('name')->get();
        $sections = SchoolClass::where('user_id', auth()->id())->whereNotNull('section')->where('section', '!=', '')->distinct()->pluck('section');
        $groups = StudentGroup::where('user_id', auth()->id())->orderBy('name')->get();

        $parents = User::with(['students.schoolClass', 'students.studentGroup'])
            ->where('role', 'parent')
            ->where('school_id', auth()->id())
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('students', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($classId || $section || $groupId, function ($query) use ($classId, $section, $groupId) {
                $query->whereHas('students', function ($sq) use ($classId, $section, $groupId) {
                    $sq->when($classId, fn ($q) => $q->where('school_class_id', $classId))
                        ->when($groupId, fn ($q) => $q->where('student_group_id', $groupId))
                        ->when($section, fn ($q) => $q->whereHas('schoolClass', fn ($cq) => $cq->where('section', $section)));
                });
            })
            ->orderBy('name')
            ->get();

        return view('school.messages.index', compact(
            'isSmsConfigured',
            'classes',
            'sections',
            'groups',
            'parents',
            'classId',
            'section',
            'groupId',
            'search'
        ));
    }

    /**
     * Dispatch background queue job to send bulk SMS to selected parents.
     */
    public function sendBulkMessage(Request $request)
    {
        $smsSetting = SmsSetting::where('user_id', auth()->id())->first();
        if (! $smsSetting || ! $smsSetting->is_active || empty($smsSetting->api_token)) {
            return back()->with('error', 'SMS API is not configured or currently disabled.');
        }

        $validated = $request->validate([
            'recipient_mode' => 'nullable|in:parents,custom,csv',
            'parent_ids' => 'required_if:recipient_mode,parents|array|min:1',
            'parent_ids.*' => 'integer|exists:users,id',
            'custom_numbers' => 'required_if:recipient_mode,custom|nullable|string',
            'csv_numbers' => 'required_if:recipient_mode,csv|nullable|string',
            'message' => 'required|string|max:1000',
        ]);

        $mode = $validated['recipient_mode'] ?? 'parents';

        if ($mode === 'parents') {
            $phones = User::where('role', 'parent')
                ->where('school_id', auth()->id())
                ->whereIn('id', $validated['parent_ids'] ?? [])
                ->whereNotNull('phone')
                ->pluck('phone')
                ->filter()
                ->unique()
                ->values()
                ->all();
        } else {
            $raw = $mode === 'csv' ? ($validated['csv_numbers'] ?? '') : ($validated['custom_numbers'] ?? '');
            $phones = collect(preg_split('/[\r\n,;\s]+/', $raw, -1, PREG_SPLIT_NO_EMPTY))
                ->map(fn ($p) => trim($p))
                ->filter(fn ($p) => preg_match('/^[0-9+\-]{6,20}$/', $p))
                ->unique()
                ->values()
                ->all();
        }

        if (empty($phones)) {
            return back()->with('error', 'No valid phone numbers found for the selected recipients.');
        }

        SendBulkSmsJob::dispatch(auth()->id(), $phones, $validated['message']);

        return back()->with('success', 'Bulk SMS queued successfully for '.count($phones).' recipient(s)!');
    }

    /**
     * Fetch SMS gateway balance for the authenticated school (called via JS).
     */
    public function smsBalance()
    {
        $setting = SmsSetting::where('user_id', auth()->id())->first();
        if (! $setting || ! $setting->is_active || empty($setting->api_token)) {
            return response()->json(['balance' => 'N/A']);
        }

        try {
            $baseUrl = rtrim($setting->base_url ?: 'https://mobilesms.store', '/');
            $res = Http::timeout(8)->get($baseUrl.'/api/v3/balance', [
                'api_token' => $setting->api_token,
            ]);
            $data = $res->json() ?? [];
            $balance = $data['balance'] ?? $data['data']['balance'] ?? 'N/A';

            return response()->json(['balance' => $balance]);
        } catch (\Throwable $e) {
            return response()->json(['balance' => 'N/A']);
        }
    }

    /**
     * Display monthly student fees and collection summary.
     */
    public function studentFees(Request $request)
    {
        $month = $request->query('month');
        $year = $request->query('year', now()->year);
        $classId = $request->query('class_id');
        $status = $request->query('status');

        $baseQuery = StudentFee::where('user_id', auth()->id())
            ->when($month, fn ($q) => $q->where('month', $month))
            ->when($year, fn ($q) => $q->where('year', $year))
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId));

        $totalCollected = (clone $baseQuery)->where('status', 'paid')->sum('total_amount');
        $totalCash = (clone $baseQuery)
            ->where('status', 'paid')
            ->where('payment_method', 'like', '%Cash%')
            ->sum('total_amount');
        $totalOnline = (clone $baseQuery)
            ->where('status', 'paid')
            ->where(function ($q) {
                $q->whereNull('payment_method')
                    ->orWhere('payment_method', 'not like', '%Cash%');
            })
            ->sum('total_amount');
        $totalDue = (clone $baseQuery)->where('status', 'unpaid')->sum('total_amount');

        $fees = (clone $baseQuery)
            ->with(['student', 'schoolClass', 'paidByParent'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $classes = SchoolClass::where('user_id', auth()->id())->orderBy('name')->get();
        $isDgepayConfigured = DgePaySetting::where('user_id', auth()->id())
            ->whereNotNull('client_id')
            ->where('client_id', '!=', '')
            ->whereNotNull('client_secret_key')
            ->whereNotNull('client_api_key')
            ->exists();

        return view('school.fees.index', compact(
            'fees',
            'classes',
            'totalCollected',
            'totalCash',
            'totalOnline',
            'totalDue',
            'month',
            'year',
            'classId',
            'status',
            'isDgepayConfigured'
        ));
    }

    /**
     * Generate monthly fees for all students of the school (skipping duplicates).
     */
    public function generateStudentFees(Request $request)
    {
        $isDgepayConfigured = DgePaySetting::where('user_id', auth()->id())
            ->whereNotNull('client_id')
            ->where('client_id', '!=', '')
            ->whereNotNull('client_secret_key')
            ->whereNotNull('client_api_key')
            ->exists();

        if (! $isDgepayConfigured) {
            return back()->with('error', 'Your DGEPay is not configured yet. Please contact the administrator.');
        }

        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
        ]);

        $students = Student::with(['schoolClass', 'studentGroup', 'parents'])
            ->where('user_id', auth()->id())
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'No students found to generate fees.');
        }

        $createdCount = 0;
        $institutionId = Institution::where('user_id', auth()->id())->value('id');

        foreach ($students as $student) {
            $exists = StudentFee::where('student_id', $student->id)
                ->where('month', $validated['month'])
                ->where('year', $validated['year'])
                ->exists();

            if ($exists || ! $student->schoolClass) {
                continue;
            }

            $baseFee = (float) $student->schoolClass->monthly_fee;
            $discount = 0;

            if ($student->studentGroup) {
                if ($student->studentGroup->discount_type === 'percentage') {
                    $discount = round(($baseFee * (float) $student->studentGroup->discount_amount) / 100, 2);
                } else {
                    $discount = min((float) $student->studentGroup->discount_amount, $baseFee);
                }
            }

            $totalAmount = max(0, round($baseFee - $discount, 2));

            $fee = StudentFee::create([
                'invoice_number' => 'FEE-'.$validated['year'].str_pad((string) $validated['month'], 2, '0', STR_PAD_LEFT).'-'.strtoupper(Str::random(6)),
                'user_id' => auth()->id(),
                'institution_id' => $institutionId,
                'student_id' => $student->id,
                'school_class_id' => $student->school_class_id,
                'month' => $validated['month'],
                'year' => $validated['year'],
                'base_fee' => $baseFee,
                'discount_amount' => $discount,
                'total_amount' => $totalAmount,
                'status' => $totalAmount <= 0 ? 'paid' : 'unpaid',
                'paid_at' => $totalAmount <= 0 ? now() : null,
            ]);

            $fee->load(['student', 'schoolClass']);
            $monthName = date('F', mktime(0, 0, 0, $validated['month'], 1));
            foreach ($student->parents as $parent) {
                ParentNotification::create([
                    'user_id' => $parent->id,
                    'title' => 'New Monthly Fee Invoice',
                    'message' => "{$monthName} {$validated['year']} fee of ৳".number_format($totalAmount, 0)." generated for {$student->name}.",
                    'url' => route('parent.fees.index'),
                    'is_read' => false,
                ]);

                if (!empty($parent->email)) {
                    $delaySeconds = ($createdCount * 7) + rand(5, 10);
                    \Illuminate\Support\Facades\Mail::to($parent->email)->later(
                        now()->addSeconds($delaySeconds),
                        (new \App\Mail\MonthlyFeeGeneratedMail($parent, $fee))->onQueue('low')
                    );
                }
            }

            $createdCount++;
        }

        return back()->with('success', "Generated {$createdCount} monthly fee invoice(s) successfully.");
    }

    public function receivePartialPayment(Request $request, StudentFee $studentFee)
    {
        abort_if((int) $studentFee->user_id !== (int) auth()->id(), 403);

        $due = max(0, round((float) $studentFee->total_amount - (float) $studentFee->paid_amount, 2));
        if ($due <= 0) {
            return back()->with('error', 'This fee is already fully paid.');
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:' . $due],
            'payment_method' => ['nullable', 'string', 'max:100'],
        ]);

        $newPaid = round((float) $studentFee->paid_amount + (float) $validated['amount'], 2);
        $isFullyPaid = $newPaid >= round((float) $studentFee->total_amount, 2);

        $studentFee->update([
            'paid_amount' => $isFullyPaid ? $studentFee->total_amount : $newPaid,
            'status' => $isFullyPaid ? 'paid' : 'partial',
            'payment_method' => $validated['payment_method'] ?: 'Cash / Partial',
            'paid_at' => now(),
        ]);

        return back()->with('success', $isFullyPaid ? 'Full payment received.' : 'Partial payment received.');
    }

    /**
     * Manually mark a student fee as paid (cash/offline).
     */
    public function markFeePaid(StudentFee $studentFee)
    {
        abort_if((int) $studentFee->user_id !== (int) auth()->id(), 403);

        $studentFee->update([
            'status' => 'paid',
            'payment_method' => 'Cash / Manual',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Fee marked as paid.');
    }

    /**
     * Delete a student fee invoice.
     */
    public function destroyStudentFee(StudentFee $studentFee)
    {
        abort_if((int) $studentFee->user_id !== (int) auth()->id(), 403);

        $studentFee->delete();

        return back()->with('success', 'Fee invoice deleted.');
    }

    /**
     * Show all notifications for the authenticated school.
     */
    public function notifications()
    {
        $notifications = \App\Models\SchoolNotification::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('school.notifications.index', compact('notifications'));
    }

    /**
     * Mark a school notification as read and redirect to its URL.
     */
    public function readNotification(\App\Models\SchoolNotification $notification)
    {
        abort_if((int) $notification->user_id !== (int) auth()->id(), 403);
        $notification->update(['is_read' => true]);

        return redirect($notification->url ?: route('school.notifications.index'));
    }

    /**
     * Mark all school notifications as read.
     */
    public function markAllNotificationsRead()
    {
        \App\Models\SchoolNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * List all paid student fee payments for the school.
     */
    public function feePayments(Request $request)
    {
        $query = \App\Models\StudentFee::with(['student', 'schoolClass'])
            ->where('user_id', auth()->id())
            ->where('status', 'paid')
            ->latest('paid_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('invoice_number', 'like', "%{$s}%")
                  ->orWhere('transaction_id', 'like', "%{$s}%")
                  ->orWhereHas('student', fn ($sq) => $sq->where('name', 'like', "%{$s}%"));
            });
        }
        if ($request->filled('class_id')) {
            $query->where('school_class_id', $request->class_id);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('from')) {
            $query->whereDate('paid_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('paid_at', '<=', $request->to);
        }

        $payments = $query->paginate(20)->withQueryString();
        $classes = SchoolClass::where('user_id', auth()->id())->orderBy('name')->get();

        return view('school.payments.index', compact('payments', 'classes'));
    }

    /**
     * Export filtered school fee payments as Excel-compatible CSV (UTF-8 BOM).
     */
    public function exportFeePayments(Request $request)
    {
        $query = \App\Models\StudentFee::with(['student', 'schoolClass'])
            ->where('user_id', auth()->id())
            ->where('status', 'paid')
            ->latest('paid_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('invoice_number', 'like', "%{$s}%")
                  ->orWhere('transaction_id', 'like', "%{$s}%")
                  ->orWhereHas('student', fn ($sq) => $sq->where('name', 'like', "%{$s}%"));
            });
        }
        if ($request->filled('class_id')) {
            $query->where('school_class_id', $request->class_id);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('from')) {
            $query->whereDate('paid_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('paid_at', '<=', $request->to);
        }

        $payments = $query->get();
        $filename = 'school_fee_payments_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($payments) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Invoice', 'Student', 'Roll', 'Class', 'Month', 'Year', 'Method', 'Transaction ID', 'Net Paid', 'Paid At']);

            foreach ($payments as $pay) {
                fputcsv($handle, [
                    $pay->invoice_number,
                    $pay->student?->name ?? 'N/A',
                    $pay->student?->roll_number ?? '-',
                    $pay->schoolClass?->name ?? '-',
                    date('F', mktime(0, 0, 0, (int) $pay->month, 1)),
                    $pay->year,
                    strtoupper($pay->payment_method ?? 'Online'),
                    $pay->transaction_id ?? '-',
                    $pay->total_amount,
                    $pay->paid_at ? \Carbon\Carbon::parse($pay->paid_at)->format('Y-m-d H:i') : '-',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show printable invoice for a paid student fee.
     */
    public function feePaymentInvoice(\App\Models\StudentFee $fee)
    {
        abort_if((int) $fee->user_id !== (int) auth()->id(), 403);
        $fee->load(['student.studentGroup', 'schoolClass', 'school.institution']);

        return view('school.payments.invoice', compact('fee'));
    }

    /**
     * Export filtered school fee & collection reports as Excel-compatible CSV (UTF-8 BOM).
     */
    public function exportReports(Request $request)
    {
        $query = \App\Models\StudentFee::with(['student', 'schoolClass'])
            ->where('user_id', auth()->id())
            ->latest();

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('class_id')) {
            $query->where('school_class_id', $request->class_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $fees = $query->get();
        $filename = 'school_fee_report_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($fees) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Invoice', 'Student', 'Roll', 'Class', 'Month', 'Year', 'Method', 'Base Fee', 'Discount', 'Net Amount', 'Status']);

            foreach ($fees as $f) {
                fputcsv($handle, [
                    $f->invoice_number,
                    $f->student?->name ?? 'N/A',
                    $f->student?->roll_number ?? '-',
                    $f->schoolClass?->name ?? '-',
                    date('F', mktime(0, 0, 0, (int) $f->month, 1)),
                    $f->year,
                    $f->payment_method ? strtoupper($f->payment_method) : '-',
                    $f->base_fee,
                    $f->discount_amount,
                    $f->total_amount,
                    ucfirst($f->status),
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export school parents as Excel-compatible CSV (UTF-8 BOM).
     */
    public function exportParents()
    {
        $parents = User::where('role', 'parent')
            ->where('school_id', auth()->id())
            ->with('students')
            ->latest()
            ->get();

        $filename = 'school_parents_export_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($parents) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID', 'Parent Name', 'Email', 'Phone', 'Connected Students']);

            foreach ($parents as $p) {
                $studentsText = $p->students->map(fn ($s) => $s->name . ' (Roll: ' . $s->roll_number . ')')->implode(' | ');
                fputcsv($handle, [
                    $p->id,
                    $p->name,
                    $p->email,
                    $p->phone ?? 'N/A',
                    $studentsText ?: 'None',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export filtered school students as Excel-compatible CSV (UTF-8 BOM).
     */
    public function exportStudents(Request $request)
    {
        $query = Student::with(['schoolClass', 'studentGroup', 'parents'])
            ->where('user_id', auth()->id())
            ->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('roll_number', 'like', "%{$s}%");
            });
        }
        if ($request->filled('class_id')) {
            $query->where('school_class_id', $request->class_id);
        }
        if ($request->filled('group_id')) {
            $query->where('student_group_id', $request->group_id);
        }

        $students = $query->get();
        $filename = 'school_students_export_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($students) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID', 'Student Name', 'Roll Number', 'Class', 'Section', 'Group', 'Parents']);

            foreach ($students as $st) {
                $parentsText = $st->parents->map(fn ($p) => $p->name . ' (' . ($p->phone ?? $p->email) . ')')->implode(' | ');
                fputcsv($handle, [
                    $st->id,
                    $st->name,
                    $st->roll_number,
                    $st->schoolClass?->name ?? '-',
                    $st->schoolClass?->section ?? '-',
                    $st->studentGroup?->name ?? 'Regular',
                    $parentsText ?: 'None',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Delete all school notifications.
     */
    public function deleteAllNotifications()
    {
        \App\Models\SchoolNotification::where('user_id', auth()->id())->delete();

        return back()->with('success', 'All notifications deleted.');
    }

    /**
     * Delete a specific school notification.
     */
    public function destroyNotification(\App\Models\SchoolNotification $notification)
    {
        abort_if((int) $notification->user_id !== (int) auth()->id(), 403);
        $notification->delete();

        return back()->with('success', 'Notification deleted.');
    }

    /**
     * Show Cash Fee Collection page.
     */
    public function cashCollection(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $studentId = $request->query('student_id');
        $month = $request->query('month');
        $year = $request->query('year');
        $classId = $request->query('class_id');
        $groupId = $request->query('group_id');
        $status = $request->query('status', 'unpaid');

        $classes = SchoolClass::where('user_id', auth()->id())->orderBy('name')->get();
        $groups = StudentGroup::where('user_id', auth()->id())->orderBy('name')->get();
        $institution = Institution::where('user_id', auth()->id())->first();

        $students = Student::with('schoolClass')
            ->where('user_id', auth()->id())
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId))
            ->when($groupId, fn ($q) => $q->where('student_group_id', $groupId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('roll_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->limit(50)
            ->get();

        $selectedStudent = null;
        $unpaidFees = collect();

        if ($studentId) {
            $selectedStudent = Student::with(['schoolClass', 'studentGroup'])
                ->where('user_id', auth()->id())
                ->find($studentId);

            if ($selectedStudent) {
                $unpaidFees = StudentFee::where('user_id', auth()->id())
                    ->where('student_id', $selectedStudent->id)
                    ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
                    ->when($month, fn ($q) => $q->where('month', $month))
                    ->when($year, fn ($q) => $q->where('year', $year))
                    ->orderBy('year')
                    ->orderBy('month')
                    ->get();
            }
        }

        return view('school.fees.cash-collection', compact(
            'students',
            'selectedStudent',
            'unpaidFees',
            'search',
            'classes',
            'groups',
            'month',
            'year',
            'classId',
            'groupId',
            'status',
            'institution'
        ));
    }

    /**
     * Show dedicated Public Payment Link page for the school.
     */
    public function paymentLink()
    {
        $institution = Institution::where('user_id', auth()->id())->first();

        return view('school.payment-link', compact('institution'));
    }

    /**
     * Collect cash payment for selected unpaid student fees.
     */
    public function collectCashFee(Request $request)
    {
        $validated = $request->validate([
            'fee_ids' => 'required|array|min:1',
            'fee_ids.*' => 'integer|exists:student_fees,id',
        ]);

        $fees = StudentFee::with('student.parents')
            ->where('user_id', auth()->id())
            ->whereIn('id', $validated['fee_ids'])
            ->where('status', 'unpaid')
            ->get();

        if ($fees->isEmpty()) {
            return back()->with('error', 'No valid unpaid fees selected.');
        }

        foreach ($fees as $fee) {
            $fee->update([
                'status' => 'paid',
                'payment_method' => 'Cash',
                'paid_at' => now(),
            ]);

            $monthName = date('F', mktime(0, 0, 0, $fee->month, 1));
            foreach ($fee->student?->parents ?? [] as $parent) {
                ParentNotification::create([
                    'user_id' => $parent->id,
                    'title' => 'Cash Fee Payment Received',
                    'message' => "{$monthName} {$fee->year} fee of ৳".number_format($fee->total_amount, 0)." for {$fee->student->name} was received in Cash.",
                    'url' => route('parent.fees.receipt', $fee),
                    'is_read' => false,
                ]);
            }
        }

        $firstFee = $fees->first();

        return back()->with('success', 'Cash payment collected for '.count($fees).' invoice(s)!')
            ->with('receipt_url', route('school.fees.receipt', $firstFee));
    }

    /**
     * Show printable fee receipt for school.
     */
    public function feeReceipt(StudentFee $studentFee)
    {
        abort_if((int) $studentFee->user_id !== (int) auth()->id(), 403);
        $studentFee->load(['student.studentGroup', 'schoolClass', 'school.institution', 'paidByParent']);
        $generalSetting = GeneralSetting::first();

        return view('parent.fees.receipt', compact('studentFee', 'generalSetting'));
    }

    /**
     * Show all available pricing plans (excluding custom plans).
     */
    public function pricingPlans()
    {
        $hasActiveSubscription = Subscription::where('user_id', auth()->id())
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->exists();

        if ($hasActiveSubscription) {
            return redirect()->route('school.subscriptions');
        }

        $plans = Plan::where('is_custom', false)->orderBy('sort_order')->orderBy('id')->get();

        return view('school.pricing-plans', compact('plans'));
    }

    /**
     * Show the checkout page for the selected plan and student range.
     */
    public function checkout(Request $request)
    {
        $plan = Plan::where('is_custom', false)->findOrFail($request->query('plan_id'));
        $ranges = collect($plan->ranges ?? []);
        $selectedRange = $ranges->firstWhere('label', $request->query('range')) ?? $ranges->first() ?? ['label' => 'N/A', 'price' => 0];
        $billingCycle = $request->query('billing_cycle') === 'yearly' ? 'yearly' : 'monthly';

        $monthlyPrice = $billingCycle === 'yearly'
            ? (int) ($selectedRange['yearly_price'] ?? (($selectedRange['price'] ?? 0) * 12))
            : (int) ($selectedRange['price'] ?? 0);
        $setupCharge = (int) preg_replace('/[^0-9]/', '', (string) $plan->setup_charge);
        $subtotal = $monthlyPrice + $setupCharge;
        $vatPercentage = (float) (GeneralSetting::first()?->vat_percentage ?? 5);
        $vatAmount = (int) round($monthlyPrice * ($vatPercentage / 100));
        $totalPayable = $subtotal + $vatAmount;

        return view('school.checkout', compact(
            'plan',
            'selectedRange',
            'billingCycle',
            'monthlyPrice',
            'setupCharge',
            'vatPercentage',
            'vatAmount',
            'totalPayable'
        ));
    }

    /**
     * Validate and apply a coupon code on checkout.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'plan_id' => 'required|integer|exists:plans,id',
            'total_payable' => 'required|numeric|min:0',
        ]);

        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($request->code))])->first();

        if (!$coupon || !$coupon->status) {
            return response()->json(['message' => 'Invalid or inactive coupon code.'], 422);
        }

        $today = now()->startOfDay();
        if ($coupon->start_date && $today->lt($coupon->start_date->startOfDay())) {
            return response()->json(['message' => 'This coupon is not active yet.'], 422);
        }
        if ($coupon->end_date && $today->gt($coupon->end_date->endOfDay())) {
            return response()->json(['message' => 'This coupon has expired.'], 422);
        }

        if ($coupon->plan_id && (int) $coupon->plan_id !== (int) $request->plan_id) {
            return response()->json(['message' => 'This coupon is not valid for the selected plan.'], 422);
        }

        if ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) {
            return response()->json(['message' => 'This coupon has reached its maximum usage limit.'], 422);
        }

        if ($coupon->per_user_limit !== null) {
            $userUsedCount = Payment::where('user_id', auth()->id())
                ->where('coupon_id', $coupon->id)
                ->where('status', 'paid')
                ->count();

            if ($userUsedCount >= $coupon->per_user_limit) {
                return response()->json(['message' => 'You have already reached the usage limit for this coupon.'], 422);
            }
        }

        $totalPayable = (float) $request->total_payable;
        if ($coupon->discount_type === 'percentage') {
            $discount = round(($totalPayable * $coupon->discount_value) / 100, 2);
        } else {
            $discount = min((float) $coupon->discount_value, $totalPayable);
        }

        $newTotal = max(0, round($totalPayable - $discount, 2));

        return response()->json([
            'message' => 'Coupon applied successfully!',
            'code' => $coupon->code,
            'discount' => $discount,
            'total_payable' => $newTotal,
        ]);
    }

    /**
     * Initiate DGePay payment for the selected plan (all amounts calculated on backend).
     */
    public function initiatePayment(Request $request, DgePayService $dgePayService)
    {
        $dgp = \App\Models\DgePaySetting::first();
        if (! $dgp || empty($dgp->base_url) || empty($dgp->client_id) || empty($dgp->client_secret_key) || empty($dgp->client_api_key)) {
            return back()->with('error', 'Payment gateway is not configured yet. Please contact the administrator.');
        }

        $request->validate([
            'plan_id' => 'required|integer|exists:plans,id',
            'range' => 'nullable|string',
            'billing_cycle' => 'nullable|in:monthly,yearly',
            'coupon_code' => 'nullable|string',
        ]);

        $plan = Plan::where('is_custom', false)->findOrFail($request->plan_id);
        $ranges = collect($plan->ranges ?? []);
        $selectedRange = $ranges->firstWhere('label', $request->range) ?? $ranges->first() ?? ['label' => 'N/A', 'price' => 0];
        $billingCycle = $request->input('billing_cycle') === 'yearly' ? 'yearly' : 'monthly';

        $monthlyPrice = $billingCycle === 'yearly'
            ? (int) ($selectedRange['yearly_price'] ?? (($selectedRange['price'] ?? 0) * 12))
            : (int) ($selectedRange['price'] ?? 0);
        $setupCharge = (int) preg_replace('/[^0-9]/', '', (string) $plan->setup_charge);
        $subtotal = $monthlyPrice + $setupCharge;
        $vatPercentage = (float) (GeneralSetting::first()?->vat_percentage ?? 5);
        $vatAmount = (int) round($monthlyPrice * ($vatPercentage / 100));
        $totalBeforeDiscount = $subtotal + $vatAmount;

        $discount = 0;
        $coupon = null;

        if ($request->filled('coupon_code')) {
            $candidate = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($request->coupon_code))])->first();
            $today = now()->startOfDay();

            $withinPerUserLimit = $candidate && ($candidate->per_user_limit === null || Payment::where('user_id', auth()->id())
                ->where('coupon_id', $candidate->id)
                ->where('status', 'paid')
                ->count() < $candidate->per_user_limit);

            if ($candidate && $candidate->status
                && (! $candidate->start_date || $today->gte($candidate->start_date->startOfDay()))
                && (! $candidate->end_date || $today->lte($candidate->end_date->endOfDay()))
                && (! $candidate->plan_id || (int) $candidate->plan_id === (int) $plan->id)
                && ($candidate->max_uses === null || $candidate->used_count < $candidate->max_uses)
                && $withinPerUserLimit
            ) {
                $coupon = $candidate;
                if ($coupon->discount_type === 'percentage') {
                    $discount = round(($totalBeforeDiscount * $coupon->discount_value) / 100, 2);
                } else {
                    $discount = min((float) $coupon->discount_value, $totalBeforeDiscount);
                }
            }
        }

        $totalPayable = max(0, round($totalBeforeDiscount - $discount, 2));
        $transactionId = 'TXN-'.strtoupper(Str::random(12));
        $invoiceNumber = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));

        $payment = Payment::create([
            'invoice_number' => $invoiceNumber,
            'user_id' => auth()->id(),
            'plan_id' => $plan->id,
            'coupon_id' => $coupon?->id,
            'transaction_id' => $transactionId,
            'student_range' => $selectedRange['label'] ?? 'N/A',
            'billing_cycle' => $billingCycle,
            'subtotal' => $subtotal,
            'vat_amount' => $vatAmount,
            'discount_amount' => $discount,
            'total_amount' => $totalPayable,
            'payment_method' => $totalPayable <= 0 ? 'Coupon (100% Free)' : 'DGePay',
            'status' => 'pending',
        ]);

        if ($totalPayable <= 0) {
            DB::transaction(function () use ($payment, $plan, $monthlyPrice, $setupCharge, $billingCycle) {
                Subscription::where('user_id', $payment->user_id)
                    ->where('status', 'active')
                    ->update(['status' => 'cancelled']);

                $subscription = Subscription::create([
                    'user_id' => $payment->user_id,
                    'plan_id' => $payment->plan_id,
                    'student_range' => $payment->student_range,
                    'billing_cycle' => $billingCycle,
                    'monthly_fee' => $monthlyPrice,
                    'setup_charge' => $setupCharge,
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => $billingCycle === 'yearly' ? now()->addYear() : now()->addMonth(),
                ]);

                $payment->update([
                    'subscription_id' => $subscription->id,
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                Institution::where('user_id', $payment->user_id)->update([
                    'plan_id' => $payment->plan_id,
                ]);

                if ($payment->coupon_id) {
                    Coupon::where('id', $payment->coupon_id)->increment('used_count');
                }

                AdminNotification::create([
                    'type' => 'subscription',
                    'title' => 'New Subscription Activated',
                    'message' => ($payment->user?->name ?? 'A school').' subscribed to '.($plan->name ?? 'a plan').' (100% Free via Coupon).',
                    'url' => route('admin.subscriptions.index'),
                    'is_read' => false,
                ]);
            });

            return redirect()->route('school.subscriptions')->with('success', 'Your '.$plan->name.' subscription activated!');
        }

        $response = $dgePayService->initiatePayment([
            'amount' => $totalPayable,
            'orderId' => $transactionId,
            'redirectUrl' => route('school.payment.callback', ['txn_id' => $transactionId]),
            'description' => 'Subscription: '.$plan->name.' ('.$payment->student_range.')',
            'unique_user_reference' => auth()->user()->email,
            'meta_data' => [
                'custom_field_1' => substr(auth()->user()->name, 0, 50),
                'custom_field_2' => substr(auth()->user()->email, 0, 50),
                'custom_field_3' => 'plan_'.$plan->id,
            ],
        ]);

        if (! ($response['success'] ?? false) || empty($response['payment_url'])) {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => $response,
            ]);

            return back()->with('error', $response['message'] ?? 'Unable to initiate payment with DGePay.');
        }

        return redirect()->away($response['payment_url']);
    }

    /**
     * Handle DGePay payment callback.
     */
    public function paymentCallback(Request $request, DgePayService $dgePayService)
    {
        $txnId = $request->query('txn_id') ?? $request->input('unique_txn_id');

        if (! $txnId) {
            return redirect()->route('school.pricing-plans')->with('error', 'Missing transaction reference.');
        }

        $payment = Payment::where('transaction_id', $txnId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($payment->status === 'paid') {
            return redirect()->route('school.subscriptions')->with('success', 'Your '.($payment->plan?->name ?? 'selected').' subscription activated!');
        }

        $statusResult = $dgePayService->getTransactionStatus($txnId);
        $gatewayStatus = (string) ($statusResult['data']['status_code']
            ?? $statusResult['data']['status']
            ?? $request->input('status_code')
            ?? $request->input('status')
            ?? '');

        if (($statusResult['success'] ?? false) && $gatewayStatus === DgePayService::STATUS_SUCCESS) {
            DB::transaction(function () use ($payment, $statusResult) {
                $plan = $payment->plan;
                $ranges = collect($plan->ranges ?? []);
                $selectedRange = $ranges->firstWhere('label', $payment->student_range) ?? $ranges->first() ?? ['price' => 0];
                $monthlyFee = $payment->billing_cycle === 'yearly'
                    ? (float) ($selectedRange['yearly_price'] ?? (($selectedRange['price'] ?? 0) * 12))
                    : (float) ($selectedRange['price'] ?? 0);
                $setupCharge = (float) preg_replace('/[^0-9]/', '', (string) $plan->setup_charge);

                Subscription::where('user_id', $payment->user_id)
                    ->where('status', 'active')
                    ->update(['status' => 'cancelled']);

                $subscription = Subscription::create([
                    'user_id' => $payment->user_id,
                    'plan_id' => $payment->plan_id,
                    'student_range' => $payment->student_range,
                    'billing_cycle' => $payment->billing_cycle ?? 'monthly',
                    'monthly_fee' => $monthlyFee,
                    'setup_charge' => $setupCharge,
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => ($payment->billing_cycle ?? 'monthly') === 'yearly' ? now()->addYear() : now()->addMonth(),
                ]);

                $channel = $statusResult['data']['payment_method']
                    ?? $statusResult['data']['channel']
                    ?? $statusResult['data']['payment_channel']
                    ?? $request->input('payment_method')
                    ?? null;

                $payment->update([
                    'subscription_id' => $subscription->id,
                    'status' => 'paid',
                    'payment_method' => $channel ? 'DGePay ('.$channel.')' : 'DGePay',
                    'gateway_response' => $statusResult['data'] ?? $statusResult,
                    'paid_at' => now(),
                ]);

                Institution::where('user_id', $payment->user_id)->update([
                    'plan_id' => $payment->plan_id,
                ]);

                if ($payment->coupon_id) {
                    Coupon::where('id', $payment->coupon_id)->increment('used_count');
                }

                AdminNotification::create([
                    'type' => 'subscription',
                    'title' => 'New Subscription Activated',
                    'message' => ($payment->user?->name ?? 'A school').' subscribed to '.($plan->name ?? 'a plan').' (৳'.number_format($payment->total_amount, 0).').',
                    'url' => route('admin.subscriptions.index'),
                    'is_read' => false,
                ]);
            });

            return redirect()->route('school.subscriptions')->with('success', 'Your '.($payment->plan?->name ?? 'selected').' subscription activated!');
        }

        $payment->update([
            'status' => $gatewayStatus === DgePayService::STATUS_CANCELLED ? 'cancelled' : 'failed',
            'gateway_response' => $statusResult['data'] ?? $statusResult,
        ]);

        return redirect()->route('school.payments')->with('error', 'Payment was not completed.');
    }

    /**
     * Show school active subscription details.
     */
    public function subscriptions()
    {
        $subscription = Subscription::with('plan')
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->latest()
            ->first()
            ?? Subscription::with('plan')->where('user_id', auth()->id())->latest()->first();

        $payments = Payment::with(['plan', 'coupon'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('school.subscriptions', compact('subscription', 'payments'));
    }

    /**
     * Show school payments history.
     */
    public function payments()
    {
        $payments = Payment::with(['plan', 'coupon'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('school.payments', compact('payments'));
    }

    /**
     * Show invoice details for a payment.
     */
    public function invoice(Payment $payment)
    {
        abort_if((int) $payment->user_id !== (int) auth()->id(), 403);

        return redirect()->route('invoice.public', $payment->invoice_number);
    }

    /**
     * Show public standalone invoice page (accessible via QR code).
     */
    public function publicInvoice(string $invoice_number)
    {
        $payment = Payment::with(['plan', 'coupon', 'subscription', 'user'])
            ->where('invoice_number', $invoice_number)
            ->firstOrFail();

        $generalSetting = GeneralSetting::first();

        return view('school.invoice', compact('payment', 'generalSetting'));
    }

    /**
     * Show the school admin profile page.
     */
    public function profile()
    {
        return view('school.profile', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Update the school admin's profile.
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
            $file->storeAs('uploads/profiles', $filename, 'public');
            $validated['photo'] = 'storage/uploads/profiles/' . $filename;
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Show the change password page.
     */
    public function password()
    {
        return view('school.change-password');
    }

    /**
     * Update the school admin's password.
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
}
