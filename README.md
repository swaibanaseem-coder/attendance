# 🎓 University Attendance Management System (ERP)

![Build Status](https://img.shields.io/badge/Build-Success-brightgreen)
![Version](https://img.shields.io/badge/Version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-8.x-indigo)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)

A professional, automated, web-based ERP system designed to streamline and modernize attendance tracking in higher education institutions. This system eliminates manual paperwork through a robust, role-based, and database-driven architecture.

---

## 📸 Screenshots (Placeholders)
| Dashboard Overview | Faculty Module | Student Portal |
| :---: | :---: | :---: |
| ![Dashboard](https://via.placeholder.com/400x250?text=Dashboard+Overview) | ![Faculty](https://via.placeholder.com/400x250?text=Faculty+Mark+Attendance) | ![Student](https://via.placeholder.com/400x250?text=Student+Progress+Portal) |

---

## 🚀 Key Features

### 🛠 Administrative Control (Super Admin)
- **Dynamic UI Engine**: Manage sidebar menus, icons, and page URLs directly from the DB.
- **RBAC (Role-Based Access Control)**: Granular permission matrix for all system roles.
- **User Life-cycle**: Create, suspend, and manage status for all university stakeholders.
- **Audit Trails**: Detailed activity logs for every administrative action.

### 👨‍🏫 Faculty & HOD Features
- **Smart Attendance**: One-click attendance marking for assigned subjects and sections.
- **24h Policy**: Strict attendance editing window for data integrity.
- **Automated Defaulter List**: Instant generation of students falling below the 75% threshold.
- **Analytics**: Subject-wise and date-wise attendance trends and reports.

### 🎓 Student & Parent Portal
- **Presence Tracking**: Visual progress bars showing attendance percentage.
- **Timetable Access**: Real-time view of daily class schedules.
- **Faculty Contacts**: Direct access to subject teachers' professional profiles.

---

## 💻 Tech Stack
- **Frontend**: HTML5, CSS3 (Vanilla), Bootstrap 5, JavaScript (ES6+), Chart.js
- **Backend**: PHP (PDO for Secure DB queries)
- **Database**: MySQL (Relational Schema)
- **Environment**: XAMPP / WAMP / MAMP

---

## 📂 Project Structure
```text
attendance/
├── core/               # Database connection & shared logic
├── dashboard/          # Role-based modules
│   ├── admin/          # Institutional management
│   ├── faculty/        # Attendance & Reporting
│   ├── hod/            # Departmental analytics
│   ├── parent/         # Child monitoring
│   ├── student/        # Personal attendance tracking
│   └── super_admin/    # System settings & RBAC
├── db/                 # SQL Schema & Migrations
├── includes/           # Dynamic Header, Footer, Sidebar
└── assets/             # CSS, JS, and Media
```

---

## 🛠️ Installation & Setup
1. **Clone the Repository**:
   ```bash
   git clone https://github.com/yourusername/university-attendance-erp.git
   ```
2. **Setup Database**:
   - Open **PHPMyAdmin**.
   - Create a new database named `attendance_db`.
   - Import the `db/database_latest.sql` file.
3. **Configure Environment**:
   - Open `core/db.php`.
   - Update the database credentials (`host`, `dbname`, `username`, `password`) to match your local setup.
4. **Run Project**:
   - Move the folder to `C:/xampp/htdocs/`.
   - Start Apache and MySQL from XAMPP Control Panel.
   - Access via `http://localhost/attendance/`.

---

## 🔑 Default User Credentials
| Role | Email / ID | Password |
| :--- | :--- | :--- |
| **Super Admin** | `admin@university.edu` | `123456` |
| **Teacher** | `teacher@university.edu` | `123456` |
| **Student** | `student@university.edu` | `123456` |

---

## 🔮 Future Integrations
- [ ] **Biometric Support**: Fingerprint scanner integration for classroom entry.
- [ ] **RFID Scanning**: Automated attendance via student ID cards.
- [ ] **AI Forecasting**: Predictive analysis for potential student dropouts based on attendance patterns.
- [ ] **SMS Gateway**: Real-time alerts to parents for absent students.

---

## 📜 License
Distributed under the MIT License. See `LICENSE` for more information.
