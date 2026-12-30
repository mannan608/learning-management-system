<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course\Course;
use Carbon\Carbon;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    public function index()
    {
        $themes = $this->heroThemes();

        $heroCourses = Course::query()
            ->where('status', 'active')
            ->with([
                // Only slots a customer can actually book right now.
                'slots' => fn ($query) => $query
                    ->where('status', 'active')
                    ->whereDate('training_date', '>=', today())
                    ->where('available_seats', '>', 0)
                    ->where(fn ($q) => $q->whereNull('booking_open_at')->orWhere('booking_open_at', '<=', now()))
                    ->where(fn ($q) => $q->whereNull('booking_close_at')->orWhere('booking_close_at', '>=', now()))
                    ->orderBy('training_date')
                    ->orderBy('start_time'),
                'slots.trainingCenter',
            ])
            ->latest('id')
            ->take(3)
            ->get()
            ->values()
            ->map(fn (Course $course, int $index) => $this->heroCourse($course, $themes[$index % count($themes)]));

        $default = $heroCourses->first(fn (array $course) => $course['slots'] !== []) ?? $heroCourses->first();

        return view('frontend.pages.home.home', [
            'heroCourses' => $heroCourses,
            'heroData' => (object) $heroCourses->mapWithKeys(fn (array $course) => [
                $course['id'] => [
                    ...collect($course)->only([
                        'name', 'price', 'tagline', 'url', 'image', 'includes_cpr', 'centers', 'slots', 'isOpen',
                    ])->all(),
                    ...collect($course['theme'])->only(['badgeBg', 'cardBorder', 'pillBg'])->all(),
                ],
            ])->all(),
            'heroDefaultCourseId' => $default['id'] ?? '',
        ]);
    }

    private function heroCourse(Course $course, array $theme): array
    {
        $slots = $course->slots->map(fn ($slot) => $this->heroSlot($slot))->all();

        return [
            'id' => $course->id,
            'code' => $course->code ?: 'COURSE',
            'name' => $course->name,
            'price' => $this->priceLabel($course->sale_price ?? $course->price),
            'tagline' => $course->description,
            'url' => url('courses/'.$course->slug),
            'image' => $course->thumbnail ? asset($course->thumbnail) : 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=900&q=80',
            'includes_cpr' => array_slice(array_values((array) $course->includes_cpr), 0, 3),
            'hint' => $course->is_enrollment_open ? '✔ Enrolment Open' : 'Enrolment Closed',
            'isOpen' => (bool) $course->is_enrollment_open,
            'centers' => $this->heroCenters($course),
            'slots' => $slots,
            'theme' => $theme,
        ];
    }

    /** Training centres that have at least one bookable slot. */
    private function heroCenters(Course $course): array
    {
        return $course->slots
            ->filter(fn ($slot) => $slot->trainingCenter)
            ->groupBy('training_center_id')
            ->map(fn ($slots) => [
                'id' => $slots->first()->trainingCenter->id,
                'name' => $slots->first()->trainingCenter->name,
                'slotsCount' => $slots->count(),
                'sessions' => $slots->pluck('title')->filter()->unique()->implode(', '),
            ])
            ->values()
            ->all();
    }

    private function heroSlot($slot): array
    {
        $date = $slot->training_date?->format('D, d M Y') ?? 'Date TBA';

        $time = collect([$slot->start_time, $slot->end_time])
            ->filter()
            ->map(fn ($value) => Carbon::parse($value)->format('g:i A'))
            ->implode(' – ');

        return [
            'id' => (string) $slot->id,
            'location' => $slot->trainingCenter?->name ?? 'Training Centre',
            'dateLabel' => $date,
            'timeLabel' => $time,
            'label' => $time ? "{$date} • {$time}" : $date,
            'seats' => (int) $slot->available_seats,
        ];
    }

    private function priceLabel($value): string
    {
        if ($value === null || $value === '') {
            return 'Enquire';
        }

        return '$'.preg_replace('/\.00$/', '', number_format((float) $value, 2));
    }

    private function heroThemes(): array
    {
        $theme = fn (string $c, string $solid, string $text, string $to, string $via, string $badgeText) => [
            'codeBg' => $solid,
            'priceText' => "text-{$c}-700",
            'hintText' => "text-{$c}-700",
            'active' => "border-{$c}-500 bg-gradient-to-br from-{$c}-50 {$to} shadow-lg shadow-{$c}-500/15 ring-2 ring-{$c}-500/30 -translate-y-0.5",
            'inactive' => "border-slate-200/90 bg-white/90 hover:border-{$c}-400 hover:bg-{$c}-50/40",
            'badgeBg' => "bg-{$c}-100 {$badgeText} border-{$c}-200",
            'cardBorder' => "border-{$c}-500 bg-gradient-to-br from-{$c}-50 {$via} to-white shadow-{$c}-500/15",
            'pillBg' => $solid,
        ];

        // Tailwind cannot see interpolated class names, so list them here (safelist):
        // text-emerald-700 text-rose-700 text-amber-700 border-emerald-500 border-rose-500 border-amber-500
        // from-emerald-50 from-rose-50 from-amber-50 shadow-emerald-500/15 shadow-rose-500/15 shadow-amber-500/15
        // ring-emerald-500/30 ring-rose-500/30 ring-amber-500/30 hover:border-emerald-400 hover:border-rose-400
        // hover:border-amber-400 hover:bg-emerald-50/40 hover:bg-rose-50/40 hover:bg-amber-50/40
        // bg-emerald-100 bg-rose-100 bg-amber-100 border-emerald-200 border-rose-200 border-amber-200
        return [
            $theme('emerald', 'bg-emerald-600 text-white', 'emerald', 'to-teal-50', 'via-teal-50/70', 'text-emerald-700'),
            $theme('rose', 'bg-rose-600 text-white', 'rose', 'to-red-50', 'via-red-50/70', 'text-rose-700'),
            $theme('amber', 'bg-amber-500 text-slate-950', 'amber', 'to-orange-50', 'via-orange-50/70', 'text-amber-800'),
        ];
    }
}
