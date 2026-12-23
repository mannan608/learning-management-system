<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Payment\Payment;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function dashboard(): View
    {
        $student = auth()->user()->student;

        $enrollments = $student?->enrollments()
            ->with(['courseSlot.course', 'courseSlot.trainingCenter'])
            ->latest()
            ->get() ?? collect();

        return view('student.dashboard.index', compact('enrollments'));
    }

    public function studentPayment(): View
    {
        $student = auth()->user()->student;

        $payments = $student
            ? Payment::query()
                ->with(['enrollment.courseSlot.course'])
                ->where('student_id', $student->id)
                ->latest()
                ->get()
            : collect();

        $pendingPayments = $payments->where('status', 'pending');
        $totalPaid = $payments->where('status', 'paid')->sum('amount');
        $unpaidBalance = $pendingPayments->sum('amount');
        $nextDue = $pendingPayments->sortBy('created_at')->first();

        return view('student.billing.index', compact(
            'payments',
            'pendingPayments',
            'totalPaid',
            'unpaidBalance',
            'nextDue'
        ));
    }
}
