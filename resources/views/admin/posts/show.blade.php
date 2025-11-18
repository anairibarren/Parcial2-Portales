@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">

    <h1 class="text-2xl font-bold mb-3">{{ $post->title }}</h1>

    <p class="text-gray-500 mb-6">{{ $post->excerpt }}</p>

    <div class="prose">
        {!! nl2br(e($post->content)) !!}
    </div>

</div>
@endsection