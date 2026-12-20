@extends('backend.layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl p-6">
        <h1 class="mb-6 text-2xl font-bold">Create Page</h1>
        @include('backend.pages.dynamic-page._form', ['page' => null])
    </div>
@endsection
