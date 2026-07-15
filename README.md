# 🎓 EduReg – Student Course Registration System

EduReg is a comprehensive, modern, and responsive web application designed for students to register for academic courses and for administrators to manage student databases, course offerings, and enrollment records. Built with **PHP (Laravel 11)**, **MySQL**, and styled with a premium custom **Bootstrap 5** theme.

---

## 🚀 Key Features

### 👨‍🎓 Student Module
- **Dashboard Summary**: Instant statistics showing registered courses, earned credits, and recent registrations.
- **Browse Course Catalog**: View all available courses with searchable queries and pagination.
- **Interactive Registration**: Register for one or more courses dynamically. Includes checks to prevent double registration.
- **Drop/Remove Courses**: Unenroll from a course directly from the "My Courses" portal.
- **Registration Summary**: View a detailed enrollment summary.
- **CSV & Print Export**: Export registration summaries directly to Excel (CSV) or trigger a print-friendly style to save as PDF.

### 🔑 Admin Module
- **Admin Dashboard**: Overview statistics of the entire system (total students, courses, enrollments) and a live recent registrations feed.
- **Student Database Management (CRUD)**: Create, view profiles, edit details, and delete students. Deleting a student automatically handles cascade deletions of their registrations.
- **Course Catalog Management (CRUD)**: Add, edit, and delete courses.
- **Master Registration List**: View and search all registrations in the system across student names and course codes.
- **Master Export**: Download the complete list of system registrations as a CSV spreadsheet.

---

## 🛠️ Technology Stack
- **Framework**: Laravel 11.x (PHP 8.2+)
- **Database**: MySQL 8.x / MariaDB
- **Frontend Styling**: Bootstrap 5 + Bootstrap Icons + Custom glassmorphism variables
- **Fonts**: Google Fonts (Inter)
- **Authentication**: Laravel Breeze (Clean Bootstrap implementation)

---

## 📋 Database Design

EduReg uses a highly structured relational database with appropriate foreign keys and cascade actions.

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | student"
        timestamp created_at
    }
    students {
        bigint id PK
        string student_name
        string email UK
        string phone
        timestamp created_at
    }
    courses {
        bigint id PK
        string course_name
        string course_code UK
        int credits
        text description
        timestamp created_at
    }
    registrations {
        bigint id PK
        bigint student_id FK
        bigint course_id FK
        timestamp registered_at
        timestamp created_at
    }
    
    students ||--o{ registrations : "registers"
    courses ||--o{ registrations : "includes"
    users |o--o| students : "associated by email"
```

### Table Schema Details:
1. **`users`**: Manages credentials and system access roles.
2. **`students`**: Contains personal information. Linked to `users` via the unique `email` column.
3. **`courses`**: Details course names, codes (unique), and credit hours.
4. **`registrations`**: Many-to-many junction table connecting students and courses with cascade rules.

---

## 🏛️ System Architecture

EduReg follows the classic MVC (Model-View-Controller) architecture:
- **Models (`App\Models`)**: Eloquent models (`User`, `Student`, `Course`, `Registration`) representing database schema, attributes, and relationships.
- **Controllers (`App\Http\Controllers`)**:
  - `StudentPortalController`: Controls all student workflows (courses list, enrollment logic, summary, and CSV export).
  - `StudentController` & `CourseController`: Manages core admin CRUD capabilities.
  - `RegistrationController`: Master dashboard and registry controls.
- **Views (`resources/views`)**: Tailwind-compiled resources for auth layouts and an interactive Bootstrap 5 layout (`layouts/app.blade.php`) utilizing sidebar navigation and dynamic section yields.

---

## 💡 Assumptions Made during Development

1. **Email Association**: It is assumed that the `email` field is the unique identifier linking a registered `user` to their matching profile in the `students` database. Registering an account automatically initializes an associated Student profile.
2. **Authentication Simplicity**: Breeze is used to provide robust login, registration, and password update security out-of-the-box.
3. **Admin Pre-Seeding**: A master administrator account is seeded by default.
4. **Credits System**: Each course has a credit score between 1 and 10, validated dynamically.

---

## ⚙️ Setup & Installation Instructions

Follow these steps to run the project locally:

### 1. Prerequisites
Ensure you have the following installed:
- PHP 8.2 or newer
- Composer
- MySQL Server

### 2. Clone and Configure
- Set up your local directory.
- Open your `.env` file and configure your database connection parameters:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306 # Adjust to your local MySQL port (seeder default is 3309)
DB_DATABASE=student_registration
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Dependencies
Install composer libraries and dependencies:
```bash
composer install
```

### 4. Database Setup
Create the database in MySQL and run:
```bash
php artisan migrate:fresh --seed
```

### 5. Launch the Application
Start the development server:
```bash
php artisan serve
```
Open [http://localhost:8000](http://localhost:8000) in your web browser.

---

## 🔑 Demo Access Credentials

### 👨‍💼 Administrator Account
- **Email**: `admin@edureg.com`
- **Password**: `password`

### 👨‍🎓 Student Accounts
Any of the following student logins can be accessed with the password: `password`.
- `aanya@university.edu`
- `bhanu@university.edu`
- `chamara@university.edu`
- `dilani@university.edu`
- `eshan@university.edu`
