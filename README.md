# Student Complaint Portal

A web-based student complaint management system. Students submit a complaint, get a tracking ID and follow its status. The administration reviews all complaints in one dashboard and updates their status.

| | |
|---|---|
| **Submitted by** | Shameen |
| **Roll number** | S23BINFT1M01016 |
| **Semester** | 7th, 1M |
| **Session** | 2023-2027 |
| **Supervisor** | Ma'am Kainat |
| **Department** | Information Technology, Faculty of Computing |
| **University** | The Islamia University of Bahawalpur |

**Project report:** [PDF](docs/Student_Complaint_Portal_Report_S23BINFT1M01016.pdf) | [Word](docs/Student_Complaint_Portal_Report_S23BINFT1M01016.docx)

![Home page](docs/images/home.png)

## Features

- Complaint form with category, priority, subject and description
- Tracking ID and status: Pending, In Progress, Resolved or Rejected
- Search and status filter on the Track page
- Separate admin login, dashboard with counts, and status updates for admins only
- Input validation, hashed passwords and CSRF protection
- Works on phones and computers, and needs no internet once installed

The report lists the proposed features that are not built yet, such as file upload, remarks and email alerts.

![Admin dashboard](docs/images/dashboard.png)

## Technology

Laravel 13 (PHP), Blade, Bootstrap 5.3, SQLite, PHPUnit

## How to run

You need PHP 8.3 or newer (with `mbstring`, `openssl`, `fileinfo` and `pdo_sqlite`) and Composer 2. Check your version with `php -v`: many XAMPP installs still have PHP 8.2, which does not work.

```
git clone https://github.com/Ahmad782/student-complaint-portal-shameen.git
cd student-complaint-portal-shameen
composer install
copy .env.example .env
php artisan key:generate
type nul > database\database.sqlite
php artisan migrate
php artisan portal:admin
php artisan serve
```

These commands are for the Windows Command Prompt. Open http://127.0.0.1:8000 for the portal. The admin login is at http://127.0.0.1:8000/admin/login, with the email and password you entered for `portal:admin`.

On Windows you can also double-click `run-local.bat` to start the portal after the first setup.

## Tests

```
php artisan test
```
