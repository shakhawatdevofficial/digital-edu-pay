<?php

namespace App\Console\Commands;

use App\Mail\MonthlyFeeGeneratedMail;
use App\Models\Institution;
use App\Models\ParentNotification;
use App\Models\Student;
use App\Models\StudentFee;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class GenerateMonthlyFees extends Command
{
    protected $signature = 'fees:generate-monthly';

    protected $description = 'Automatically generate monthly tuition fees for all active institutions on the 1st of each month and queue parent emails';

    public function handle(): int
    {
        $month = now()->month;
        $year = now()->year;
        $monthName = date('F', mktime(0, 0, 0, $month, 1));

        $institutions = Institution::where('status', true)->get();
        $createdCount = 0;

        foreach ($institutions as $institution) {
            $students = Student::with(['schoolClass', 'studentGroup', 'parents'])
                ->where('institution_id', $institution->id)
                ->get();

            foreach ($students as $student) {
                if (!$student->schoolClass) {
                    continue;
                }

                $exists = StudentFee::where('student_id', $student->id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $baseFee = (float) ($student->schoolClass->monthly_fee ?? 0);
                $discount = 0;
                if ($student->studentGroup) {
                    if ($student->studentGroup->discount_type === 'percentage') {
                        $discount = round($baseFee * ((float) $student->studentGroup->discount_amount / 100), 2);
                    } else {
                        $discount = min((float) $student->studentGroup->discount_amount, $baseFee);
                    }
                }

                $totalAmount = max(0, round($baseFee - $discount, 2));

                $fee = StudentFee::create([
                    'invoice_number' => 'FEE-' . $year . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(6)),
                    'user_id' => $institution->user_id,
                    'institution_id' => $institution->id,
                    'student_id' => $student->id,
                    'school_class_id' => $student->school_class_id,
                    'month' => $month,
                    'year' => $year,
                    'base_fee' => $baseFee,
                    'discount_amount' => $discount,
                    'total_amount' => $totalAmount,
                    'status' => $totalAmount <= 0 ? 'paid' : 'unpaid',
                    'paid_at' => $totalAmount <= 0 ? now() : null,
                ]);

                $fee->load(['student', 'schoolClass']);

                foreach ($student->parents as $parent) {
                    ParentNotification::create([
                        'user_id' => $parent->id,
                        'title' => 'New Monthly Fee Invoice',
                        'message' => "{$monthName} {$year} fee of ৳" . number_format($totalAmount, 0) . " generated for {$student->name}.",
                        'url' => route('parent.fees.index'),
                        'is_read' => false,
                    ]);

                    if (!empty($parent->email)) {
                        $delaySeconds = ($createdCount * 7) + rand(5, 10);
                        Mail::to($parent->email)->later(
                            now()->addSeconds($delaySeconds),
                            (new MonthlyFeeGeneratedMail($parent, $fee))->onQueue('low')
                        );
                    }
                }

                $createdCount++;
            }
        }

        $this->info("Generated {$createdCount} monthly fee invoice(s) for {$monthName} {$year}.");

        return self::SUCCESS;
    }
}
