@extends('backend.layouts.app')

@section('content')
    @php
        // Remove this dummy block once passing real $courses (and optional $assignment) from your controller
        if (!isset($courses)) {
            $courses = collect([
                (object) ['id' => 1, 'name' => 'HLTAID011 – Provide First Aid & CPR'],
                (object) ['id' => 2, 'name' => 'CHC30121 – Certificate III in Early Childhood Education and Care'],
                (object) ['id' => 3, 'name' => 'HLTAID009 – Provide Cardiopulmonary Resuscitation'],
            ]);
        }

        // Toggle between create (null) and edit (object) while previewing
        $assignment = $assignment ?? null;

        $isEdit = isset($assignment) && !empty($assignment?->id);
        $dueDateValue = old(
            'due_date',
            !empty($assignment?->due_date)
                ? (is_string($assignment->due_date)
                    ? \Illuminate\Support\Carbon::parse($assignment->due_date)->format('Y-m-d\TH:i')
                    : $assignment->due_date->format('Y-m-d\TH:i'))
                : '',
        );
        $existingAttachment = $assignment->attachment ?? null;
    @endphp

    <div class="min-h-screen bg-slate-50/80 dark:bg-slate-950" x-data="{
        fileName: '',
        fileSize: '',
        isDragging: false,
        submitting: false,
        removeAttachment: false,
        formatBytes(bytes) {
            if (!bytes) return '';
            const units = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(1024));
            return `${(bytes / Math.pow(1024, i)).toFixed(1)} ${units[i]}`;
        },
        handleFiles(fileList) {
            const file = fileList?.[0];
            if (!file) return;
            this.fileName = file.name;
            this.fileSize = this.formatBytes(file.size);
            this.removeAttachment = false;
        },
        clearFile() {
            this.fileName = '';
            this.fileSize = '';
            if (this.$refs.attachmentInput) {
                this.$refs.attachmentInput.value = '';
            }
        }
    }">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9">

            {{-- Header --}}
            <div class="mb-7 space-y-2">
                <a href="{{ '#'; /* role_route('role.assignments.index') */ }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-[#1968b2] transition-colors">
                    <iconify-icon icon="lucide:arrow-left" class="text-sm"></iconify-icon>
                    <span>Back to Assignments</span>
                </a>

                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                    <div>
                        <div
                            class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#1968b2] mb-1">
                            <iconify-icon icon="{{ $isEdit ? 'lucide:file-pen-line' : 'lucide:file-plus-2' }}"
                                class="text-sm"></iconify-icon>
                            <span>{{ $isEdit ? 'Update Assessment' : 'New Assessment' }}</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-[#182F5A] dark:text-white tracking-tight">
                            {{ $isEdit ? 'Edit Assignment' : 'Create Assignment' }}
                        </h1>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ $isEdit
                                ? 'Update instructions, deadlines, marks, or the attached brief for this assignment.'
                                : 'Create an assignment and choose the course it belongs to.' }}
                        </p>
                    </div>

                    @if ($isEdit)
                        <span
                            class="inline-flex items-center gap-1.5 self-start sm:self-auto px-3 py-1.5 rounded-full text-xs font-semibold bg-sky-50 text-[#1968b2] border border-sky-200/80 tabular-nums">
                            <iconify-icon icon="lucide:hash" class="text-xs"></iconify-icon>
                            <span>ID {{ $assignment->id }}</span>
                        </span>
                    @endif
                </div>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50/90 p-4 shadow-xs">
                    <div class="flex items-start gap-3">
                        <iconify-icon icon="lucide:alert-circle"
                            class="text-lg text-rose-600 shrink-0 mt-0.5"></iconify-icon>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-rose-800">Please fix the following errors:</p>
                            <ul class="mt-1.5 list-disc list-inside text-sm text-rose-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Shared Create / Update Form --}}
            <form method="POST"
                action="{{ '#'; /* $isEdit ? role_route('role.assignments.update', ['assignment' => $assignment]) : role_route('role.assignments.store') */ }}"
                enctype="multipart/form-data" @submit="submitting = true" class="space-y-6">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                {{-- Assignment Information --}}
                <section
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-7">
                    <div class="flex items-center gap-2.5 mb-6">
                        <div
                            class="w-8 h-8 rounded-lg bg-[#182F5A]/5 dark:bg-slate-800 text-[#182F5A] dark:text-sky-400 flex items-center justify-center">
                            <iconify-icon icon="lucide:file-text" class="text-base"></iconify-icon>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold text-[#182F5A] dark:text-white">
                            Assignment Information
                        </h2>
                    </div>

                    <div class="space-y-5">
                        {{-- Course --}}
                        <div>
                            <label for="course_id"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Course <span class="text-rose-600">*</span>
                            </label>
                            <select id="course_id" name="course_id" required
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all">
                                <option value="">Select a course</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" @selected(old('course_id', $assignment->course_id ?? null) == $course->id)>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Title --}}
                        <div>
                            <label for="title"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Assignment Title <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" id="title" name="title"
                                value="{{ old('title', $assignment->title ?? '') }}" required
                                placeholder="e.g. First Aid Risk Assessment"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder:text-slate-400 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all">
                        </div>

                        {{-- Description --}}
                        <div>
                            <label for="description"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Short Description
                            </label>
                            <textarea id="description" name="description" rows="3"
                                placeholder="Brief summary of the assessment shown on assignment cards..."
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder:text-slate-400 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all">{{ old('description', $assignment->description ?? '') }}</textarea>
                        </div>

                        {{-- Instructions --}}
                        <div>
                            <label for="instructions"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Instructions
                            </label>
                            <textarea id="instructions" name="instructions" rows="7"
                                placeholder="Provide step-by-step instructions, evidence criteria, and formatting notes..."
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder:text-slate-400 px-4 py-2.5 text-sm leading-relaxed focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all">{{ old('instructions', $assignment->instructions ?? '') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- Assignment Settings --}}
                <section
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-7">
                    <div class="flex items-center gap-2.5 mb-6">
                        <div class="w-8 h-8 rounded-lg bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center">
                            <iconify-icon icon="lucide:sliders-horizontal" class="text-base"></iconify-icon>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold text-[#182F5A] dark:text-white">
                            Assignment Settings
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        {{-- Due Date --}}
                        <div>
                            <label for="due_date"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Due Date
                            </label>
                            <input type="datetime-local" id="due_date" name="due_date" value="{{ $dueDateValue }}"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2.5 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all">
                        </div>

                        {{-- Total Marks --}}
                        <div>
                            <label for="total_marks"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Total Marks <span class="text-rose-600">*</span>
                            </label>
                            <input type="number" id="total_marks" name="total_marks"
                                value="{{ old('total_marks', $assignment->total_marks ?? 100) }}" min="1" required
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2.5 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all">
                        </div>

                        {{-- Status --}}
                        <div>
                            <label for="status"
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                                Status
                            </label>
                            <select id="status" name="status"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all">
                                <option value="active" @selected(old('status', $assignment->status ?? 'active') === 'active')>
                                    Active
                                </option>
                                <option value="inactive" @selected(old('status', $assignment->status ?? 'active') === 'inactive')>
                                    Inactive
                                </option>
                            </select>
                        </div>
                    </div>
                </section>

                {{-- Attachment --}}
                <section
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-7">
                    <div class="flex items-center gap-2.5 mb-1">
                        <div class="w-8 h-8 rounded-lg bg-[#e4ba70]/20 text-amber-700 flex items-center justify-center">
                            <iconify-icon icon="lucide:paperclip" class="text-base"></iconify-icon>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold text-[#182F5A] dark:text-white">
                            Assignment Attachment
                        </h2>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 pl-[42px] mb-5">
                        Optional. Students can download this brief or template.
                    </p>

                    @if ($existingAttachment)
                        <div x-show="!removeAttachment && !fileName"
                            class="mb-4 flex items-center justify-between gap-4 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/80 dark:border-slate-700 px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <iconify-icon icon="lucide:file-check-2"
                                    class="text-xl text-[#1968b2] shrink-0"></iconify-icon>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Current File
                                    </p>
                                    <p class="text-sm font-semibold text-[#182F5A] dark:text-white truncate">
                                        {{ basename($existingAttachment) }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ asset('storage/' . $existingAttachment) }}" target="_blank"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold text-[#1968b2] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-sky-50 transition-colors">
                                    View
                                </a>
                                <button type="button" @click="removeAttachment = true"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 transition-colors cursor-pointer">
                                    Remove
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="remove_attachment" :value="removeAttachment ? 1 : 0">
                    @endif

                    <div @dragover.prevent="isDragging = true" @dragleave.prevent="isDragging = false"
                        @drop.prevent="isDragging = false; handleFiles($event.dataTransfer.files); $refs.attachmentInput.files = $event.dataTransfer.files"
                        :class="isDragging ? 'border-[#1968b2] bg-sky-50/70' :
                            'border-slate-300 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/40 hover:border-[#1968b2]/60'"
                        class="rounded-2xl border-2 border-dashed p-6 text-center transition-all">

                        <input x-ref="attachmentInput" type="file" id="attachment" name="attachment"
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip" @change="handleFiles($event.target.files)"
                            class="sr-only">

                        <template x-if="!fileName">
                            <div class="space-y-2">
                                <div
                                    class="mx-auto w-11 h-11 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-[#1968b2] flex items-center justify-center shadow-xs">
                                    <iconify-icon icon="lucide:file-up" class="text-xl"></iconify-icon>
                                </div>
                                <div class="text-sm text-slate-600 dark:text-slate-300">
                                    <label for="attachment"
                                        class="font-semibold text-[#1968b2] hover:text-[#155b9d] cursor-pointer">
                                        {{ $existingAttachment ? 'Upload a replacement file' : 'Choose a file' }}
                                    </label>
                                    <span> or drag and drop</span>
                                </div>
                                <p class="text-xs text-slate-400">
                                    PDF, Word, Excel, PowerPoint, or ZIP · Max 20 MB
                                </p>
                            </div>
                        </template>

                        <template x-if="fileName">
                            <div
                                class="flex items-center justify-between gap-4 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 p-3.5 text-left shadow-xs">
                                <div class="flex items-center gap-3 min-w-0">
                                    <iconify-icon icon="lucide:file-check-2"
                                        class="text-xl text-[#70bf47] shrink-0"></iconify-icon>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-[#182F5A] dark:text-white truncate"
                                            x-text="fileName"></p>
                                        <p class="text-xs text-slate-500 tabular-nums" x-text="fileSize"></p>
                                    </div>
                                </div>
                                <button type="button" @click="clearFile()"
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                    aria-label="Clear selected file">
                                    <iconify-icon icon="lucide:x" class="text-base"></iconify-icon>
                                </button>
                            </div>
                        </template>
                    </div>
                </section>

                {{-- Actions --}}
                <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-1">
                    <a href="{{ '#'; /* role_route('role.assignments.index') */ }}"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-50 text-sm font-semibold transition-colors">
                        Cancel
                    </a>

                    <button type="submit" :disabled="submitting"
                        :class="submitting ? 'opacity-75 cursor-not-allowed' :
                            'hover:bg-[#155b9d] active:scale-[0.99] cursor-pointer'"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-[#1968b2] text-white text-sm font-semibold shadow-xs transition-all">
                        <iconify-icon
                            :icon="submitting ? 'lucide:loader-2' : '{{ $isEdit ? 'lucide:save' : 'lucide:plus' }}'"
                            :class="submitting ? 'animate-spin' : ''" class="text-base"></iconify-icon>
                        <span
                            x-text="submitting ? 'Saving...' : '{{ $isEdit ? 'Update Assignment' : 'Create Assignment' }}'"></span>
                    </button>
                </div>
            </form>

        </div>
    </div>
@endsection
