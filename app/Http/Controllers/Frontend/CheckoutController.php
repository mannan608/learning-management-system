<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use App\Models\Course\CourseSlot;
use Illuminate\Http\Request;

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

     return view('frontend.pages.checkout.index', compact('course', 'slot', 'coursePrice', 'slotLabel'));
   }

   public function checkout(){

   }
    public function success(){
     return view('frontend.pages.checkout.success');
   }
}
