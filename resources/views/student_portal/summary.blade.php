@extends('layouts.app')

@section('title', 'Registration Summary – EduReg')
@section('page-title', 'Registration Summary')

@section('content')

<div class="page-header">
    <h2><i class="bi bi-file-earmark-bar-graph-fill me-2 text-primary"></i>Registration Summary Report</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('student.export-csv') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel (CSV)
        </a>
        <button onclick="window.print();" class="btn btn-outline-primary">
            <i class="bi bi-printer-fill me-1"></i> Print / Save PDF
        </button>
    </div>
</div>

<div class="row">
    <div class="col-12">
        {{-- Student Profile Summary Header --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="d-flex align-items-center justify-content-center rounded-circle"
                             style="width:70px;height:70px;background:var(--primary-light);font-size:1.8rem;font-weight:800;color:var(--primary-dark);">
                            {{ strtoupper(substr($student->student_name, 0, 1)) }}
                        </div>
                    </div>
                    <div class="col">
                        <h4 class="fw-bold mb-1 text-dark">{{ $student->student_name }}</h4>
                        <p class="text-muted mb-0 small">Email: {{ $student->email }} | Phone: {{ $student->phone }}</p>
                    </div>
                    <div class="col-auto text-end">
                        <span class="text-muted small">Report generated on:</span>
                        <div class="fw-bold text-dark">{{ now()->format('d M Y, h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Registered Courses list --}}
        <div class="card">
            <div class="card-header bg-white">
                <span class="fw-bold text-dark">Enrollment Summary Details</span>
            </div>
            <div class="card-body p-0">
                @if($student->registrations->isEmpty())
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-clipboard-x" style="font-size:2.5rem;opacity:.35;"></i>
                        <p class="mt-3 mb-0">You are not registered in any courses.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Registration ID</th>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Credits</th>
                                    <th>Registered Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->registrations as $reg)
                                <tr>
                                    <td>#{{ $reg->id }}</td>
                                    <td>
                                        <span class="badge rounded-pill" style="background:var(--primary-light);color:var(--primary-dark);">
                                            {{ $reg->course->course_code }}
                                        </span>
                                    </td>
                                    <td class="fw-semibold text-dark">{{ $reg->course->course_name }}</td>
                                    <td>{{ $reg->course->credits }} Credits</td>
                                    <td>{{ \Carbon\Carbon::parse($reg->registered_at)->format('d M Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-light fw-bold text-dark">
                                    <td colspan="3" class="text-end">Total Registered Credits:</td>
                                    <td colspan="2">{{ $totalCredits }} Credits</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @media print {
        #sidebar { display: none !important; }
        #main-content { margin-left: 0 !important; }
        #topbar { display: none !important; }
        .page-header { margin-bottom: 2rem !important; }
        .page-header .btn, .page-header a { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .table-bordered th, .table-bordered td { border: 1px solid #000 !important; }
    }
</style>
@endpush

@endsection
