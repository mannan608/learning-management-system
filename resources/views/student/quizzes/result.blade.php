@extends('student.layouts.app')

@section('content')
    <div class="min-h-screen bg-slate-50/80 px-4 py-10">
        <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-xs">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl {{ $attempt->passed ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                <iconify-icon icon="{{ $attempt->passed ? 'lucide:circle-check' : 'lucide:clipboard-check' }}" class="text-3xl"></iconify-icon>
            </div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#1968b2]">Quiz result</p>
            <h1 class="mt-2 text-2xl font-bold text-[#182F5A]">{{ $attempt->quiz->title }}</h1>
            <p class="mt-3 text-4xl font-bold tabular-nums text-[#182F5A]">{{ number_format((float) $attempt->percentage, 1) }}%</p>
            <p class="mt-2 text-sm text-slate-500">{{ $attempt->passed ? 'Passed' : 'Not passed yet' }} · Attempt {{ $attempt->attempt_number }}</p>
            <p class="mt-1 text-sm text-slate-500">Score: {{ $attempt->score }} / {{ $attempt->total_points }} · Pass mark: {{ $attempt->quiz->passing_score }}%</p>

            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('student.quizzes.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back to quizzes</a>
                @if (! $attempt->quiz->max_attempts || $attempt->quiz->attempts()->where('user_id', auth()->id())->where('status', 'completed')->count() < $attempt->quiz->max_attempts)
                    <a href="{{ route('student.quizzes.attempt', $attempt->quiz) }}" class="rounded-xl bg-[#1968b2] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#155b9d]">Retake quiz</a>
                @endif
            </div>
        </div>
    </div>
@endsection
