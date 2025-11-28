@extends('template')
@section('content')
<h3>Update Student</h3>

<form action="{{ route('students.update', $student->id) }}" method="POST">
@method('PUT')
{{ csrf_field() }}
    <input type="text" class="form-control" name="fname" value="{{ $student->fname }}" required><br><br>
    <input type="text"  class="form-control" name="lname" value="{{ $student->lname }}" required><br><br>
    <input type="email"  class="form-control" name="email" value="{{ $student->email }}" required><br><br>

    <button type="submit" class="btn btn-primary">Update Student</button>
</form>

@endsection
