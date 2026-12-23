@php
    $isEdit = isset($trainer) && $trainer->exists;
    $selectedCourses = old('course_ids', $isEdit ? $trainer->teachingCourses->pluck('id')->all() : []);
@endphp

<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $isEdit ? 'Edit Trainer' : 'Create Trainer' }}</h1>
        <a href="{{ role_route('role.trainers.index') }}"
            class="rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">Back</a>
    </div>

    <form method="POST"
        action="{{ $isEdit ? role_route('role.trainers.update', ['trainer' => $trainer]) : role_route('role.trainers.store') }}"
        class="space-y-5 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-form.input-text name="name" label="Full Name" :value="old('name', $trainer->name ?? '')" required />
            <x-form.input-text name="email" type="email" label="Email" :value="old('email', $trainer->email ?? '')" required />
            <x-form.input-text name="phone" label="Phone" :value="old('phone', $trainer->phone ?? '')" />
            <x-form.select-input name="status" label="Status"
                :value="old('status', $trainer->status ?? 'active')"
                :options="['active' => 'Active', 'inactive' => 'Inactive', 'suspended' => 'Suspended']" />
            <x-form.input-text name="password" type="password" label="Password" :required="! $isEdit" autocomplete="new-password" />
            <x-form.input-text name="password_confirmation" type="password" label="Confirm Password" :required="! $isEdit" autocomplete="new-password" />
        </div>

        <x-form.multi-select
            name="course_ids[]"
            label="Assign Courses"
            :options="$courses"
            :selected="$selectedCourses"
            placeholder="Select courses..."
        />

        <div class="flex justify-end gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">
            <a href="{{ role_route('role.trainers.index') }}"
                class="rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-700 dark:border-gray-700 dark:text-gray-300">Cancel</a>
            <button type="submit"
                class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                {{ $isEdit ? 'Update Trainer' : 'Create Trainer' }}
            </button>
        </div>
    </form>
</div>
