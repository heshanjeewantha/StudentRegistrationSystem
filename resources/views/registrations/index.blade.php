@extends('layouts.app')

@section('title', 'Registrations – EduReg')
@section('page-title', 'Registrations')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-clipboard-check-fill me-2 text-primary"></i>Registrations</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.export-registrations') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel (CSV)
        </a>
        <a href="{{ route('registrations.create') }}" class="btn btn-primary">
            <i class="bi bi-clipboard-plus me-1"></i> Register Student
        </a>
    </div>
</div>

{{-- Search Form --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('registrations.index') }}" class="d-flex gap-2">
            <div class="input-group flex-grow-1" style="max-width:400px;">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    class="form-control border-start-0 ps-0"
                    placeholder="Search by student name or course…">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            @if($search)
                <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Clear
                </a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($registrations->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-clipboard-x" style="font-size:2.5rem;opacity:.35;"></i>
                <p class="mt-3 mb-0">
                    @if($search)
                        No registrations found matching <strong>"{{ $search }}"</strong>.
                    @else
                        No registrations yet. <a href="{{ route('registrations.create') }}">Register a student</a>.
                    @endif
                </p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Code</th>
                        <th>Credits</th>
                        <th>Registered On</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registrations as $registration)
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">{{ $registration->id }}</td>
                        <td>
                            <a href="{{ route('students.show', $registration->student->id) }}"
                               class="text-decoration-none fw-semibold">
                                <i class="bi bi-person-circle me-1 text-primary"></i>
                                {{ $registration->student->student_name }}
                            </a>
                        </td>
                        <td class="fw-semibold">{{ $registration->course->course_name }}</td>
                        <td>
                            <span class="badge rounded-pill"
                                  style="background:var(--primary-light);color:var(--primary-dark);">
                                {{ $registration->course->course_code }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-success">{{ $registration->course->credits }} cr.</span>
                        </td>
                        <td>
                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                            {{ \Carbon\Carbon::parse($registration->registered_at)->format('d M Y') }}
                        </td>
                        <td class="text-end">
                            <form action="{{ route('registrations.destroy', $registration->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Remove this registration? The student will be unenrolled from this course.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Remove">
                                    <i class="bi bi-x-circle-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($registrations->hasPages())
            <div class="px-4 py-3 border-top">
                {{ $registrations->links('pagination::bootstrap-5') }}
            </div>
        @endif
        @endif
    </div>
</div>

@endsection