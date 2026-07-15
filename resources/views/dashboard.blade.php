@extends('layouts.app')

@section('title', 'Dashboard – EduReg')
@section('page-title', 'Dashboard')

@section('content')

{{-- ===== STAT CARDS ===== --}}
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-indigo">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-value">{{ $totalStudents }}</div>
            <div class="stat-label">Total Students</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-sky">
            <div class="stat-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            <div class="stat-value">{{ $totalCourses }}</div>
            <div class="stat-label">Total Courses</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-emerald">
            <div class="stat-icon"><i class="bi bi-clipboard-check-fill"></i></div>
            <div class="stat-value">{{ $totalRegistrations }}</div>
            <div class="stat-label">Total Registrations</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-amber">
            <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="stat-value">
                {{ $totalStudents > 0 ? number_format($totalRegistrations / $totalStudents, 1) : 0 }}
            </div>
            <div class="stat-label">Avg. Courses / Student</div>
        </div>
    </div>
</div>

{{-- ===== QUICK ACTIONS ===== --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-lightning-charge-fill text-warning"></i>
                <span class="fw-bold">Quick Actions</span>
            </div>
            <div class="card-body d-flex flex-wrap gap-2">
                <a href="{{ route('students.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus-fill me-1"></i> Add Student
                </a>
                <a href="{{ route('courses.create') }}" class="btn btn-success">
                    <i class="bi bi-journal-plus me-1"></i> Add Course
                </a>
                <a href="{{ route('registrations.create') }}" class="btn btn-warning">
                    <i class="bi bi-clipboard-plus me-1"></i> Register Student
                </a>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-people me-1"></i> View Students
                </a>
                <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-check me-1"></i> View All Registrations
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ===== RECENT REGISTRATIONS ===== --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-clock-history text-primary"></i>
            <span class="fw-bold">Recent Registrations</span>
        </div>
        <a href="{{ route('registrations.index') }}" class="btn btn-sm btn-outline-secondary">
            View All <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        @if($recentRegistrations->isEmpty())
            <div class="p-4 text-center text-muted">
                <i class="bi bi-inbox" style="font-size:2rem;opacity:.4;"></i>
                <p class="mt-2 mb-0">No registrations yet.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Course Code</th>
                            <th>Registered On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentRegistrations as $reg)
                        <tr>
                            <td>{{ $reg->id }}</td>
                            <td>
                                <a href="{{ route('students.show', $reg->student->id) }}"
                                   class="text-decoration-none fw-semibold">
                                    <i class="bi bi-person-circle me-1 text-primary"></i>
                                    {{ $reg->student->student_name }}
                                </a>
                            </td>
                            <td>{{ $reg->course->course_name }}</td>
                            <td>
                                <span class="badge rounded-pill"
                                      style="background:var(--primary-light);color:var(--primary-dark);font-size:.78rem;">
                                    {{ $reg->course->course_code }}
                                </span>
                            </td>
                            <td>
                                <i class="bi bi-calendar3 me-1 text-muted"></i>
                                {{ \Carbon\Carbon::parse($reg->registered_at)->format('d M Y, h:i A') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection
