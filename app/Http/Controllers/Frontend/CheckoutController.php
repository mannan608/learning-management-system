<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use App\Models\Course\CourseSlot;
use App\Models\Enrollment\Enrollment;
use App\Services\CourseEnrollmentCheckoutService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class CheckoutController extends Controller
{
   public function index(Request $request)
   {
     $validated = $request->validate([
       'course_id' => ['required', 'integer', 'exists:courses,id'],
       'slot_id' => ['required', 'integer', 'exists:course_slots,id'],
     ]);

     $course = Course::query()
       ->where('status', 'active')
       ->findOrFail($validated['course_id']);

     $slot = CourseSlot::query()
       ->with('trainingCenter')
       ->where('course_id', $course->id)
       ->where('status', 'active')
       ->whereDate('training_date', '>=', today())
       ->where('available_seats', '>', 0)
       ->where(fn ($query) => $query->whereNull('booking_open_at')->orWhere('booking_open_at', '<=', now()))
       ->where(fn ($query) => $query->whereNull('booking_close_at')->orWhere('booking_close_at', '>=', now()))
       ->findOrFail($validated['slot_id']);

     $price = $slot->price ?? $course->sale_price ?? $course->price;
     $coursePrice = $price === null || $price === ''
       ? 'Enquire'
       : '$'.preg_replace('/\.00$/', '', number_format((float) $price, 2));
     $slotTime = collect([$slot->start_time, $slot->end_time])
       ->filter()
       ->map(fn ($time) => \Carbon\Carbon::parse($time)->format('g:i A'))
       ->implode(' – ');
     $slotLabel = ($slot->training_date?->format('D, d M Y') ?? 'Date TBA')
       .($slotTime ? ' • '.$slotTime : '');

     $student = $request->user()?->student;
     $isLoggedIn = $request->user() !== null;

     return view('frontend.pages.checkout.index', compact('course', 'slot', 'coursePrice', 'slotLabel', 'student', 'isLoggedIn'));
   }

   public function checkout(Request $request, CourseEnrollmentCheckoutService $checkoutService)
   {
     $isLoggedIn = $request->user() !== null;
     $data = $request->validate([
       'course_id' => ['required', 'integer', 'exists:courses,id'],
       'slot_id' => ['required', 'integer', 'exists:course_slots,id'],
       'first_name' => [$isLoggedIn ? 'nullable' : 'required', 'string', 'max:100'],
       'last_name' => [$isLoggedIn ? 'nullable' : 'required', 'string', 'max:100'],
       'date_of_birth' => [$isLoggedIn ? 'nullable' : 'required', 'date', 'before:today'],
       'email' => [$isLoggedIn ? 'nullable' : 'required', 'email', 'max:255'],
       'email_confirmation' => [$isLoggedIn ? 'nullable' : 'required', 'email', 'same:email'],
       'phone' => [$isLoggedIn ? 'nullable' : 'required', 'string', 'max:30'],
       'usi' => [$isLoggedIn ? 'nullable' : 'required', 'string', 'max:20'],
       'voucher_code' => ['nullable', 'string', 'max:100'],
       'purchase_order_ref' => ['nullable', 'string', 'max:100'],
       'payment_method' => ['required', Rule::in(['bank_transfer', 'cash'])],
       'terms' => ['accepted'],
     ]);

     if ($request->user()) {
       $student = $request->user()->student;
       $nameParts = preg_split('/\s+/', trim((string) $request->user()->name), 2) ?: [];
       $data = array_merge($data, [
         'first_name' => $student?->first_name ?: ($nameParts[0] ?? ''),
         'last_name' => $student?->last_name ?: ($nameParts[1] ?? ''),
         'date_of_birth' => $student?->date_of_birth?->format('Y-m-d'),
         'email' => $request->user()->email,
         'phone' => $request->user()->phone ?? $student?->mobile_phone,
         'usi' => $student?->usi,
       ]);
     }

     try {
       $enrollment = $checkoutService->checkout($data, $request->user());
     } catch (HttpExceptionInterface $exception) {
       return back()
         ->withInput()
         ->withErrors(['checkout' => $exception->getMessage()]);
     }

     return redirect()->route('success')->with('checkout_enrollment_id', $enrollment->id);
   }

    public function success(Request $request)
    {
     $enrollmentId = $request->session()->pull('checkout_enrollment_id');
     abort_unless($enrollmentId, 404);

     $enrollment = Enrollment::query()
       ->with(['student.user', 'courseSlot.course', 'courseSlot.trainingCenter', 'latestPayment', 'receipt'])
       ->findOrFail($enrollmentId);

     return view('frontend.pages.checkout.success', compact('enrollment'));
   }
}
