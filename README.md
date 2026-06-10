# Leave & Attendance Management System

A comprehensive **Leave & Attendance Management System** built with **Laravel 13**, **Bootstrap 5**, and **SQLite**. This application streamlines employee leave requests, attendance tracking, holiday management, and reporting for organizations of all sizes.

---

## Features

### Role-Based Access Control
| Role | Permissions |
|------|------------|
| **Admin** | Full system access — manage users, leave types, holidays, attendance, reports, settings |
| **HR** | Manage users, leave types, holidays, approve leave, view reports, manage attendance |
| **Manager** | Approve/reject leave for team members, view reports |
| **Employee** | Apply for leave, view own attendance and leave history |

### Leave Management
- Apply for leave with date range and reason
- Leave types: Casual, Sick, Annual, Maternity, Paternity, Unpaid
- Working day calculation (auto-excludes weekends & holidays)
- Overlap detection prevents double-booking
- Manager approval/rejection workflow with rejection reason
- Cancel own pending or approved leaves
- Leave balance tracking per type

### Attendance Tracking
- Manual check-in / check-out with timestamp
- Late arrival detection (after 9:15 AM)
- Holiday auto-detection on check-in
- HR/Admin can override attendance status
- Bulk mark absentees for the day
- Status: Present, Late, Absent, Half-day, Holiday

### Holiday Calendar
- Admin-managed holiday list
- Recurring holidays (auto-applied every year)
- Holidays auto-excluded from leave day calculations

### Reports
- **Leave Report** — filterable by employee, status, date range
- **Attendance Report** — filterable by employee, status, date range

### Dashboard
- Role-specific dashboards with stat cards
- Admin/HR: Total users, pending leaves, today's present/absent counts
- Manager: Team size, pending approvals
- Employee: My leaves, pending, approved counts
- Quick actions: Apply for leave, Check-in/out

### Notifications
- Notification center with bell icon
- Mark individual or all notifications as read

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | Laravel 13.x (PHP 8.3+) |
| **Frontend** | Bootstrap 5 + Vite |
| **Database** | SQLite (dev) / MySQL (production) |
| **Auth** | Laravel UI (Bootstrap scaffolding) |
| **Roles & Permissions** | Spatie Laravel Permission v8 |
| **Testing** | PHPUnit 12.x |

---

## Installation

### Prerequisites
- PHP 8.3+
- Composer
- Node.js & NPM

### Setup

```bash
# Clone the repository
git clone https://github.com/MinhaulMahmud/Leave-Attendance-Management-System.git
cd Leave-Attendance-Management-System

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
npm install autoprefixer

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations and seed data
php artisan migrate --seed

# Build frontend assets
npm run build

# Start the development server
php artisan serve
```

### Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | `admin@example.com` | `password` |
| **HR** | `hr@example.com` | `password` |
| **Manager** | `manager@example.com` | `password` |
| **Employee** | `alice.johnson@example.com` | `password` |

---

## Database Schema

### Tables

| Table | Key Columns |
|-------|------------|
| `users` | id, name, email, password, department_id, manager_id, role |
| `departments` | id, name, head_id |
| `leave_types` | id, name, days_allowed, is_paid |
| `leave_requests` | id, user_id, leave_type_id, from_date, to_date, status, reason, approved_by, rejected_by |
| `attendances` | id, user_id, date, check_in, check_out, status, notes |
| `holidays` | id, name, date, is_recurring |
| `roles` | Spatie permission package |
| `permissions` | Spatie permission package |
| `notifications` | id, type, notifiable_id, data, read_at |

### Entity Relationships

```
User ──belongs_to──> Department
User ──belongs_to──> User (manager)
User ──has_many──> LeaveRequest
User ──has_many──> Attendance
LeaveRequest ──belongs_to──> LeaveType
LeaveRequest ──belongs_to──> User (approver/rejecter)
Attendance ──belongs_to──> User
Department ──has_many──> Users
Department ──belongs_to──> User (head)
```

---

## API Routes

### Authentication
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/login` | Login page |
| POST | `/login` | Authenticate user |
| POST | `/logout` | Logout user |


### Dashboard
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/home` | Role-based dashboard |
| GET | `/dashboard` | Dashboard (alias) |

### Leave Requests
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/leave-requests` | List leave requests |
| GET | `/leave-requests/create` | Apply for leave form |
| POST | `/leave-requests` | Submit leave request |
| POST | `/leave-requests/{id}/approve` | Approve leave |
| POST | `/leave-requests/{id}/reject` | Reject leave (with reason) |
| POST | `/leave-requests/{id}/cancel` | Cancel leave |

### Attendance
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/attendances` | View attendance records |
| POST | `/attendances/check-in` | Check in |
| POST | `/attendances/check-out` | Check out |
| POST | `/attendances/{id}/override` | Override attendance (HR/Admin) |
| POST | `/attendances/mark-absentees` | Mark all absentees (HR/Admin) |

### Reports
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/reports/leave` | Leave report with filters |
| GET | `/reports/attendance` | Attendance report with filters |

### Notifications
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/notifications` | View notifications |
| POST | `/notifications/{id}/read` | Mark notification as read |
| POST | `/notifications/mark-all-read` | Mark all as read |

### Admin (HR/Admin only)
| Method | URI | Description |
|--------|-----|-------------|
| GET/POST | `/admin/users` | List/Create users |
| PUT/DELETE | `/admin/users/{id}` | Update/Delete user |
| GET/POST | `/admin/leave-types` | List/Create leave types |
| PUT/DELETE | `/admin/leave-types/{id}` | Update/Delete leave type |
| GET/POST | `/admin/holidays` | List/Create holidays |
| PUT/DELETE | `/admin/holidays/{id}` | Update/Delete holiday |

---

## Testing

The project includes **68 feature tests** covering all core functionality.

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage report
php artisan test --coverage
```

### Test Coverage Areas
- Authentication (login, logout, registration)
- Role-based dashboard access
- Leave request CRUD and approval workflow
- Attendance check-in/out and HR override
- Admin user, leave type, and holiday management
- Reports with filtering
- Middleware and permission enforcement

---

## Directory Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── HolidayController.php
│   │   │   ├── LeaveTypeController.php
│   │   │   └── UserController.php
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   ├── RegisterController.php
│   │   │   ├── ForgotPasswordController.php
│   │   │   ├── ResetPasswordController.php
│   │   │   ├── ConfirmPasswordController.php
│   │   │   └── VerificationController.php
│   │   ├── AttendanceController.php
│   │   ├── DashboardController.php
│   │   ├── HomeController.php
│   │   ├── LeaveRequestController.php
│   │   ├── NotificationController.php
│   │   └── ReportController.php
│   └── Middleware/
│       └── CheckRole.php
├── Models/
│   ├── Attendance.php
│   ├── Department.php
│   ├── Holiday.php
│   ├── LeaveRequest.php
│   ├── LeaveType.php
│   └── User.php
database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   ├── 0001_01_01_000002_create_jobs_table.php
│   ├── 2026_06_10_175615_create_permission_tables.php
│   ├── 2026_06_11_000001_create_departments_table.php
│   ├── 2026_06_11_000002_add_department_manager_to_users.php
│   ├── 2026_06_11_000003_create_leave_types_table.php
│   ├── 2026_06_11_000004_create_leave_requests_table.php
│   ├── 2026_06_11_000005_create_attendances_table.php
│   ├── 2026_06_11_000006_create_holidays_table.php
│   └── 2026_06_10_184008_create_notifications_table.php
├── factories/
│   ├── DepartmentFactory.php
│   └── UserFactory.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── HolidaySeeder.php
    └── RoleSeeder.php
resources/views/
├── admin/
│   ├── holidays/index.blade.php
│   ├── leave-types/index.blade.php
│   └── users/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
├── auth/
│   ├── login.blade.php
│   ├── register.blade.php
│   ├── verify.blade.php
│   └── passwords/
├── layouts/app.blade.php
├── leave-requests/
│   ├── index.blade.php
│   └── create.blade.php
├── attendances/index.blade.php
├── reports/
│   ├── leave.blade.php
│   └── attendance.blade.php
├── notifications/index.blade.php
├── home.blade.php
└── welcome.blade.php
tests/
├── Feature/
│   ├── AdminHolidayTest.php
│   ├── AdminLeaveTypeTest.php
│   ├── AdminUserTest.php
│   ├── AttendanceTest.php
│   ├── AuthTest.php
│   ├── DashboardTest.php
│   ├── LeaveRequestTest.php
│   ├── MiddlewareTest.php
│   └── ReportTest.php
└── Unit/
    └── ExampleTest.php
```

---

## Configuration

### Database
The project defaults to **SQLite** for development. To switch to MySQL:

1. Update `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lams
DB_USERNAME=root
DB_PASSWORD=
```

2. Create the MySQL database:
```sql
CREATE DATABASE lams CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Run migrations:
```bash
php artisan migrate --seed
```

### Mail
Email notifications can be configured in `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

---

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## License

This project is licensed under the MIT License.

---

## Author

**Minhaul Mahmud**
- GitHub: [@MinhaulMahmud](https://github.com/MinhaulMahmud)
