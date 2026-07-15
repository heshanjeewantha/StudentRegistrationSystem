@extends('layouts.app')

@section('title', $student->student_name . ' – EduReg')
@section('page-title', 'Student Profile')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-person-badge-fill me-2 text-primary"></i>Student Profile</h2>
    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Students
    </a>
</div>

<div class="row g-4">

    {{-- Profile Card --}}
    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="mx-auto d-flex align-items-center justify-content-center rounded-circle"
                         style="width:80px;height:80px;background:var(--primary-light);font-size:2rem;font-weight:800;color:var(--primary-dark);">
                        {{ strtoupper(substr($student->student_name, 0, 1)) }}
                    </div>
                </div>
                <h4 class="fw-bold mb-1">{{ $student->student_name }}</h4>
                <p class="text-muted mb-3" style="font-size:.85rem;">Student ID #{{ $student->id }}</p>

                <hr>

                <div class="text-start">
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-envelope-fill text-primary"></i>
                        <span style="font-size:.9rem;">{{ $student->email }}</span>
                    </div>
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill text-success"></i>
                        <span style="font-size:.9rem;">{{ $student->phone }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-calendar3 text-warning"></i>
                        <span style="font-size:.9rem;">Joined {{ $student->created_at->format('d M Y') }}</span>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm flex-fill">
                        <i class="bi bi-pencil-fill me-1"></i> Edit
                    </a>
                    <form action="{{ route('students.destroy', $student->id) }}"
                          method="POST"
                          class="flex-fill"
                          onsubmit="return confirm('Delete {{ addslashes($student->student_name) }}? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm w-100">
                            <i class="bi bi-trash-fill me-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Registered Courses --}}
    <div class="col-12 col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-journal-bookmark-fill text-primary"></i>
                    <span class="fw-bold">Registered Courses</span>
                    <span class="badge rounded-pill ms-1"
                          style="background:var(--primary-light);color:var(--primary-dark);">
                        {{ $student->registrations->count() }}
                    </span>
                </div>
                <a href="{{ route('registrations.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Register Course
                </a>
            </div>
            <div class="card-body p-0">
                @if($student->registrations->isEmpty())
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-journal-x" style="font-size:2.5rem;opacity:.35;"></i>
                        <p class="mt-3 mb-0">This student is not registered for any courses yet.</p>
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
                                    <th>Registered On</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->registrations as $registration)
                                <tr>
                                    <td class="text-muted" style="font-size:.8rem;">{{ $registration->id }}</td>
                                    <td class="fw-semibold">{{ $registration->course->course_name }}</td>
                                    <td>
                                        <span class="badge rounded-pill"
                                              style="background:var(--primary-light);color:var(--primary-dark);">
                                            {{ $registration->course->course_code }}
                                        </span>
                                    </td>
                                    <td>{{ $registration->course->credits }} cr.</td>
                                    <td>
                                        <i class="bi bi-calendar3 me-1 text-muted"></i>
                                        {{ \Carbon\Carbon::parse($registration->registered_at)->format('d M Y') }}
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('registrations.destroy', $registration->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Remove this course registration?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove">
                                                <i class="bi bi-x-circle-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Summary --}}
                    <div class="px-4 py-3 border-top bg-light" style="border-radius:0 0 .75rem .75rem;">
                        <small class="text-muted">
                            <strong>Total Credits:</strong>
                            {{ $student->registrations->sum(fn($r) => $r->course->credits) }}
                        </small>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection
