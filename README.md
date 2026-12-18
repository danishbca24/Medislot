# MediSlot – Online Doctor Appointment Management System

A complete, full-stack PHP + MySQL web application for managing doctor appointments, supporting **3 user roles**: Admin, Doctor, and Patient. Built with Core PHP, Bootstrap 5, and Chart.js.

---

## 🚀 Features

### Public Pages
- **Landing Page** – Hero section, services, doctor cards, CTA
- **About Page** – Mission, stats, core values
- **Contact Page** – Contact form + FAQ accordion
- **Login** – Role-based unified login (Admin / Doctor / Patient)
- **Register** – Patient self-registration with validation
- **Forgot Password** – Password reset flow

### Admin Panel
- Dashboard with Chart.js analytics
- Full CRUD for Doctors (with image upload)
- Manage Patients, Appointments, Departments
- View Feedback, Generate Reports by date range
- Edit Profile & Change Password

### Doctor Panel
- Dashboard with today's/upcoming/completed appointment counts
- Accept / Reject / Complete appointments
- View patient list & history
- Write prescriptions (PDF upload supported)
- Set weekly schedule with slot durations
- Edit Profile & Change Password

### Patient Panel
- Dashboard with appointment stats
- Search doctors by name / department
- Book appointments with **AJAX live slot availability**
- View appointment history, cancel pending
- View & download prescriptions
- Submit star ratings & feedback
- Edit Profile & Change Password

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Core PHP 8+ |
| Database | MySQL (via XAMPP) |
| Frontend | Bootstrap 5.3, Font Awesome 6 |
| Charts | Chart.js 4 |
| Fonts | Google Fonts – Inter |
| Server | Apache (XAMPP) |

---

## 📁 Project Structure

```
medislot/
├── admin/          # Admin panel pages
├── doctor/         # Doctor panel pages
├── patient/        # Patient panel pages
├── includes/       # config.php, auth.php, header.php, footer.php
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── uploads/
│   ├── doctors/
│   ├── patients/
│   └── prescriptions/
├── database/
│   └── doctor_system.sql
├── index.php
├── login.php
├── register.php
├── forgot-password.php
├── about.php
├── contact.php
└── logout.php
```

---

## ⚙️ Installation (XAMPP)

### Step 1: Start XAMPP
Open XAMPP Control Panel and **Start Apache** and **MySQL**.

### Step 2: Copy Project
Copy the entire `medislot` folder to:
```
C:\xampp\htdocs\medislot
```

### Step 3: Import Database
1. Open your browser → go to `http://localhost/phpmyadmin`
2. Click **"New"** → Create database named `doctor_system`
3. Select `doctor_system` → click **Import**
4. Choose `database/doctor_system.sql` → click **Go**

### Step 4: Open the Application
```
http://localhost/medislot
```

---

## 🔐 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@medislot.com` | `password` |
| Doctor | `rajesh@medislot.com` | `password` |
| Patient | `arjun@patient.com` | `password` |

> **Note:** The seeded passwords use the Laravel default hash for `password`. If login fails, register a new patient account to test.

---

## 📸 Upload Directories

Make sure the following directories exist and are **writable**:
- `uploads/doctors/`
- `uploads/patients/`
- `uploads/prescriptions/`

These are created automatically when the project is set up.

---

## 🔒 Security Features
- Bcrypt password hashing
- Role-based session guards (`requireAdmin()`, `requireDoctor()`, `requirePatient()`)
- SQL injection prevention via `mysqli::real_escape_string` + prepared statements
- XSS prevention via `htmlspecialchars()`
- File upload validation (type + size)

---

## 📞 Support
For issues, please contact the development team or raise an issue in the project repository.
