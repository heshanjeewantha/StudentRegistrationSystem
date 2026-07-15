<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Display a listing of all registrations with optional search and pagination.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $registrations = Registration::with(['student', 'course'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('student', function ($q) use ($search) {
                    $q->where('student_name', 'like', "%{$search}%");
                })->orWhereHas('course', function ($q) use ($search) {
                    $q->where('course_name', 'like', "%{$search}%")
                      ->orWhere('course_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('registrations.index', compact('registrations', 'search'));
    }

    /**
     * Show the form for creating a new registration.
     */
    public function create()
    {
        $students = Student::orderBy('student_name')->get();
        $courses  = Course::orderBy('course_name')->get();

        return view('registrations.create', compact('students', 'courses'));
    }

    /**
     * Store a newly created registration in the database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id'  => 'required|exists:courses,id',
        ]);

        // Prevent duplicate registrations
        $exists = Registration::where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'course_id' => 'This student is already registered for the selected course.',
            ])->withInput();
        }

        Registration::create([
            'student_id'    => $validated['student_id'],
            'course_id'     => $validated['course_id'],
            'registered_at' => now(),
        ]);

        return redirect()->route('registrations.index')
            ->with('success', 'Student registered for course successfully.');
    }

    /**
     * Display the specified registration.
     */
    public function show(Registration $registration)
    {
        $registration->load(['student', 'course']);
        return view('registrations.show', compact('registration'));
    }

    /**
     * Remove the specified registration from the database.
     */
    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()->route('registrations.index')
            ->with('success', 'Registration removed successfully.');
    }
}