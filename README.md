# HR CRUD

A simple Human Resource Management System built with CodeIgniter 3 and PostgreSQL.

## Features

- **Employee Management** — Add, edit, delete, and search employee data with department filter
- **Department Management** — Create, update, and delete departments
- **Attendance Tracking** — View attendance records and import data from Excel (.xlsx)

## Tech Stack

| Layer      | Technology                          |
| ---------- | ----------------------------------- |
| Framework  | CodeIgniter 3                       |
| Database   | PostgreSQL (UUID primary keys)      |
| Frontend   | Bootstrap 4.6, Font Awesome 5       |
| Font       | Google Fonts (Inter)                |
| Excel      | PhpSpreadsheet 1.29                 |
| Server     | Laragon (Nginx + PHP)               |

## Requirements

- PHP >= 7.4.33
- PostgreSQL
- Composer
- Laragon (or any local server with Nginx)

## Installation

1. **Clone the repository**

   ```bash
   git clone https://github.com/cikalchievoart/hr-crud.git
   cd hr-crud
   ```

2. **Install dependencies**

   ```bash
   composer install
   ```

3. **Create PostgreSQL database**

   ```sql
   CREATE DATABASE hr_database;
   ```

   Make sure the `uuid-ossp` extension is enabled:

   ```sql
   CREATE EXTENSION IF NOT EXISTS "uuid-ossp";
   ```

4. **Configure database**

   Edit `application/config/database.php`:

   ```php
   'hostname' => 'localhost',
   'username' => 'postgres',
   'password' => '',
   'database' => 'hr_database',
   'dbdriver' => 'postgre',
   ```

5. **Run migrations**

   Open your browser and navigate to:

   ```
   http://hr-crud.test/migrate
   ```

   This will create the `department`, `employee`, and `attendance` tables.

6. **Access the application**

   ```
   http://hr-crud.test/
   ```

## Project Structure

```
hr-crud/
├── application/
│   ├── config/
│   │   ├── database.php          # Database configuration
│   │   ├── migration.php         # Migration settings
│   │   └── routes.php            # URL routing
│   ├── controllers/
│   │   ├── Welcome.php           # Landing page
│   │   ├── Employee.php          # Employee CRUD
│   │   ├── Department.php        # Department CRUD
│   │   ├── Attendance.php        # Attendance + Excel import
│   │   └── Migrate.php           # Database migration runner
│   ├── migrations/
│   │   ├── 20260523000001_create_department_table.php
│   │   ├── 20260523000002_create_employee_table.php
│   │   └── 20260523000003_create_attendance_table.php
│   ├── models/
│   │   ├── Department_model.php
│   │   ├── Employee_model.php
│   │   └── Attendance_model.php
│   └── views/
│       ├── templates/
│       │   └── _navbar.php       # Shared navbar (sticky)
│       ├── landing.php           # Home page
│       ├── employee.php          # Employee list + modals
│       ├── department.php        # Department list + modals
│       ├── attendance.php        # Attendance list + import modal
│       └── attendance_preview.php # Excel import preview
├── assets/
│   └── img/
│       ├── logo_putih.png        # Navbar logo (white)
│       └── logo_warna.png        # Favicon (colored)
├── system/                       # CodeIgniter core
├── composer.json
└── index.php
```

## Database Schema

```
department
├── id          UUID (PK, auto-generated)
└── dept_name   VARCHAR(50)

employee
├── id          UUID (PK, auto-generated)
├── nik         VARCHAR(13) UNIQUE
├── full_name   VARCHAR(50)
├── dept_id     UUID (FK → department.id)
├── designation VARCHAR(50)
├── gender      ENUM (male, female)
├── birth_place VARCHAR(50)
├── birth_date  DATE
├── phone_no    VARCHAR(13)
├── join_date   DATE
└── join_end    DATE

attendance
├── id          UUID (PK, auto-generated)
├── employee_id UUID (FK → employee.id)
├── time_in     TIMESTAMP
└── time_out    TIMESTAMP
```

## Routes

| Method | URL                        | Description               |
| ------ | -------------------------- | ------------------------- |
| GET    | `/`                        | Landing page              |
| GET    | `/employee`                | Employee list             |
| POST   | `/employee/store`          | Create employee           |
| POST   | `/employee/update/{id}`    | Update employee           |
| GET    | `/employee/delete/{id}`    | Delete employee           |
| GET    | `/department`              | Department list           |
| POST   | `/department/store`        | Create department         |
| POST   | `/department/update/{id}`  | Update department         |
| GET    | `/department/delete/{id}`  | Delete department         |
| GET    | `/attendance`              | Attendance list           |
| POST   | `/attendance/import`       | Upload Excel for preview  |
| POST   | `/attendance/submit_import`| Save imported data to DB  |

## Excel Import Format

The attendance import requires an `.xlsx` file with 3 columns:

| employee_id   | time_in             | time_out            |
| ------------- | ------------------- | ------------------- |
| 1234567890123 | 2026-05-23 08:00:00 | 2026-05-23 17:00:00 |

> `employee_id` column must contain the employee's 13-digit NIK.

## License

MIT
