@extends('layouts.app')

@section('title', 'Student Dashboard – EduReg')
@section('page-title', 'Student Dashboard')

@section('content')

{{-- Welcome Alert --}}
<div class="alert alert-primary d-flex align-items-center gap-3 p-4 mb-4" role="alert" style="background:#e0e7ff;border:none;color:#312e81;">
    <div style="font-size:2.5rem;"><i class="bi bi-emoji-smile-fill"></i></div>
    <div>
        <h4 class="alert-heading fw-bold mb-1">Welcome back, {{ $student->student_name }}!</h4>
        <p class="mb-0 text-muted small">Here is your registration summary, credits balance, and recent course updates.</p>
    </div>
</div>

{{-- Stat Cards --}}
<div class="row g-4 mb-4">
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card stat-indigo">
            <div class="stat-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            <div class="stat-value">{{ $registrationsCount }}</div>
            <div class="stat-label">Registered Courses</div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card stat-emerald">
            <div class="stat-icon"><i class="bi bi-award-fill"></i></div>
            <div class="stat-value">{{ $totalCredits }}</div>
            <div class="stat-label">Total Credits Earned</div>
        </div>
    </div>
    <div class="col-12 col-md-12 col-xl-4">
        <div class="stat-card stat-sky">
            <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
            <div class="stat-value">{{ $student->created_at->format('d M') }}</div>
            <div class="stat-label">Enrolled Since</div>
        </div>
    </div>
</div>

{{-- Quick Links --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-lightning-charge-fill text-warning"></i>
        <span class="fw-bold">Student Quick Actions</span>
    </div>
    <div class="card-body d-flex flex-wrap gap-2">
        <a href="{{ route('student.courses') }}" class="btn btn-primary">
            <i class="bi bi-journal-plus me-1"></i> Register for Courses
        </a>
        <a href="{{ route('student.my-courses') }}" class="btn btn-success">
            <i class="bi bi-book-half me-1"></i> View My Registered Courses
        </a>
        <a href="{{ route('student.summary') }}" class="btn btn-warning">
            <i class="bi bi-file-earmark-bar-graph me-1"></i> View Summary Report
        </a>
        <a href="{{ route('student.export-csv') }}" class="btn btn-outline-secondary">
            <i class="bi bi-download me-1"></i> Export Excel (CSV)
        </a>
    </div>
</div>

{{-- Recent Course Registrations --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-calendar3-range text-primary"></i>
            <span class="fw-bold">Your Recent Course Registrations</span>
        </div>
        <a href="{{ route('student.my-courses') }}" class="btn btn-sm btn-outline-secondary">View All</a>
    </div>
    <div class="card-body p-0">
        @if($recentRegistrations->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-inbox" style="font-size:2rem;opacity:.4;"></i>
                <p class="mt-2 mb-0">You are not registered in any courses yet.</p>
                <a href="{{ route('student.courses') }}" class="btn btn-sm btn-primary mt-3">Browse Courses</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Course Name</th>
                            <th>Course Code</th>
                            <th>Credits</th>
                            <th>Registered At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentRegistrations as $reg)
                        <tr>
                            <td>{{ $reg->id }}</td>
                            <td class="fw-semibold">{{ $reg->course->course_name }}</td>
                            <td>
                                <span class="badge rounded-pill" style="background:var(--primary-light);color:var(--primary-dark);">
                                    {{ $reg->course->course_code }}
                                </span>
                            </td>
                            <td><span class="badge bg-success">{{ $reg->course->credits }} cr.</span></td>
                            <td>{{ \Carbon\Carbon::parse($reg->registered_at)->format('d M Y, h:i A') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection
