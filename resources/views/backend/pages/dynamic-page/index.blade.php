
@extends('backend.layouts.app')
@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    Dynamic Pages
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage your website pages and custom HTML content.
                </p>
            </div>

            <a href="{{role_route('role.pages.create')}}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">

                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>

                Create New Page
            </a>
        </div>
  

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Page Table --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            {{-- Table Header --}}
            <div class="flex flex-col justify-between gap-4 border-b border-slate-200 p-5 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-base font-semibold text-slate-900">
                        All Pages
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Manage and monitor your website pages.
                    </p>
                </div>

            </div>

            {{-- Responsive Table --}}
            <div class="overflow-x-auto">

                <table class="w-full min-w-[850px] text-left">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Page
                            </th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                URL / Slug
                            </th>
                           
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($pages as $page)

                            <tr class="transition hover:bg-slate-50/70">

                                {{-- Page Info --}}
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">
                                            {{ $page->title }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            ID: #{{ $page->id }}
                                        </p>
                                    </div>
                                </td>

                                {{-- Slug --}}
                                <td class="px-6 py-4">
                                    <a href="{{ route('pages.show', $page->slug) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-1 text-sm font-medium text-success-600 hover:text-brand-800">
                                        /{{ $page->slug }}

                                        <svg class="h-3.5 w-3.5" fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M14 3h7v7m-1-6L10 14m-5-5H4a1 1 0 00-1 1v10a1 1 0 001 1h10a1 1 0 001-1v-1"/>
                                        </svg>
                                    </a>
                                </td>

                               

                                {{-- Actions --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        {{-- Preview --}}
                                            <a href="{{ route('pages.show', $page->slug) }}"
                                               target="_blank"
                                               title="Preview"
                                               class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600">

                                                <svg class="h-4 w-4" fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                                    <circle cx="12" cy="12" r="3"
                                                            stroke-width="2"/>
                                                </svg>
                                            </a>

                                        {{-- Edit --}}
                                        <a href="{{ role_route('role.pages.edit', ['page' => $page]) }}"
                                           title="Edit"
                                           class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">

                                            <svg class="h-4 w-4" fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1-9l3 3m-2-5l-8 8-1 4 4-1 8-8a2 2 0 00-3-3z"/>
                                            </svg>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ role_route('role.pages.destroy', ['page' => $page]) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this page?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    title="Delete"
                                                    class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:border-red-200 hover:bg-red-50 hover:text-red-600">

                                                <svg class="h-4 w-4" fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M6 7h12m-10 0V5h8v2m-9 0l1 13h8l1-13M10 11v5m4-5v5"/>
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                        <svg class="h-7 w-7 text-slate-400"
                                             fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="1.5"
                                                  d="M7 3h7l5 5v13H5V3h2z"/>
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 font-semibold text-slate-900">
                                        No pages found
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Start by creating your first dynamic page.
                                    </p>

                                    <a href="{{role_route('role.pages.create')}}"
                                       class="mt-5 inline-flex rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                                        Create Your First Page
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($pages->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $pages->withQueryString()->links() }}
                </div>
            @endif

        </div>

    </div>
</div>
@endsection

