<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Registration;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentPortalController extends Controller
{
    private function getStudent()
    {
        $student = Auth::user()->student;
        if (!$student) {
            $student = Student::create([
                'student_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => 'Not Provided',
            ]);
        }
        return $student;
    }

    public function dashboard()
    {
        $student = $this->getStudent();
        $registrationsCount = $student->registrations()->count();
        $totalCredits = $student->registrations->sum(fn($r) => $r->course->credits);
        
        $recentRegistrations = $student->registrations()
            ->with('course')
            ->latest()
            ->take(5)
            ->get();

        return view('student_portal.dashboard', compact('student', 'registrationsCount', 'totalCredits', 'recentRegistrations'));
    }

    public function availableCourses(Request $request)
    {
        $student = $this->getStudent();
        $search = $request->input('search');
        $sortBy = $request->input('sort_by', 'course_name');
        $sortOrder = $request->input('sort_order', 'asc');

        if (!in_array($sortBy, ['course_name', 'course_code', 'credits'])) {
            $sortBy = 'course_name';
        }
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'asc';
        }

        $courses = Course::when($search, function ($query) use ($search) {
            $query->where('course_name', 'like', "%{$search}%")
                  ->orWhere('course_code', 'like', "%{$search}%");
        })
        ->orderBy($sortBy, $sortOrder)
        ->paginate(6)
        ->withQueryString();

        $registeredCourseIds = $student->registrations()->pluck('course_id')->toArray();

        return view('student_portal.available_courses', compact('courses', 'search', 'sortBy', 'sortOrder', 'registeredCourseIds'));
    }

    public function myCourses()
    {
        $student = $this->getStudent();
        $registrations = $student->registrations()->with('course')->latest()->get();
        return view('student_portal.my_courses', compact('registrations'));
    }

    public function registerCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        $student = $this->getStudent();
        $courseId = $request->course_id;

        $exists = Registration::where('student_id', $student->id)
            ->where('course_id', $courseId)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You are already registered for this course.');
        }

        Registration::create([
            'student_id' => $student->id,
            'course_id' => $courseId,
            'registered_at' => now(),
        ]);

        return back()->with('success', 'Course registered successfully.');
    }

    public function removeCourse(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:registrations,id'
        ]);

        $student = $this->getStudent();
        $registration = Registration::where('id', $request->registration_id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $registration->delete();

        return back()->with('success', 'Course registration removed successfully.');
    }

    public function summary()
    {
        $student = $this->getStudent();
        $student->load('registrations.course');
        $totalCredits = $student->registrations->sum(fn($r) => $r->course->credits);
        return view('student_portal.summary', compact('student', 'totalCredits'));
    }

    public function exportCsv()
    {
        $student = $this->getStudent();
        $registrations = $student->registrations()->with('course')->get();

        $filename = "registrations_summary_" . strtolower(str_replace(' ', '_', $student->student_name)) . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($student, $registrations) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, ["Student Name", $student->student_name]);
            fputcsv($file, ["Student Email", $student->email]);
            fputcsv($file, ["Phone", $student->phone]);
            fputcsv($file, []);
            
            fputcsv($file, ["Registration ID", "Course Name", "Course Code", "Credits", "Registered Date"]);

            foreach ($registrations as $reg) {
                fputcsv($file, [
                    $reg->id,
                    $reg->course->course_name,
                    $reg->course->course_code,
                    $reg->course->credits,
                    $reg->registered_at
                ]);
            }
            
            fputcsv($file, []);
            fputcsv($file, ["", "", "Total Credits", $registrations->sum(fn($r) => $r->course->credits), ""]);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
