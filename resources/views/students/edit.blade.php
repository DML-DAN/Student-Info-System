@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <section class="panel-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Edit Student Record</h2>
                <p class="text-muted">Update the student’s details and keep the database current.</p>
            </div>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Return to list</a>
        </div>

        <form action="{{ route('students.update', $student->id) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-12">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Course</label>
                <input type="text" name="course" class="form-control" value="{{ $student->course }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Year Level</label>
                <input type="number" name="year_level" class="form-control" value="{{ $student->year_level }}" required>
            </div>

            <div class="col-12 d-flex gap-2 justify-content-end">
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </section>
@endsection
