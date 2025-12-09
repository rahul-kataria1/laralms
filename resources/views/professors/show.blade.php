@extends('template')
@section('content')

<h1 class="mb-4">Professor Details</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title mb-3">{{ $professor->name }}</h4>

        <div class="d-flex gap-2">
            <a href="{{ route('professors.edit', $professor->id) }}" class="btn btn-warning text-white">Edit</a>
            <a href="{{ route('professors.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>

@endsection
