<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentStoreRequest;
use App\Models\Course\Course;
use App\Models\Course\CourseSlot;
use App\Models\Enrollment\Enrollment;
use App\Models\Payment\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class StudentController extends Controller
{
    public function index(Request $request)
{
    abort_unless($request->user()->can('student.list'), 403);

    $students = Student::query()
        ->select([
            'id',
            'user_id',
            'student_id',
            'date_of_birth',
            'usi',
            'gender',
        ])
        ->with([
            'user:id,name,email,phone',

            'enrollments:id,student_id,course_slot_id,seats,unit_price,line_total,reference,status',

            'enrollments.courseSlot:id,course_id,title,training_date,start_time,end_time,training_center_id',

            'enrollments.courseSlot.trainingCenter:id,name',

            'enrollments.courseSlot.course:id,course_category_id,name,code',
        ])
        ->latest()
        ->paginate(20);

        // return $students;


    return view('backend.pages.students.index', compact('students'));
}


    public function create(Request $request): View
    {
        abort_unless($request->user()->can('student.create'), 403);

        return view('backend.pages.students.create', [
            'courses' => Course::query()->where('status', 'active')->orderBy('name')->get(['id', 'name']),
            'slotsByCourse' => $this->slotsByCourse(),
            'selectedCourseId' => old('course_id', ''),
            'selectedSlotId' => old('slot_id', ''),
            'student' => null,
        ]);
    }

    public function show(Request $request, string $role, Student $student): View
    {
        abort_unless($request->user()->can('student.view'), 403);

        return view('backend.pages.students.show', [
            'student' => $student->load(['user', 'enrollments.courseSlot.course']),
        ]);
    }

    public function edit(Request $request, string $role, Student $student): View
    {
        abort_unless($request->user()->can('student.edit'), 403);

        return view('backend.pages.students.edit', [
            'student' => $student->load('user'),
        ]);
    }

    public function destroy(Request $request, string $role, Student $student): RedirectResponse
    {
        abort_unless($request->user()->can('student.delete'), 403);

        DB::transaction(function () use ($student): void {
            $student->user()->delete();
        });

        return redirect()->route('role.students.index', ['role' => $role])->with('success', 'Student deleted successfully.');
    }

    private function slotsByCourse(): array
    {
        return CourseSlot::query()
            ->where('status', 'active')
            ->orderBy('training_date')
            ->get(['id', 'course_id', 'title', 'training_date', 'start_time', 'end_time'])
            ->groupBy('course_id')
            ->map(fn ($slots) => $slots->values())
            ->all();
    }

    public function store(StudentStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $role = Role::firstOrCreate([
                'name' => 'student',
                'guard_name' => config('rbac.default_guard', 'web'),
            ]);

            $user = User::create([
                'name' => trim($data['full_name']),
                'email' => $data['email'],
                'phone' => $data['phone'],
                'status' => 'active',
                'primary_role_id' => $role->id,
                'password' => Hash::make('12345678'),
            ]);
            $user->assignRole($role);

            $nameParts = preg_split('/\s+/', trim($data['full_name']), 2);
            $student = $user->student()->create([
                'first_name' => $nameParts[0] ?? trim($data['full_name']),
                'last_name' => $nameParts[1] ?? '',
                'date_of_birth' => $data['date_of_birth'],
                'usi' => $data['usi'],
                'gender' => $data['gender'],
            ]);
            $student->update([
                'student_id' => 'STU-'.str_pad((string) $student->id, 6, '0', STR_PAD_LEFT),
            ]);

            $slot = CourseSlot::query()
                ->where('course_id', $data['course_id'])
                ->findOrFail($data['slot_id']);
            $amount = $slot->price ?? 0;

            $enrollment = Enrollment::create([
                'student_id' => $student->id,
                'course_slot_id' => $slot->id,
                'seats' => 1,
                'unit_price' => $amount,
                'line_total' => $amount,
                'reference' => 'ENR-'.strtoupper(Str::random(10)),
                'status' => 'pending',
                'enrolled_at' => now(),
            ]);

            Payment::create([
                'enrollment_id' => $enrollment->id,
                'student_id' => $student->id,
                'amount' => $amount,
                'currency' => 'AUD',
                'payment_method' => $data['payment_method'],
                'status' => 'pending',
                'notes' => filled($data['voucher_code'] ?? null)
                    ? 'Voucher code: '.$data['voucher_code']
                    : null,
            ]);

            $student->courses()->sync([$slot->course_id]);
        });

        return redirect()
            ->route('role.students.index', ['role' => $request->route('role')])
            ->with('success', 'Student created successfully.');
    }
}
