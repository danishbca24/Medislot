# Online Doctor Appointment Management System – Implementation Plan

A complete PHP + MySQL web application for managing doctor appointments, supporting 3 user roles (Admin, Doctor, Patient), to be deployed on XAMPP localhost.

---

## Proposed Changes

### Project Root: `c:\Users\Lenovo\OneDrive\Desktop\medislot`

---

### Database Layer

#### [NEW] `database/doctor_system.sql`
Full SQL script: 7 tables (`admins`, `doctors`, `patients`, `appointments`, `departments`, `prescriptions`, `feedback`), foreign-key relationships, and sample seed data.

---

### Core Includes

#### [NEW] `includes/config.php`
DB connection via `mysqli`, constants for base URL and upload paths.

#### [NEW] `includes/auth.php`
Session start, login-check helpers (`requireAdmin()`, `requireDoctor()`, `requirePatient()`), password hash/verify.

#### [NEW] `includes/header.php` / `includes/footer.php`
Shared HTML head (Bootstrap 5, custom CSS) and footer (JS imports).

---

### Public Pages

| File | Purpose |
|------|---------|
| `index.php` | Landing page – hero, services, doctor cards, CTA |
| `login.php` | Unified login with role selection |
| `register.php` | Patient self-registration with validation |
| `forgot-password.php` | Forgot-password UI |
| `about.php` | About page |
| `contact.php` | Contact form |
| `logout.php` | Session destroy + redirect |

---

### Admin Panel (`admin/`)

| File | Features |
|------|---------|
| `index.php` | Dashboard cards (counts) + Chart.js charts |
| `doctors.php` | CRUD table for doctors with image upload |
| `patients.php` | View all patients |
| `appointments.php` | Approve / Reject / filter appointments |
| `departments.php` | Add / edit / delete specializations |
| `feedback.php` | View patient feedback |
| `reports.php` | Appointment report by date range |
| `profile.php` | Edit admin profile |
| `change-password.php` | Secure password change |
| `sidebar.php` | Reusable sidebar include |

---

### Doctor Panel (`doctor/`)

| File | Features |
|------|---------|
| `index.php` | Today / upcoming / completed counts |
| `appointments.php` | Accept / Reject patient appointments |
| `patients.php` | View patient list & history |
| `prescriptions.php` | Write prescription, upload PDF |
| `schedule.php` | Set available timings per day |
| `profile.php` | Edit profile + image upload |
| `change-password.php` | Secure password change |
| `sidebar.php` | Reusable sidebar include |

---

### Patient Panel (`patient/`)

| File | Features |
|------|---------|
| `index.php` | Dashboard – upcoming appointments |
| `search-doctor.php` | Search by name/dept, view doctor profile |
| `book-appointment.php` | Select date + AJAX slot check + book |
| `appointments.php` | View history, cancel pending |
| `prescriptions.php` | View / download prescription |
| `feedback.php` | Submit feedback per appointment |
| `profile.php` | Edit profile + image upload |
| `change-password.php` | Secure password change |
| `sidebar.php` | Reusable sidebar include |

---

### Assets

#### [NEW] `assets/css/style.css`
Medical-themed custom CSS: color palette, sidebar, dashboard cards, responsive helpers, dark/light toggle.

#### [NEW] `assets/js/main.js`
- AJAX slot availability checking
- Dark/light mode toggle
- Form validation helpers
- Sidebar toggle for mobile

---

### Upload Directories (empty placeholders)
`uploads/doctors/`, `uploads/patients/`, `uploads/prescriptions/`

---

### Documentation

#### [NEW] `README.md`
Installation steps, XAMPP setup guide, DB import instructions.

#### [NEW] `documentation.md`
Abstract, objectives, ER diagram description, DFD, module details, future scope, conclusion, 30 viva Q&A.

---

## Verification Plan

### Manual Verification (XAMPP localhost)

1. **Setup**: Copy project to `C:\xampp\htdocs\medislot`, import `database/doctor_system.sql` via phpMyAdmin, open `http://localhost/medislot`.
2. **Public pages**: Visit index, about, contact – verify responsive layout.
3. **Admin login**: Use seeded credentials `admin@doc.com / Admin@123`. Verify dashboard counts, add/edit/delete a doctor.
4. **Doctor login**: Seed credentials `doctor@doc.com / Doctor@123`. Set a schedule, accept an appointment, write a prescription.
5. **Patient flow**: Register new patient → login → search doctor → book appointment → view appointment history → submit feedback.
6. **File uploads**: Upload profile images for doctor and patient; upload prescription PDF – verify files appear in `uploads/` subdirectories.
7. **Security**: Try accessing `admin/index.php` without login – verify redirect to `login.php`.
8. **AJAX slots**: On `patient/book-appointment.php`, select a doctor + date and verify available slots load dynamically without page refresh.
