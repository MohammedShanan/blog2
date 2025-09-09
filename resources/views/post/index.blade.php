@extends('layouts.wrapper', ['title' => 'My personal blog'])

@section('content')
    <div class="container-lg">
        @if (View::exists($activeLayout))
            @include($activeLayout)
        @else
            @include('post.index.latest_posts_1')
        @endif
    </div>
@endsection
