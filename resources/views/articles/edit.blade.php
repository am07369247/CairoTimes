@extends('layouts.blog')

@section('title', __('articles.edit_title') . ' — CairoTimes')

@section('content')
    @include('articles._form', ['article' => $article])
@endsection
