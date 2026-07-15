@extends('layouts.app')

@section('title', 'Register Student – EduReg')
@section('page-title', 'Register Student')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-clipboard-plus me-2 text-primary"></i>Register Student for a Course</h2>
    <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Registrations
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <span class="fw-bold">Registration Details</span>
            </div>
            <div class="card-body">

                @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-start gap-2 mb-4">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <ul class="mb-0 ps-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('registrations.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="student_id" class="form-label">
                            Select Student <span class="text-danger">*</span>
                        </label>
                        <select
                            id="student_id"
                            name="student_id"
                            class="form-select @error('student_id') is-invalid @enderror"
                            required>
                            <option value="" disabled {{ old('student_id') ? '' : 'selected' }}>
                                — Choose a student —
                            </option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->student_name }} ({{ $student->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="course_id" class="form-label">
                            Select Course <span class="text-danger">*</span>
                        </label>
                        <select
                            id="course_id"
                            name="course_id"
                            class="form-select @error('course_id') is-invalid @enderror"
                            required>
                            <option value="" disabled {{ old('course_id') ? '' : 'selected' }}>
                                — Choose a course —
                            </option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->course_name }} ({{ $course->course_code }}) – {{ $course->credits }} cr.
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle-fill me-1"></i> Register
                        </button>
                        <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection