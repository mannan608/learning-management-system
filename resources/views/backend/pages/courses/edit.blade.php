@extends('backend.layouts.app')

@php
    $oldIncludes = old('includes', $course->includes_cpr ?? []);
    if (!empty($oldIncludes)) {
        $includeRows = collect($oldIncludes)->map(function ($item, $index) {
            return [
                'id' => $index + 1,
                'title' => is_array($item) ? ($item['title'] ?? '') : (string) $item,
            ];
        })->values()->toArray();
    } else {
        $includeRows = [['id' => 1, 'title' => '']];
    }
@endphp

@section('content')
    <form x-data="courseForm()" action="{{ role_route('role.courses.update', ['course' => $course->id]) }}" method="POST"
        enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Top Page Header -->
        <div class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-2xs sm:flex-row sm:items-center dark:border-slate-800 dark:bg-slate-900">
            <div>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                    <span>Courses</span>
                    <span>/</span>
                    <span>Edit Course</span>
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-white">
                        {{ $course->name }}
                    </h1>
                    @if ($course->code)
                        <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-xs font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ $course->code }}
                        </span>
                    @endif
                </div>
                <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                    Update course metadata, pricing, duration, status, and CPR inclusions.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '#' }}"
                    onclick="if (window.history.length > 1 && document.referrer) { event.preventDefault(); window.history.back(); }"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                    <span>Cancel</span>
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100">
                    Update Course
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

            <!-- Left Column: Primary Course Information -->
            <div class="space-y-6 lg:col-span-8">
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                    <div class="border-b border-slate-200 bg-slate-50/70 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                        <h2 class="text-sm font-semibold text-slate-900 dark:text-white">
                            Course Information
                        </h2>
                    </div>

                    <div class="space-y-5 p-5">
                        <x-form.input-text name="name" label="Course Name" value="{{ old('name', $course->name) }}"
                            placeholder="e.g. Provide First Aid (HLTAID011)" />

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-form.input-text name="code" label="Course Code" value="{{ old('code', $course->code) }}"
                                placeholder="e.g. HLTAID011" />

                            <x-form.input-text name="cricos" label="CRICOS No." value="{{ old('cricos', $course->cricos) }}"
                                placeholder="Optional CRICOS code" />
                        </div>

                        <x-form.textarea-input name="description" label="Description" rows="6"
                            placeholder="Provide an overview of learning outcomes, prerequisites, and assessment format..."
                            :value="old('description', $course->description)" />

                        <x-form.file-uploader name="thumbnail" label="Course Thumbnail" accept="image/*"
                            :existing="$course->thumbnail ? asset($course->thumbnail) : null" />
                    </div>
                </div>
            </div>

            <!-- Right Column: Classification, Status & Course Details -->
            <div class="space-y-6 lg:col-span-4">

                <!-- Category & Status -->
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                    <div class="border-b border-slate-200 bg-slate-50/70 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                        <h2 class="text-sm font-semibold text-slate-900 dark:text-white">
                            Classification &amp; Status
                        </h2>
                    </div>

                    <div class="space-y-4 p-5">
                        <x-form.select-input name="course_category_id" label="Category"
                            value="{{ old('course_category_id', $course->course_category_id) }}" :options="$categories" />

                        <x-form.select-input name="status" label="Status"
                            :options="['active' => 'Active', 'inactive' => 'Inactive']"
                            value="{{ old('status', $course->status) }}" />

                        <x-form.select-input name="is_enrollment_open" label="Enrollment"
                            :options="['1' => 'Open', '0' => 'Closed']"
                            value="{{ old('is_enrollment_open', $course->is_enrollment_open ? '1' : '0') }}" />
                    </div>
                </div>

                <!-- Pricing, Duration & CPR Inclusions -->
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                    <div class="border-b border-slate-200 bg-slate-50/70 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                        <h2 class="text-sm font-semibold text-slate-900 dark:text-white">
                            Course Details
                        </h2>
                    </div>

                    <div class="space-y-4 p-5">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                            <x-form.input-text name="price" label="Price" type="number" step="0.01" min="0"
                                value="{{ old('price', $course->price) }}" placeholder="0.00" />

                            <x-form.input-text name="sale_price" label="Sale Price (Optional)" type="number" step="0.01" min="0"
                                value="{{ old('sale_price', $course->sale_price) }}" placeholder="0.00" />

                            <x-form.input-text name="duration" label="Duration"
                                value="{{ old('duration', $course->duration) }}" placeholder="e.g. 3 Hours" />
                        </div>

                        <!-- Includes CPR Toggle -->
                        <div class="rounded-lg border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <label for="includes_cpr"
                                        class="cursor-pointer text-sm font-medium text-slate-800 dark:text-slate-200">
                                        Includes CPR Component
                                    </label>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Attach CPR unit or inclusion items.
                                    </p>
                                </div>

                                <input type="hidden" name="includes_cpr" value="0">
                                <input type="checkbox" name="includes_cpr" id="includes_cpr" value="1"
                                    x-model="includesCpr"
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 text-slate-900 focus:ring-slate-900 dark:border-slate-600 dark:bg-slate-900">
                            </div>

                            <!-- Dynamic CPR Items -->
                            <div x-show="includesCpr" x-transition x-cloak
                                class="mt-4 space-y-3 border-t border-slate-200 pt-4 dark:border-slate-700/80">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                        CPR Inclusion Items
                                    </span>
                                    <span class="text-xs tabular-nums text-slate-500 dark:text-slate-400"
                                        x-text="`${includeRows.length} ${includeRows.length === 1 ? 'item' : 'items'}`">
                                    </span>
                                </div>

                                <div class="space-y-2.5">
                                    <template x-for="(row, index) in includeRows" :key="row.id">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-md border border-slate-200 bg-white text-xs font-medium tabular-nums text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400"
                                                x-text="index + 1">
                                            </span>

                                            <input type="text" :name="`includes[${index}][title]`" x-model="row.title"
                                                placeholder="Enter CPR inclusion title"
                                                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 placeholder-slate-400 outline-none transition focus:border-slate-400 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:placeholder-slate-500">

                                            <button type="button" @click="removeIncludeRow(row.id)"
                                                x-show="includeRows.length > 1"
                                                title="Remove CPR item"
                                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400 dark:hover:border-red-900/60 dark:hover:bg-red-950/40 dark:hover:text-red-400">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </template>
                                </div>

                                <button type="button" @click="addIncludeRow()"
                                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-dashed border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>Add CPR Item</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    function courseForm() {
        return {
            includesCpr: {{ old('includes_cpr', $course->includes_cpr) ? 'true' : 'false' }},
            includeRows: @json($includeRows),
            nextId: {{ count($includeRows) + 1 }},

            init() {
                if (this.includeRows.length > 0) {
                    this.nextId = Math.max(...this.includeRows.map(r => r.id || 0)) + 1;
                }
            },

            addIncludeRow() {
                this.includeRows.push({
                    id: this.nextId++,
                    title: ''
                });
            },

            removeIncludeRow(id) {
                this.includeRows = this.includeRows.filter(row => row.id !== id);
            }
        };
    }
</script>
@endpush