<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with sample data.
     */
    public function run(): void
    {
        // ── Admin / demo user ──────────────────────────────────────────────────
        User::factory()->create([
            'name'     => 'Admin User',
            'email'    => 'admin@edureg.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ── Sample Students ────────────────────────────────────────────────────
        $students = Student::insert([
            ['student_name' => 'Aanya Silva',    'email' => 'aanya@university.edu',  'phone' => '+94 77 111 2233', 'created_at' => now(), 'updated_at' => now()],
            ['student_name' => 'Bhanu Perera',   'email' => 'bhanu@university.edu',  'phone' => '+94 71 223 4455', 'created_at' => now(), 'updated_at' => now()],
            ['student_name' => 'Chamara De Silva','email' => 'chamara@university.edu','phone' => '+94 76 334 5566', 'created_at' => now(), 'updated_at' => now()],
            ['student_name' => 'Dilani Fernando', 'email' => 'dilani@university.edu', 'phone' => '+94 72 445 6677', 'created_at' => now(), 'updated_at' => now()],
            ['student_name' => 'Eshan Jayawardena','email'=>'eshan@university.edu',  'phone' => '+94 75 556 7788', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Create student user logins
        $studentLogins = [
            ['name' => 'Aanya Silva',     'email' => 'aanya@university.edu'],
            ['name' => 'Bhanu Perera',    'email' => 'bhanu@university.edu'],
            ['name' => 'Chamara De Silva', 'email' => 'chamara@university.edu'],
            ['name' => 'Dilani Fernando',  'email' => 'dilani@university.edu'],
            ['name' => 'Eshan Jayawardena','email' => 'eshan@university.edu'],
        ];

        foreach ($studentLogins as $login) {
            User::factory()->create([
                'name'     => $login['name'],
                'email'    => $login['email'],
                'password' => Hash::make('password'),
                'role'     => 'student',
            ]);
        }

        // ── Sample Courses ────────────────────────────────────────────────────
        Course::insert([
            ['course_name' => 'Introduction to Computer Science', 'course_code' => 'CS101', 'credits' => 3, 'description' => 'Fundamentals of computing and programming.', 'created_at' => now(), 'updated_at' => now()],
            ['course_name' => 'Database Management Systems',      'course_code' => 'CS201', 'credits' => 4, 'description' => 'Relational databases, SQL, and database design.', 'created_at' => now(), 'updated_at' => now()],
            ['course_name' => 'Web Development',                  'course_code' => 'CS202', 'credits' => 3, 'description' => 'HTML, CSS, JavaScript, and PHP frameworks.', 'created_at' => now(), 'updated_at' => now()],
            ['course_name' => 'Software Engineering',             'course_code' => 'CS301', 'credits' => 4, 'description' => 'SDLC, design patterns, and Agile methodologies.', 'created_at' => now(), 'updated_at' => now()],
            ['course_name' => 'Data Structures & Algorithms',     'course_code' => 'CS203', 'credits' => 4, 'description' => 'Arrays, trees, graphs, sorting, and searching.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Sample Registrations ──────────────────────────────────────────────
        $studentIds = Student::pluck('id')->toArray();
        $courseIds  = Course::pluck('id')->toArray();

        $registrations = [
            [$studentIds[0], $courseIds[0]],
            [$studentIds[0], $courseIds[1]],
            [$studentIds[0], $courseIds[2]],
            [$studentIds[1], $courseIds[0]],
            [$studentIds[1], $courseIds[3]],
            [$studentIds[2], $courseIds[1]],
            [$studentIds[2], $courseIds[4]],
            [$studentIds[3], $courseIds[2]],
            [$studentIds[3], $courseIds[0]],
            [$studentIds[4], $courseIds[3]],
        ];

        foreach ($registrations as [$sid, $cid]) {
            Registration::create([
                'student_id'    => $sid,
                'course_id'     => $cid,
                'registered_at' => now()->subDays(rand(1, 30)),
            ]);
        }
    }
}
