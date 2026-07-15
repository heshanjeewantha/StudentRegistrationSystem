# Software Engineer Intern Assessment Document
## Student Course Registration System (EduReg)

---

## 1. System Architecture

The Student Course Registration System (EduReg) is implemented using the **Model-View-Controller (MVC)** architectural pattern in Laravel 11. MVC separates the system concerns into three interconnected components:

1. **Models (`App\Models`)**:
   - Represents the business domain data and relationships.
   - Encapsulates database tables (`users`, `students`, `courses`, and `registrations`) using Eloquent ORM.
   - Declares relationships like `Student hasMany Registration` and `Registration belongsTo Course` to fetch data cleanly.

2. **Controllers (`App\Http\Controllers`)**:
   - Acts as an intermediary between user inputs and database updates.
   - `StudentController` & `CourseController` manage CRUD operations for admins.
   - `RegistrationController` provides the admin dashboard statistics and registration logic.
   - `StudentPortalController` manages courses available for registration, registered lists, dropping courses, and CSV spreadsheet streaming.

3. **Views (`resources/views`)**:
   - Renders the interactive frontend interface using Blade Templating.
   - Employs Bootstrap 5, custom color configurations, responsive layouts, and interactive feedback modals.

---

## 2. Database Design

The relational database schema is structured for complete data integrity, referencing, and automatic cleanup of orphans through database constraints:

### Entities & Relationships
- **Students Table**: Holds personal student records (name, email, phone). The email column is unique.
- **Courses Table**: Holds details of available classes (name, code, credits, description).
- **Registrations Table**: A many-to-many junction table linking a student to a course. It maintains foreign key integrity with:
  - `student_id` referencing `students.id` with `onDelete('cascade')`.
  - `course_id` referencing `courses.id` with `onDelete('cascade')`.
  - `registered_at` timestamp.

### ER Diagram Description
- **One User** can be optionally linked to **One Student** via the common unique field `email`.
- **One Student** can have **Many Registrations**.
- **One Course** can have **Many Registrations**.

---

## 3. Assumptions Made During Development

1. **User Roles**: The database `users` table utilizes a `role` field with values `'admin'` and `'student'`. Setting `role => 'admin'` unlocks complete administrative controls (managing all databases, search, exports). Users with `'student'` are routed directly to the Student Portal.
2. **Profile Syncing**: When a user registers a new account through the portal, it is assumed they are a student. The registration controller automatically creates a corresponding profile in the `students` table using their name and email.
3. **No Double Registration**: A student cannot enroll in the same course twice. The controller validates this junction constraint database-side and redirects back with inline feedback.
4. **Excel Compatibility**: CSV downloads are formatted with the UTF-8 Byte Order Mark (BOM) to guarantee clean import formatting when opened in Microsoft Excel.
5. **Print Stylesheets**: A custom CSS `@media print` style is loaded, automatically hiding navigation bars and buttons when the student selects "Print / Save PDF" to generate a clean PDF receipt.
