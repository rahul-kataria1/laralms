@extends('template')
@section('content')

<h1>All Students</h1>
<a href="{{ route('students.create') }}" class="btn btn-outline-success">Add a Student</a> <br>
@foreach ($students as $student)

    <tr>
        <td>{{ $student->fname }}</td>
        <td>{{ $student->lname }}</td>
        <td>
            <a href="{{ route('students.show', $student->id) }}" style="display:inline;" class="btn btn-primary">View</a>
            <a href="{{ route('students.edit', $student->id) }}" style="display:inline;" class="btn btn-outline-info">Edit</a>
            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this student?');">
                {{ csrf_field() }}
                @method('DELETE')
                <button type="submit" class="btn btn-danger" >Delete</button>
                </form><br> <br>
                </td>
    </tr>

@endforeach
</table>

@endsection



