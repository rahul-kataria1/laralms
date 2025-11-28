@extends('template')
@section('content')
<h3>Update Course</h3>

<form action="{{ route('courses.update', $course->id) }}" method="POST">
@method('PUT')
{{ csrf_field() }}
    <input type="text" class="form-control" name="courseName" value="{{ $course->courseName }}" required><br><br>
    <input type="text"  class="form-control" name="courseCode" value="{{ $course->courseCode }}" required><br><br>
    <input type="text"  class="form-control" name="faculty" value="{{ $course->faculty }}" required><br><br>

    <button type="submit" class="btn btn-primary">Update Course</button>
</form>

@endsection
