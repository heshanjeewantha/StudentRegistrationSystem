@extends('layouts.app')

@section('title', 'Available Courses – EduReg')
@section('page-title', 'Available Courses')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-journal-plus me-2 text-primary"></i>Browse & Register Courses</h2>
    <a href="{{ route('student.my-courses') }}" class="btn btn-outline-secondary">
        <i class="bi bi-journal-check me-1"></i> View My Registered Courses
    </a>
</div>

{{-- Filters, Search and Sorting --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('student.courses') }}" class="row g-3">
            {{-- Search --}}
            <div class="col-12 col-md-4">
                <label for="search" class="form-label">Search Courses</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search ?? '' }}"
                        class="form-control border-start-0 ps-0"
                        placeholder="Search by name or code…">
                </div>
            </div>

            {{-- Sort By --}}
            <div class="col-12 col-sm-6 col-md-3">
                <label for="sort_by" class="form-label">Sort By</label>
                <select name="sort_by" id="sort_by" class="form-select">
                    <option value="course_name" {{ $sortBy === 'course_name' ? 'selected' : '' }}>Course Name</option>
                    <option value="course_code" {{ $sortBy === 'course_code' ? 'selected' : '' }}>Course Code</option>
                    <option value="credits" {{ $sortBy === 'credits' ? 'selected' : '' }}>Credits</option>
                </select>
            </div>

            {{-- Sort Order --}}
            <div class="col-12 col-sm-6 col-md-3">
                <label for="sort_order" class="form-label">Order</label>
                <select name="sort_order" id="sort_order" class="form-select">
                    <option value="asc" {{ $sortOrder === 'asc' ? 'selected' : '' }}>Ascending</option>
                    <option value="desc" {{ $sortOrder === 'desc' ? 'selected' : '' }}>Descending</option>
                </select>
            </div>

            {{-- Actions --}}
            <div class="col-12 col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Apply</button>
                @if($search || $sortBy !== 'course_name' || $sortOrder !== 'asc')
                    <a href="{{ route('student.courses') }}" class="btn btn-outline-secondary" title="Reset Filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Course Catalog List --}}
<div class="row g-4">
    @if($courses->isEmpty())
        <div class="col-12">
            <div class="card p-5 text-center text-muted">
                <i class="bi bi-journal-x" style="font-size:3rem;opacity:.35;"></i>
                <p class="mt-3 mb-0">No available courses found.</p>
            </div>
        </div>
    @else
        @foreach($courses as $course)
            @php
                $isRegistered = in_array($course->id, $registeredCourseIds);
            @endphp
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 d-flex flex-column justify-content-between shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <span class="badge rounded-pill" style="background:var(--primary-light);color:var(--primary-dark);font-size:.8rem;">
                                {{ $course->course_code }}
                            </span>
                            <span class="badge bg-success" style="font-size:.8rem;">
                                {{ $course->credits }} Credits
                            </span>
                        </div>
                        <h5 class="card-title fw-bold text-dark mb-2">{{ $course->course_name }}</h5>
                        <p class="card-text text-muted small" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;height:4.5em;">
                            {{ $course->description ?? 'No description available for this course. Access the student course profile to check prerequisites.' }}
                        </p>
                    </div>
                    <div class="card-footer bg-white border-top-0 p-3 pt-0">
                        @if($isRegistered)
                            <button class="btn btn-outline-secondary btn-sm w-100 disabled" disabled>
                                <i class="bi bi-check-circle-fill text-success me-1"></i> Registered
                            </button>
                        @else
                            <form action="{{ route('student.register-course') }}" method="POST" onsubmit="return confirm('Register for course {{ addslashes($course->course_name) }}?')">
                                @csrf
                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-clipboard-plus me-1"></i> Register Course
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

{{-- Pagination --}}
@if($courses->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $courses->links('pagination::bootstrap-5') }}
    </div>
@endif

@endsection
