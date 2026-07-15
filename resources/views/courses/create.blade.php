@extends('layouts.app')

@section('title', 'Add Course – EduReg')
@section('page-title', 'Add Course')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-journal-plus me-2 text-primary"></i>Add New Course</h2>
    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Courses
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header">
                <span class="fw-bold">Course Details</span>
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

                <form action="{{ route('courses.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="course_name" class="form-label">Course Name <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="course_name"
                            name="course_name"
                            class="form-control @error('course_name') is-invalid @enderror"
                            value="{{ old('course_name') }}"
                            placeholder="e.g. Introduction to Computer Science"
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
                            value="{{ old('course_code') }}"
                            placeholder="e.g. CS101"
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
                            value="{{ old('credits') }}"
                            min="1" max="10"
                            placeholder="e.g. 3"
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
                            rows="4"
                            placeholder="Optional course description…">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-journal-check me-1"></i> Save Course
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