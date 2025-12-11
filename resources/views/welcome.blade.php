@extends('layouts.app')

@section('content')
    @include('components.hero')
    @include('components.features')
    @include('components.mobile-app')
    @include('components.partners')
    @include('components.news', ['news' => $news ?? \App\Models\News::orderBy('published_date', 'desc')->limit(3)->get()])
@endsection

