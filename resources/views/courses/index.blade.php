@extends('template')
@section('content')

<h1>All Courses</h1>
<a href="{{ route('courses.create') }}" class="btn btn-outline-success">Add a Course</a> <br>
@foreach ($courses as $course)

    <tr>
        <td>{{ $course->courseCode }} - </td> <td>{{ $course->courseName }}</td>
        
        <td>
            <a href="{{ route('courses.show', $course->id) }}" style="display:inline;" class="btn btn-primary">View</a>
            <a href="{{ route('courses.edit', $course->id) }}" style="display:inline;" class="btn btn-outline-info">Edit</a>
            <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this course?');">
                {{ csrf_field() }}
                @method('DELETE')
                <button type="submit" class="btn btn-danger" >Delete</button>
                </form><br> <br>
                </td>
    </tr>

@endforeach
</table>

@endsection



