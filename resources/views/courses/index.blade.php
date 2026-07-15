@extends('layouts.app')

@section('title', 'Courses – EduReg')
@section('page-title', 'Courses')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-journal-bookmark-fill me-2 text-primary"></i>Courses</h2>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        <i class="bi bi-journal-plus me-1"></i> Add Course
    </a>
</div>

{{-- Search Form --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('courses.index') }}" class="d-flex gap-2">
            <div class="input-group flex-grow-1" style="max-width:400px;">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    class="form-control border-start-0 ps-0"
                    placeholder="Search by name, code or description…">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            @if($search)
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Clear
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($courses->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-journal-x" style="font-size:2.5rem;opacity:.35;"></i>
                <p class="mt-3 mb-0">
                    @if($search)
                        No courses found matching <strong>"{{ $search }}"</strong>.
                    @else
                        No courses yet. <a href="{{ route('courses.create') }}">Add your first course</a>.
                    @endif
                </p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Name</th>
                        <th>Code</th>
                        <th>Credits</th>
                        <th>Description</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">{{ $course->id }}</td>
                        <td class="fw-semibold">{{ $course->course_name }}</td>
                        <td>
                            <span class="badge rounded-pill"
                                  style="background:var(--primary-light);color:var(--primary-dark);">
                                {{ $course->course_code }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-success">{{ $course->credits }} cr.</span>
                        </td>
                        <td class="text-muted" style="max-width:250px;font-size:.85rem;">
                            {{ Str::limit($course->description, 60) ?? '—' }}
                        </td>
                        <td class="text-end">
                            <a href="{{ route('courses.edit', $course->id) }}"
                               class="btn btn-sm btn-warning me-1"
                               title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form action="{{ route('courses.destroy', $course->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete course \'{{ addslashes($course->course_name) }}\'? All student registrations for this course will also be removed.')">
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
        @if($courses->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $courses->links('pagination::bootstrap-5') }}
            </div>
        @endif
        @endif
    </div>
</div>

@endsection