@extends('template')
@section('content')
<h3>Add a Course</h3>
<form method="POST" action="{{ route('courses.store') }}">
    {{csrf_field()}}
    <div class="mb-3">
        <label for="courseName" class="form-label">Course Name</label>
        <input type="text" class="form-control" id="courseName" name="courseName" placeholder="Enter your Course Name" required>
    </div>
    <div class="mb-3">
        <label for="courseCode" class="form-label">Course Code</label>
        <input type="text" class="form-control" id="courseCode" name="courseCode" placeholder="Enter your Course Code" required>
    </div>
    <div class="mb-3">
        <label for="faculty" class="form-label">Faculty</label>
        <input type="faculty" class="form-control" id="faculty" name="faculty" placeholder="Enter your Faculty" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
@endsection
