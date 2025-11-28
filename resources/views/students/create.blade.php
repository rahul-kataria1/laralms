@extends('template')
@section('content')
<h3>Add a Student</h3>
<form method="POST" action="{{ route('students.store') }}">
    {{csrf_field()}}
    <div class="mb-3">
        <label for="fname" class="form-label">First Name</label>
        <input type="text" class="form-control" id="fname" name="fname" placeholder="Enter your First Name" required>
    </div>
    <div class="mb-3">
        <label for="lname" class="form-label">Last Name</label>
        <input type="text" class="form-control" id="lname" name="lname" placeholder="Enter your Last Name" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your Email Address" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
@endsection
