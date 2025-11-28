@extends('template')
@section('content')

<h3>Student Info</h3>

<p><strong>Student First Name - </strong> {{ $student->fname }}</p>
<p><strong>Student Last Name - </strong> {{ $student->lname }}</p>
<p><strong>Student email - </strong> {{ $student->email }}</p>

<a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">Edit</a>
<a href="{{ route('students.index') }}" class="btn btn-outline-info">Back</a>

@endsection