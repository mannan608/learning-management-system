@extends('frontend.layouts.app')

@section('content')
    <article class="dynamic-page">
        @if(filled($page->content))
            {!! $page->content !!}
        @else
            <main class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                    {{ $page->title }}
                </h1>
            </main>
        @endif
    </article>
@endsection
