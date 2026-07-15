<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\RegistrationController;
use App\Models\Student;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentPortalController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (Auth::user()->isStudent()) {
        return redirect()->route('student.dashboard');
    }

    $totalStudents     = Student::count();
    $totalCourses      = Course::count();
    $totalRegistrations = Registration::count();
    $recentRegistrations = Registration::with(['student', 'course'])
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalStudents',
        'totalCourses',
        'totalRegistrations',
        'recentRegistrations'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // Admin-only middleware could be added here, but check role inside resources or rely on routes
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('registrations', RegistrationController::class)->except(['edit', 'update']);

    // CSV export for Admin Registrations list
    Route::get('/admin/export-registrations', function() {
        if (!Auth::user()->isAdmin()) { abort(403); }
        $registrations = Registration::with(['student', 'course'])->latest()->get();

        $filename = "all_registrations_" . now()->format('Y-m-d') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        return response()->stream(function() use ($registrations) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ["Registration ID", "Student Name", "Student Email", "Course Name", "Course Code", "Credits", "Registered Date"]);

            foreach ($registrations as $reg) {
                fputcsv($file, [
                    $reg->id,
                    $reg->student->student_name ?? 'N/A',
                    $reg->student->email ?? 'N/A',
                    $reg->course->course_name ?? 'N/A',
                    $reg->course->course_code ?? 'N/A',
                    $reg->course->credits ?? 0,
                    $reg->registered_at
                ]);
            }
            fclose($file);
        }, 200, $headers);
    })->name('admin.export-registrations');

});

// Student portal routes
Route::middleware(['auth'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/courses', [StudentPortalController::class, 'availableCourses'])->name('courses');
    Route::get('/my-courses', [StudentPortalController::class, 'myCourses'])->name('my-courses');
    Route::post('/register', [StudentPortalController::class, 'registerCourse'])->name('register-course');
    Route::post('/remove', [StudentPortalController::class, 'removeCourse'])->name('remove-course');
    Route::get('/summary', [StudentPortalController::class, 'summary'])->name('summary');
    Route::get('/export-csv', [StudentPortalController::class, 'exportCsv'])->name('export-csv');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
