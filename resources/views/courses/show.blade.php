@extends('layouts.app')

@section('content')
    <div>
        <h1>{{ $course->title }}</h1>
        <p>{{ $course->summary }}</p>
        <p>Price: {{ number_format($course->price, 2) }}</p>

        @auth
            @if(auth()->user()->hasRole('Student') && \App\Models\Enrollment::where('user_id', auth()->id())->where('course_id', $course->id)->exists())
                <a href="#">Go to course</a>
            @else
                <a href="#">Purchase</a>
            @endif
        @endauth

    </div>
@endsection