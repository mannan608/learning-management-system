<?php

namespace App\Services;

use App\Models\Course\Course;
use App\Models\Course\CourseSlot;
use App\Models\Enrollment\Enrollment;
use App\Models\Invoice\Receipt;
use App\Models\Payment\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class CourseEnrollmentCheckoutService
{
    public function checkout(array $data, ?User $existingUser = null): Enrollment
    {
        return DB::transaction(function () use ($data, $existingUser): Enrollment {
            $quantity = max(1, (int) ($data['seats'] ?? 1));

            $course = Course::query()->findOrFail($data['course_id']);

            $slot = CourseSlot::query()
                ->whereKey($data['slot_id'])
                ->where('course_id', $course->id)
                ->firstOrFail();

            abort_unless($course->status === 'active' && (bool) $course->is_enrollment_open, 422, 'Course enrollment is closed.');
            abort_unless($slot->status === 'active', 422, 'This slot is not active.');
            abort_if($slot->training_date && $slot->training_date->isBefore(today()), 422, 'This slot date has passed.');

            $now = now();
            abort_if($slot->booking_open_at && $now->lt($slot->booking_open_at), 422, 'Booking for this slot has not opened yet.');
            abort_if($slot->booking_close_at && $now->gt($slot->booking_close_at), 422, 'Booking for this slot has closed.');

            $user = $this->resolveUser($data, $existingUser);
            $student = Student::firstOrCreate(['user_id' => $user->id]);

            if (empty($student->first_name)) {
                $student->first_name = $data['first_name'];
            }
            if (empty($student->last_name)) {
                $student->last_name = $data['last_name'];
            }

            if (empty($student->student_id)) {
                $student->student_id = 'STU-' . str_pad(
                    (string) $student->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                );
            }

            if (! $student->date_of_birth && ! empty($data['date_of_birth'])) {
                $student->date_of_birth = $data['date_of_birth'];
            }
            if (! $student->usi && ! empty($data['usi'])) {
                $student->usi = $data['usi'];
            }
            if ($student->isDirty()) {
                $student->save();
            }

            $alreadyEnrolled = $student->enrollments()
                ->where('course_slot_id', $slot->id)
                ->whereIn('status', ['pending', 'approved', 'confirmed'])
                ->exists();

            abort_if($alreadyEnrolled, 409, 'You are already enrolled in this slot.');

            $reserved = CourseSlot::query()
                ->whereKey($slot->id)
                ->where('status', 'active')
                ->where('available_seats', '>=', $quantity)
                ->decrement('available_seats', $quantity);

            abort_unless($reserved === 1, 409, 'Not enough seats available in this slot.');

            $unitPrice = (float) ($slot->price ?? $course->sale_price ?? $course->price ?? 0);
            $lineTotal = round($unitPrice * $quantity, 2);

            $enrollment = Enrollment::create([
                'student_id' => $student->id,
                'course_slot_id' => $slot->id,
                'seats' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'reference' => $this->generateReference('ENRI'),
                'status' => 'pending',
                'enrolled_at' => $now,
            ]);

            Payment::create([
                'enrollment_id' => $enrollment->id,
                'student_id' => $student->id,
                'amount' => $lineTotal,
                'currency' => 'AUD',
                'payment_method' => $data['payment_method'] ?? null,
                'status' => 'pending',
                'notes' => collect([
                    filled($data['voucher_code'] ?? null) ? 'Voucher code: ' . $data['voucher_code'] : null,
                    filled($data['purchase_order_ref'] ?? null) ? 'Purchase order: ' . $data['purchase_order_ref'] : null,
                ])->filter()->implode("\n") ?: null,
            ]);

            Receipt::create([
                'receipt_number' => $this->generateReference('RCP'),
                'student_id' => $student->id,
                'enrollment_id' => $enrollment->id,
                'amount' => $lineTotal,
                'payment_status' => 'pending',
                'issued_at' => $now,
            ]);

            $student->courses()->syncWithoutDetaching([$course->id]);

            return $enrollment->load([
                'student.user',
                'courseSlot.course',
                'courseSlot.trainingCenter',
                'payments',
                'receipt',
            ]);
        });
    }

    private function resolveUser(array $data, ?User $existingUser): User
    {
        if ($existingUser) {
            return $existingUser;
        }

        $existing = User::query()->where('email', $data['email'])->first();
        if ($existing) {
            return $existing;
        }

        $guard = config('rbac.default_guard', 'web');
        $studentRole = Role::firstOrCreate([
            'name' => 'student',
            'guard_name' => $guard,
        ]);

        $user = User::create([
            'name' => trim($data['first_name'] . ' ' . $data['last_name']),
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'status' => 'active',
            'primary_role_id' => $studentRole->id,
            'password' => Hash::make('12345678'),

        ]);

        $user->assignRole($studentRole);

        return $user;
    }

    private function generateReference(string $prefix): string
    {
        do {
            $reference = $prefix . '-' . strtoupper(Str::random(10));
        } while (
            DB::table('enrollments')->where('reference', $reference)->exists()
            || DB::table('receipts')->where('receipt_number', $reference)->exists()
        );

        return $reference;
    }
}
