@extends('layouts.blog')

@section('title', __('articles.create_title') . ' — CairoTimes')

@section('content')
    @include('articles._form', ['article' => null])
@endsection
