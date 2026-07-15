@extends('layouts.app')

@section('title', 'My Registered Courses – EduReg')
@section('page-title', 'My Courses')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-journal-check me-2 text-primary"></i>My Registered Courses</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('student.courses') }}" class="btn btn-primary">
            <i class="bi bi-journal-plus me-1"></i> Register More Courses
        </a>
        <a href="{{ route('student.summary') }}" class="btn btn-outline-secondary">
            <i class="bi bi-file-earmark-bar-graph me-1"></i> View Summary
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($registrations->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-journal-x" style="font-size:3rem;opacity:.35;"></i>
                <p class="mt-3 mb-2 fw-semibold">You are not registered for any courses yet.</p>
                <p class="small text-muted mb-4">Select courses from the catalog to enroll in them.</p>
                <a href="{{ route('student.courses') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-journal-plus me-1"></i> Browse Course Catalog
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Registration ID</th>
                            <th>Course Name</th>
                            <th>Course Code</th>
                            <th>Credits</th>
                            <th>Registration Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrations as $reg)
                        <tr>
                            <td class="text-muted" style="font-size:.8rem;">#{{ $reg->id }}</td>
                            <td class="fw-semibold">{{ $reg->course->course_name }}</td>
                            <td>
                                <span class="badge rounded-pill" style="background:var(--primary-light);color:var(--primary-dark);">
                                    {{ $reg->course->course_code }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-success">{{ $reg->course->credits }} cr.</span>
                            </td>
                            <td>
                                <i class="bi bi-calendar3 me-1 text-muted"></i>
                                {{ \Carbon\Carbon::parse($reg->registered_at)->format('d M Y') }}
                            </td>
                            <td class="text-end">
                                <form action="{{ route('student.remove-course') }}" method="POST" onsubmit="return confirm('Deregister from course {{ addslashes($reg->course->course_name) }}? This will remove the course registration from your profile.')">
                                    @csrf
                                    <input type="hidden" name="registration_id" value="{{ $reg->id }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove Course">
                                        <i class="bi bi-trash3-fill me-1"></i> Drop
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-top bg-light d-flex justify-content-between align-items-center" style="border-radius:0 0 .75rem .75rem;">
                <span class="text-muted small">Showing all {{ $registrations->count() }} registrations</span>
                <span class="fw-bold small text-dark">
                    Total Registered Credits: {{ $registrations->sum(fn($r) => $r->course->credits) }} cr.
                </span>
            </div>
        @endif
    </div>
</div>

@endsection
