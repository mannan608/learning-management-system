@extends('backend.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <form action="{{ role_route('role.course-categories.update', ['course_category' => $category->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

            <div class="lg:col-span-8 space-y-6">

                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">

                    <div class="border-b border-gray-100 p-5 dark:border-gray-800">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                            Course Category Information
                        </h2>
                    </div>

                    <div class="p-5 space-y-5">

                        {{-- Name --}}
                        <x-form.input-text name="name" label=" Course Category Name" value="{{ old('name', $category->name) }}"
                            placeholder="Enter  Course Category Name..." />

                    </div>

                </div>
                <button type="submit"
                    class="w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-500">
                    Update Course Category
                </button>

            </div>

        </div>
    </form>
    </div>
@endsection
