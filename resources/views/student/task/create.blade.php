@extends('student.layouts.app')

@section('content')
    @php
        // Remove this block once passing real $assignment and $submission from your controller
        $course = (object) [
            'id' => 1,
            'code' => 'HLTAID011',
            'name' => 'HLTAID011 – Provide First Aid & CPR',
        ];

        $assignment = (object) [
            'id' => 1,
            'course_id' => 1,
            'course' => $course,
            'title' => 'Practical Scenario Assessment: Workplace Emergency',
            'total_marks' => 100,
            'due_date' => now()->addDays(4)->setTime(23, 59),
        ];

        $submission = (object) [
            'comment' => 'Uploaded the draft incident report and DRSABCD checklist for initial review.',
        ];

        $isOverdue = $assignment->due_date && $assignment->due_date->isPast();
    @endphp

    <div class="min-h-screen bg-slate-50/80"
         x-data="{
            fileName: '',
            fileSize: '',
            isDragging: false,
            submitting: false,
            comment: @js(old('comment', $submission?->comment ?? '')),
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
            },
            clearFile() {
                this.fileName = '';
                this.fileSize = '';
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
            }
         }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

            {{-- Back Link --}}
            <div class="mb-6">
                <a href="{{ '#' /* route('student.tasks.show', ['course' => $assignment->course_id, 'assignment' => $assignment->id]) */ }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-[#1968b2] transition-colors">
                    <iconify-icon icon="lucide:arrow-left" class="text-base"></iconify-icon>
                    <span>Back to Assignment</span>
                </a>
            </div>

            {{-- Header --}}
            <div class="mb-7 space-y-1.5">
                <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#1968b2]">
                    <iconify-icon icon="lucide:book-open" class="text-sm"></iconify-icon>
                    <span>{{ $assignment->course->name }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-[#182F5A] tracking-tight">
                    {{ $submission ? 'Resubmit Assignment' : 'Submit Assignment' }}
                </h1>

                <p class="text-sm sm:text-base text-slate-500">
                    {{ $assignment->title }}
                </p>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50/90 p-4 shadow-xs">
                    <div class="flex items-start gap-3">
                        <iconify-icon icon="lucide:alert-circle" class="text-lg text-rose-600 shrink-0 mt-0.5"></iconify-icon>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-rose-800">Please fix the following before submitting:</p>
                            <ul class="mt-1.5 list-disc list-inside text-sm text-rose-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Session Error --}}
            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/90 px-4 py-3.5 text-sm font-medium text-rose-800 shadow-xs">
                    <iconify-icon icon="lucide:alert-circle" class="text-lg text-rose-600 shrink-0 mt-0.5"></iconify-icon>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Resubmission Notice --}}
            @if ($submission)
                <div class="mb-6 rounded-2xl border border-sky-200/90 bg-sky-50/80 p-4 sm:p-5 shadow-xs">
                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl bg-white border border-sky-200 text-[#1968b2] flex items-center justify-center shrink-0">
                            <iconify-icon icon="lucide:info" class="text-lg"></iconify-icon>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-[#182F5A]">
                                You already submitted this assignment
                            </h3>
                            <p class="mt-0.5 text-sm text-slate-600 leading-relaxed">
                                Submitting again will replace your previous submission file and update your attempt record.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Submission Form --}}
            <form method="POST"
                  action="{{ '#' /* route('student.tasks.store', ['course' => $assignment->course, 'assignment' => $assignment]) */ }}"
                  enctype="multipart/form-data"
                  @submit="submitting = true"
                  class="space-y-6">
                @csrf

                {{-- Assignment Info Summary --}}
                <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                    <div class="flex items-center gap-2.5 mb-5">
                        <div class="w-8 h-8 rounded-lg bg-[#182F5A]/5 text-[#182F5A] flex items-center justify-center">
                            <iconify-icon icon="lucide:clipboard-check" class="text-lg"></iconify-icon>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold text-[#182F5A]">Assignment Information</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/70 px-4 py-3.5 flex items-center gap-3">
                            <iconify-icon icon="lucide:award" class="text-xl text-[#e4ba70] shrink-0"></iconify-icon>
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Marks</p>
                                <p class="mt-0.5 text-sm font-bold text-[#182F5A] tabular-nums">{{ $assignment->total_marks }}</p>
                            </div>
                        </div>

                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/70 px-4 py-3.5 flex items-center gap-3">
                            <iconify-icon icon="lucide:calendar-clock" class="text-xl shrink-0 {{ $isOverdue ? 'text-rose-500' : 'text-[#1968b2]' }}"></iconify-icon>
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Due Date</p>
                                <p class="mt-0.5 text-sm font-bold tabular-nums {{ $isOverdue ? 'text-rose-600' : 'text-[#182F5A]' }}">
                                    @if ($assignment->due_date)
                                        {{ $assignment->due_date->format('d M Y, h:i A') }}
                                    @else
                                        No deadline
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- File Upload Dropzone --}}
                <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                    <div class="flex items-center gap-2.5 mb-1">
                        <div class="w-8 h-8 rounded-lg bg-[#1968b2]/10 text-[#1968b2] flex items-center justify-center">
                            <iconify-icon icon="lucide:upload-cloud" class="text-lg"></iconify-icon>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold text-[#182F5A]">Your Submission</h2>
                    </div>
                    <p class="text-sm text-slate-500 pl-[42px]">
                        Upload your completed assessment evidence for assessor review.
                    </p>

                    <div class="mt-5">
                        <label for="file" class="block text-sm font-semibold text-slate-700 mb-2">
                            Assignment File <span class="text-rose-600">*</span>
                        </label>

                        <div @dragover.prevent="isDragging = true"
                             @dragleave.prevent="isDragging = false"
                             @drop.prevent="isDragging = false; handleFiles($event.dataTransfer.files); $refs.fileInput.files = $event.dataTransfer.files"
                             :class="isDragging ? 'border-[#1968b2] bg-sky-50/70' : 'border-slate-300 bg-slate-50/50 hover:border-[#1968b2]/60 hover:bg-slate-50'"
                             class="relative rounded-2xl border-2 border-dashed p-6 sm:p-8 text-center transition-all">

                            <input x-ref="fileInput"
                                   type="file"
                                   id="file"
                                   name="file"
                                   required
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip"
                                   @change="handleFiles($event.target.files)"
                                   class="sr-only">

                            <template x-if="!fileName">
                                <div class="space-y-2.5">
                                    <div class="mx-auto w-12 h-12 rounded-2xl bg-white border border-slate-200 text-[#1968b2] flex items-center justify-center shadow-xs">
                                        <iconify-icon icon="lucide:file-up" class="text-2xl"></iconify-icon>
                                    </div>
                                    <div class="text-sm text-slate-600">
                                        <label for="file" class="font-semibold text-[#1968b2] hover:text-[#155b9d] cursor-pointer">
                                            Choose a file
                                        </label>
                                        <span> or drag and drop it here</span>
                                    </div>
                                    <p class="text-xs text-slate-400">
                                        PDF, Word, Excel, PowerPoint, or ZIP · Max 20 MB
                                    </p>
                                </div>
                            </template>

                            <template x-if="fileName">
                                <div class="flex items-center justify-between gap-4 bg-white rounded-xl border border-slate-200 p-4 text-left shadow-xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/80 text-[#70bf47] flex items-center justify-center shrink-0">
                                            <iconify-icon icon="lucide:file-check-2" class="text-xl"></iconify-icon>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-[#182F5A] truncate" x-text="fileName"></p>
                                            <p class="text-xs text-slate-500 tabular-nums" x-text="fileSize"></p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <label for="file"
                                               class="px-3 py-1.5 rounded-lg text-xs font-semibold text-[#1968b2] bg-sky-50 hover:bg-sky-100 border border-sky-200/80 cursor-pointer transition-colors">
                                            Replace
                                        </label>
                                        <button type="button"
                                                @click="clearFile()"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                                aria-label="Remove selected file">
                                            <iconify-icon icon="lucide:x" class="text-base"></iconify-icon>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </section>

                {{-- Comment --}}
                <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <label for="comment" class="inline-flex items-center gap-2 text-sm font-semibold text-[#182F5A]">
                            <iconify-icon icon="lucide:message-square-plus" class="text-base text-[#1968b2]"></iconify-icon>
                            <span>Comment</span>
                            <span class="text-xs font-normal text-slate-400">(Optional)</span>
                        </label>
                        <span class="text-xs text-slate-400 tabular-nums">
                            <span x-text="comment.length"></span> / 5000
                        </span>
                    </div>

                    <textarea id="comment"
                              name="comment"
                              rows="5"
                              maxlength="5000"
                              x-model="comment"
                              placeholder="Add context, notes, or questions for your assessor..."
                              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1968b2]/20 focus:border-[#1968b2] transition-all"></textarea>
                </section>

                {{-- Actions --}}
                <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-1">
                    <a href="{{ '#' /* route('student.tasks.show', ['course' => $assignment->course_id, 'assignment' => $assignment->id]) */ }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#182F5A] transition-colors">
                        <span>Cancel</span>
                    </a>

                    <button type="submit"
                            :disabled="submitting"
                            :class="submitting ? 'opacity-75 cursor-not-allowed' : 'hover:bg-[#155b9d] active:scale-[0.99] cursor-pointer'"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#1968b2] text-white text-sm font-semibold shadow-xs transition-all">
                        <iconify-icon :icon="submitting ? 'lucide:loader-2' : '{{ $submission ? 'lucide:rotate-ccw' : 'lucide:upload' }}'"
                                      :class="submitting ? 'animate-spin' : ''"
                                      class="text-base"></iconify-icon>
                        <span x-text="submitting ? 'Uploading...' : '{{ $submission ? 'Resubmit Assignment' : 'Submit Assignment' }}'"></span>
                    </button>
                </div>
            </form>

        </div>
    </div>
@endsection