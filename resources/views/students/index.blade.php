@extends('layouts.app')

@section('title', 'Student Information System')

@section('content')
    <div class="row gap-4">
        <section class="col-xl-7 panel-card">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h2 class="mb-1">Student Directory</h2>
                    <p class="text-muted">Search, add, and manage all student records with clarity.</p>
                </div>
                <span class="toolbar-chip">{{ $students->count() }} records</span>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-4 py-3">{{ session('success') }}</div>
            @endif

            <div class="note-box mb-4">
                Tip: Use search filters to quickly locate students by name or course.
            </div>

            <form action="{{ route('students.index') }}" method="GET" class="row g-3 mb-4">
                <div class="col-lg-8">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or course..." value="{{ $search ?? '' }}">
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="border-bottom">ID</th>
                            <th class="border-bottom">Name</th>
                            <th class="border-bottom">Course</th>
                            <th class="border-bottom">Year</th>
                            <th class="border-bottom text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>{{ $student->id }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->course }}</td>
                                <td>{{ $student->year_level }}</td>
                                <td class="text-end">
                                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this student?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No student records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="col-xl-4 panel-card">
            <div class="card-title">Add new student</div>
            <form action="{{ route('students.store') }}" method="POST" class="mt-3">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Full name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <input type="text" name="course" class="form-control" placeholder="Course or program" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Year Level</label>
                    <input type="number" name="year_level" class="form-control" placeholder="1, 2, 3, 4" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Add Student</button>
            </form>
        </aside>
    </div>
@endsection
