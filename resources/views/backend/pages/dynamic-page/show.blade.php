@extends('backend.layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl p-6">
        <h1 class="mb-2 text-2xl font-bold">{{ $page->title }}</h1>
        <p class="mb-6 text-sm text-gray-500">/{{ $page->slug }}</p>
        <div>{!! $page->content !!}</div>
        <a class="mt-6 inline-block" href="{{ role_route('role.pages.edit', ['page' => $page]) }}">Edit</a>
    </div>
@endsection
