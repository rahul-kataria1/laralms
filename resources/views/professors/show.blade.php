@extends('layouts.app')

@section('content')

<h1 class="mb-4">Professor Details</h1>

<div class="card shadow-sm">
    <div class="card-body">

        
        <h3 class="fw-bold">{{ $professor->name }}</h3>
        <p class="text-muted">Professor ID: {{ $professor->id }}</p>


        
        <h5 class="fw-bold">Course Assigned</h5>

        @if ($professor->course)
            <p class="mb-1">
                <span class="badge bg-primary">{{ $professor->course->course_name }}</span>
            </p>
            <p class="text-muted">{{ $professor->course->description }}</p>
        @else
            <p class="text-muted">This professor is not assigned to any course.</p>
        @endif


        
        <div class="mt-3">
            <a href="{{ route('professors.edit', $professor->id) }}" class="btn btn-warning">Edit</a>

            <form action="{{ route('professors.destroy', $professor->id) }}" 
                  method="POST" 
                  class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger">
                    Delete
                </button>
            </form>

            <a href="{{ route('professors.index') }}" class="btn btn-secondary">Back</a>
        </div>

    </div>
</div>

@endsection
