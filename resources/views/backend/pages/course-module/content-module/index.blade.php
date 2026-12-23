@extends('backend.layouts.app')

@section('content')
    @include('backend.pages.course-module.partials.index', ['moduleType' => 'content'])
@endsection
