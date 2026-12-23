<?php

namespace App\Services;

use App\Models\Course\CourseSlot;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CourseSlotService
{
    public function paginate(Request $request): LengthAwarePaginator
    {
        $query = CourseSlot::query()
            ->with(['course', 'trainingCenter', 'slotTeachers.teacher']);

        if (! $request->user()->hasAnyRole(['admin', 'super-admin'])) {
            $query->where('created_by', $request->user()->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        return $query->latest()->paginate($request->integer('per_page', 15))->withQueryString();
    }

    public function create(array $data): CourseSlot
    {
        return DB::transaction(function () use ($data): CourseSlot {
            $this->validateBookingWindow($data);
            $this->validateTrainers($data['teacher_ids'] ?? []);

            $slot = CourseSlot::create([
                'course_id' => $data['course_id'],
                'training_center_id' => $data['training_center_id'],
                'title' => $data['title'] ?? null,
                'training_date' => $data['training_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'capacity' => (int) $data['capacity'],
                'available_seats' => (int) $data['capacity'],
                'price' => $data['price'],
                'booking_open_at' => $data['booking_open_at'] ?? null,
                'booking_close_at' => $data['booking_close_at'] ?? null,
                'status' => $data['status'] ?? 'active',
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $slot->teachers()->sync($data['teacher_ids'] ?? []);

            return $slot->load(['course', 'trainingCenter', 'slotTeachers.teacher']);
        });
    }

    public function update(CourseSlot $slot, array $data): CourseSlot
    {
        return DB::transaction(function () use ($slot, $data): CourseSlot {
            $bookingOpen = $data['booking_open_at'] ?? $slot->booking_open_at;
            $bookingClose = $data['booking_close_at'] ?? $slot->booking_close_at;
            $this->validateBookingWindow([
                'booking_open_at' => $bookingOpen,
                'booking_close_at' => $bookingClose,
            ]);

            if (array_key_exists('teacher_ids', $data)) {
                $this->validateTrainers($data['teacher_ids']);
            }

            $capacity = (int) ($data['capacity'] ?? $slot->capacity);
            $bookedSeats = (int) $slot->enrollments()
                ->whereIn('status', ['pending', 'approved', 'confirmed'])
                ->sum('seats');

            if ($capacity < $bookedSeats) {
                throw ValidationException::withMessages([
                    'capacity' => "Capacity cannot be lower than the {$bookedSeats} seat(s) already booked.",
                ]);
            }

            $data['available_seats'] = $capacity - $bookedSeats;

            $slot->fill($data);

            if ($slot->isDirty()) {
                $slot->save();
            }

            if (array_key_exists('teacher_ids', $data)) {
                $slot->teachers()->sync($data['teacher_ids']);
            }

            return $slot->load(['course', 'trainingCenter', 'slotTeachers.teacher']);
        });
    }

    public function delete(CourseSlot $slot): bool
    {
        return DB::transaction(function () use ($slot): bool {
            $slot->teachers()->detach();

            return $slot->delete();
        });
    }

    private function validateBookingWindow(array $data): void
    {
        if (! empty($data['booking_open_at']) && ! empty($data['booking_close_at'])
            && $data['booking_close_at'] <= $data['booking_open_at']) {
            throw ValidationException::withMessages([
                'booking_close_at' => 'Booking close time must be after the booking open time.',
            ]);
        }
    }

    private function validateTrainers(array $teacherIds): void
    {
        if (empty($teacherIds)) {
            return;
        }

        $validCount = User::query()
            ->whereHas('roles', fn ($q) => $q->where('name', 'trainer'))
            ->whereIn('id', $teacherIds)
            ->count();

        if ($validCount !== count(array_unique($teacherIds))) {
            throw ValidationException::withMessages([
                'teacher_ids' => 'All selected teachers must have the trainer role.',
            ]);
        }
    }
}
