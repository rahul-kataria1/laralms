@extends('template')
@section('content')

<h3>Course Info</h3>

<p><strong>Course Name - </strong> {{ $course->courseName }}</p>
<p><strong>Course Code - </strong> {{ $course->courseCode }}</p>
<p><strong>Faculty - </strong> {{ $course->faculty }}</p>

<a href="{{ route('courses.edit', $course->id) }}" class="btn btn-primary">Edit</a>
<a href="{{ route('courses.index') }}" class="btn btn-outline-info">Back</a>

@endsection