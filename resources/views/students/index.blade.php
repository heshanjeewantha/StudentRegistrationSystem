@extends('layouts.app')

@section('title', 'Students – EduReg')
@section('page-title', 'Students')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-people-fill me-2 text-primary"></i>Students</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Add Student
    </a>
</div>

{{-- Search Form --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('students.index') }}" class="d-flex gap-2">
            <div class="input-group search-group flex-grow-1" style="max-width:400px;">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    class="form-control border-start-0 ps-0"
                    placeholder="Search by name, email or phone…">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            @if($search)
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Clear
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($students->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-people" style="font-size:2.5rem;opacity:.35;"></i>
                <p class="mt-3 mb-0">
                    @if($search)
                        No students found matching <strong>"{{ $search }}"</strong>.
                    @else
                        No students yet. <a href="{{ route('students.create') }}">Add your first student</a>.
                    @endif
                </p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Courses</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">{{ $student->id }}</td>
                        <td>
                            <a href="{{ route('students.show', $student->id) }}"
                               class="text-decoration-none fw-semibold">
                                <i class="bi bi-person-circle me-1 text-primary"></i>
                                {{ $student->student_name }}
                            </a>
                        </td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <span class="badge rounded-pill"
                                  style="background:var(--primary-light);color:var(--primary-dark);">
                                {{ $student->registrations_count ?? $student->registrations->count() }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('students.show', $student->id) }}"
                               class="btn btn-sm btn-outline-secondary me-1"
                               title="View Profile">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('students.edit', $student->id) }}"
                               class="btn btn-sm btn-warning me-1"
                               title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form action="{{ route('students.destroy', $student->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete {{ addslashes($student->student_name) }}? This will also remove all their registrations.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($students->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $students->links('pagination::bootstrap-5') }}
            </div>
        @endif
        @endif
    </div>
</div>

@endsection