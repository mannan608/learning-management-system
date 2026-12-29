@extends('backend.layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Student details</h1>
                <p class="mt-1 text-sm text-gray-500">Account and profile information</p>
            </div>
            @can('student.edit')
                <a href="{{ role_route('role.students.edit', ['student' => $student]) }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">Edit student</a>
            @endcan
        </div>
        <dl class="grid gap-4 rounded-xl border border-gray-200 bg-white p-6 sm:grid-cols-2 dark:border-gray-800 dark:bg-gray-900">
            @foreach ([
                'Name' => $student->user?->name,
                'Student ID' => $student->student_id,
                'Email' => $student->user?->email,
                'Phone' => $student->user?->phone,
                'Date of birth' => $student->date_of_birth?->format('Y-m-d'),
                'USI' => $student->usi,
                'Gender' => $student->gender,
                'Alternate email' => $student->alternate_email,
                'City' => $student->residential_city,
                'State' => $student->residential_state,
                'Postcode' => $student->residential_post_code,
                'Country' => $student->residential_country,
            ] as $label => $value)
                <div><dt class="text-xs font-medium uppercase text-gray-500">{{ $label }}</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $value ?: '—' }}</dd></div>
            @endforeach
        </dl>
        <a href="{{ role_route('role.students.index') }}" class="text-sm text-brand-600 hover:underline">Back to students</a>
    </div>
@endsection
