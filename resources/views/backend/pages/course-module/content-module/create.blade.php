@extends('backend.layouts.app')

@section('content')
    @include('backend.pages.course-module.partials.form', ['moduleType' => 'content'])
@endsection
