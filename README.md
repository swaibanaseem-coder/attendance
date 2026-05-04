# University Attendance Management System (ERP)

A comprehensive, dynamic, and role-based attendance management system designed for universities. This system streamlines the attendance tracking process for students, teachers, department heads, and directors.

## Project Vision
Everything in this system is dynamic and database-driven. Admin/SuperAdmin users manage all settings, roles, and pages through an intuitive admin panel, ensuring no hardcoded dependencies and maximum flexibility.

## Core Features
- **Dynamic Sidebar:** Navigation menu is generated based on user roles and page permissions stored in the database.
- **Dynamic Page Control:** SuperAdmins can create new pages, assign URLs, and set icons dynamically.
- **Role-Based Access Control (RBAC):** Every role (Student, Teacher, HOD, Director, etc.) is dynamic and controllable.
- **User Management:** Multiple users can be created for each role as per university requirements.
- **Academic Hierarchy:** Management of Departments, Courses, subjects, Sessions, and Sections.

## Page-by-Page Details

| Page | One-Line Detail | Key Features |
| :--- | :--- | :--- |
| **Login** | Secure entry point for all system users. | Authentication, Role-based redirection, Password hashing. |
| **Registration** | Account creation portal for new users. | Role selection, Identity validation (CNIC/ID). |
| **Dashboard** | Centralized overview of system statistics. | Role-specific metrics, Dynamic counts. |
| **Manage Faculty** | Complete management of teaching staff. | CRUD operations, Department assignment. |
| **Manage Students** | Comprehensive student record repository. | Registration tracking, Academic history link. |
| **Manage Courses** | Structure for university academic programs. | Program creation, Departmental links. |
| **Manage Subjects** | Syllabus and subject credit management. | Subject definitions, Course mapping. |
| **Manage Enrollments**| Linking students to specific sections. | Section assignments, Enrollment tracking. |
| **Manage Assignments**| Teacher-Subject-Section mapping logic. | Faculty allocation, Subject scheduling. |
| **Manage Timetable** | Classroom and lecture scheduling. | Time slot allocation, Venue management. |
| **Activity Logs** | Audit trail for all system interactions. | Action tracking, User monitoring. |
| **Defaulter List** | Automated tracking of low attendance. | Percentage filtering, Student identification. |
| **Mark Attendance** | Daily presence marking for teachers. | Section filtering, Status toggles (P/A/L). |
| **Attendance Reports**| Historical data analysis for faculty. | Subject-wise history, Date-range filtering. |
| **Dept Reports** | High-level analytics for HODs/Directors. | Department-wide trends, Performance metrics. |
| **My Attendance** | Student's personal presence dashboard. | Attendance percentage, Visual progress. |

| **Manage Pages** | Dynamic UI and Menu management. | Page creation, URL mapping, Icon settings. |
| **Manage Roles** | System role and permission control. | Role definitions, Permission assignment. |
| **Manage Users** | Global account and status management. | User suspension, Password resets. |

## Suggested Enhancements (Missing Features)
*Suggestions are limited to existing pages to improve functionality.*


- **Defaulter List:** Integrated email/SMS notification system to automatically alert parents of low attendance.
- **Mark Attendance:** Add QR Code support for faster, contact-less attendance.
- **Reports:** Add "Export to PDF/Excel" functionality for all reporting pages.


## Cleanup
Removed all temporary files (`check_fks.php`, `dump.json`, `dump_pages.php`, etc.) to ensure a clean production-ready codebase.
