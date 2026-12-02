@extends('layouts.default')

@section('content')
<div class="container mt-5">

    <h3>{{ $class->title }}</h3>

    <iframe
        width="100%"
        height="600"
        src="{{ $class->playlist_url }}"
        frameborder="0"
        allowfullscreen>
    </iframe>

</div>
@endsection