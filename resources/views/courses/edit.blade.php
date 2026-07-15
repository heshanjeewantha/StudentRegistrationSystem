@extends('layouts.app')

@section('title', 'Edit Course – EduReg')
@section('page-title', 'Edit Course')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Course</h2>
    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Courses
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header">
                <span class="fw-bold">Editing: {{ $course->course_name }}</span>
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

                <form action="{{ route('courses.update', $course->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="course_name" class="form-label">Course Name <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="course_name"
                            name="course_name"
                            class="form-control @error('course_name') is-invalid @enderror"
                            value="{{ old('course_name', $course->course_name) }}"
                            required>
                        @error('course_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="course_code" class="form-label">Course Code <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="course_code"
                            name="course_code"
                            class="form-control @error('course_code') is-invalid @enderror"
                            value="{{ old('course_code', $course->course_code) }}"
                            required>
                        @error('course_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="credits" class="form-label">Credits <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            id="credits"
                            name="credits"
                            class="form-control @error('credits') is-invalid @enderror"
                            value="{{ old('credits', $course->credits) }}"
                            min="1" max="10"
                            required>
                        @error('credits')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="4">{{ old('description', $course->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle-fill me-1"></i> Update Course
                        </button>
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection