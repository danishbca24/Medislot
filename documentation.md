# MediSlot – Online Doctor Appointment Management System
## Project Documentation

**Technology Stack:** Core PHP, MySQL, Bootstrap 5, JavaScript (AJAX), Chart.js  
**Deployment Platform:** XAMPP Localhost  
**Project Type:** BCA / MCA Final Year Academic Project

---

## Abstract

MediSlot is a web-based Online Doctor Appointment Management System developed using PHP and MySQL, deployed on a XAMPP local server environment. The system provides a unified platform for three distinct user roles — Admin, Doctor, and Patient — enabling efficient scheduling, appointment management, prescription handling, and performance reporting. The application incorporates modern UI design, secure authentication, and dynamic features such as AJAX-based slot availability checking to enhance the user experience. The goal is to digitize and streamline the appointment booking process in healthcare institutions, reducing manual effort and improving communication between patients and medical staff.

---

## Objectives

1. Develop a multi-role web application to manage doctor appointments online.
2. Implement role-based access control (RBAC) for Admin, Doctor, and Patient users.
3. Provide an intuitive dashboard for each user role with relevant statistics.
4. Enable CRUD operations on doctors, patients, appointments, departments, and prescriptions.
5. Implement AJAX-powered real-time slot availability checking for appointment booking.
6. Support file uploads for doctor/patient profile images and prescription PDFs.
7. Generate appointment reports filtered by date range.
8. Ensure data security through input sanitization, prepared statements, and bcrypt password hashing.

---

## System Requirements

| Component | Requirement |
|-----------|------------|
| Operating System | Windows 10/11 |
| Web Server | Apache (XAMPP) |
| PHP Version | 8.0 or above |
| Database | MySQL 5.7+ (MariaDB) |
| Browser | Chrome, Firefox, Edge |
| RAM | 4GB minimum |

---

## ER Diagram Description

The database consists of **7 tables** with the following relationships:

### Tables
| Table | Description |
|-------|-------------|
| `admins` | Stores admin credentials and profile |
| `departments` | Medical specializations/departments |
| `doctors` | Doctor profiles linked to departments |
| `doctor_schedules` | Weekly availability slots per doctor |
| `patients` | Patient registration data |
| `appointments` | Core booking table with status tracking |
| `prescriptions` | Prescriptions written per appointment |
| `feedback` | Patient star ratings per completed appointment |

### Relationships
- `doctors.department_id` → `departments.id` (Many-to-One)
- `doctor_schedules.doctor_id` → `doctors.id` (Many-to-One)
- `appointments.doctor_id` → `doctors.id` (Many-to-One)
- `appointments.patient_id` → `patients.id` (Many-to-One)
- `prescriptions.appointment_id` → `appointments.id` (One-to-One)
- `feedback.appointment_id` → `appointments.id` (One-to-One)

---

## Data Flow Diagram (DFD)

### Level 0 – Context Diagram
```
Patient ──► [MediSlot System] ◄── Doctor
                   │
                Admin
                   │
              [Database]
```

### Level 1 – Process Decomposition
1. **Authentication** – Login / Register / Logout
2. **Appointment Booking** – Search → Slot Check → Book → Confirm
3. **Appointment Management** – Approve / Reject / Complete
4. **Prescription Management** – Write → Upload → View/Download
5. **Reporting** – Date-range filtered appointment reports
6. **Feedback** – Rating submission → Admin view

---

## Module Details

### 1. Public Module
- `index.php` – Landing page with hero, services, and doctor showcase
- `login.php` – Unified login with dropdown role selection
- `register.php` – Patient self-registration with validation
- `forgot-password.php` – Email-based password recovery
- `about.php` – About page with mission, stats, values
- `contact.php` – Contact form with FAQ accordion

### 2. Admin Module
| Page | Functionality |
|------|--------------|
| `admin/index.php` | Dashboard: counts + Chart.js trend chart |
| `admin/doctors.php` | Add / Edit / Delete doctors with image upload |
| `admin/patients.php` | View all registered patients |
| `admin/appointments.php` | Approve / Reject + date/status filter |
| `admin/departments.php` | Add / Edit / Delete specializations |
| `admin/feedback.php` | View patient feedback and ratings |
| `admin/reports.php` | Date-range filtered appointment report |
| `admin/profile.php` | Edit admin profile + image upload |
| `admin/change-password.php` | Secure password update |

### 3. Doctor Module
| Page | Functionality |
|------|--------------|
| `doctor/index.php` | Today's + upcoming + completed appointment counts |
| `doctor/appointments.php` | Accept / Reject / Complete appointments |
| `doctor/patients.php` | View patient list with visit history |
| `doctor/prescriptions.php` | Write prescriptions + optional PDF upload |
| `doctor/schedule.php` | Set available days/times/slot durations |
| `doctor/profile.php` | Edit profile, experience, fee, bio + image |
| `doctor/change-password.php` | Secure password update |

### 4. Patient Module
| Page | Functionality |
|------|--------------|
| `patient/index.php` | Dashboard with upcoming appointments & stats |
| `patient/search-doctor.php` | Search by name/dept, view rating/fee |
| `patient/book-appointment.php` | AJAX slot picker → confirm booking |
| `patient/appointments.php` | History with cancel + feedback links |
| `patient/prescriptions.php` | View/download prescriptions by doctor |
| `patient/feedback.php` | Star rating submission + history |
| `patient/profile.php` | Edit profile, gender, blood group, photo |
| `patient/change-password.php` | Secure password update |

---

## Security Measures

| Threat | Mitigation |
|--------|-----------|
| SQL Injection | `mysqli::real_escape_string()` + Prepared Statements |
| XSS | `htmlspecialchars()` on all output |
| CSRF | Role-specific session tokens |
| Unauthorized Access | `requireAdmin()`, `requireDoctor()`, `requirePatient()` guards |
| Password Theft | Bcrypt hashing via `password_hash()` |
| File Upload Attacks | Extension whitelist + MIME validation + size limit |

---

## Future Scope

1. **Email Notifications** – Send booking confirmations and reminders via SMTP.
2. **Online Payments** – Integrate Razorpay/Stripe for consultation fee collection.
3. **Video Consultations** – Add telemedicine with WebRTC.
4. **Mobile App** – React Native or Flutter frontend consuming a PHP REST API.
5. **AI Symptom Checker** – Pre-appointment AI triage to suggest departments.
6. **Multi-hospital Support** – Extend to a SaaS model for multiple hospitals.
7. **Appointment Reminders** – SMS via Twilio/MSG91.

---

## Conclusion

MediSlot successfully demonstrates the design and implementation of a full-stack web application for managing medical appointments. The project covers all key aspects of modern web development: secure authentication, relational database design, role-based access control, dynamic UI, file management, and reporting. The system is scalable and can be extended with additional features to serve real-world healthcare institutions.

---

## 30 Viva Questions & Answers

**Q1. What is the purpose of this project?**  
A: MediSlot is an Online Doctor Appointment Management System that allows patients to book appointments with doctors, doctors to manage their schedule and prescriptions, and admins to oversee the entire system.

**Q2. Which technology stack did you use?**  
A: Core PHP for backend logic, MySQL for the database, Bootstrap 5 for the responsive UI, and JavaScript/AJAX for dynamic features like slot checking.

**Q3. How many user roles does the system support?**  
A: Three – Admin, Doctor, and Patient – each with a separate panel and access-controlled pages.

**Q4. How is user authentication implemented?**  
A: Using PHP sessions. After login, role-specific session variables are set. Every protected page calls a guard function (`requireAdmin()`, `requireDoctor()`, `requirePatient()`) that redirects unauthorized users to the login page.

**Q5. How are passwords stored securely?**  
A: Passwords are hashed using PHP's `password_hash()` function with the `PASSWORD_BCRYPT` algorithm. Verification uses `password_verify()`.

**Q6. What is AJAX used for in this project?**  
A: AJAX is used on the `book-appointment.php` page to dynamically load available time slots when a patient selects a doctor and date, without refreshing the page.

**Q7. How does the slot availability check work?**  
A: When the patient selects a doctor + date, a `fetch()` call is made to `book-appointment.php?ajax_slots=1`. The server queries the doctor's schedule and existing bookings, then returns available slots as JSON. The JS renders clickable slot buttons.

**Q8. How is SQL injection prevented?**  
A: Through the `sanitize()` helper function using `mysqli::real_escape_string()`, and additionally using PDO-style prepared statements for INSERT/UPDATE operations.

**Q9. How is XSS (Cross-Site Scripting) prevented?**  
A: All user-supplied data displayed in HTML is wrapped with `htmlspecialchars()`, which converts `<`, `>`, `"`, `'`, and `&` to safe HTML entities.

**Q10. Explain the database schema.**  
A: It has 8 tables: admins, departments, doctors, doctor_schedules, patients, appointments, prescriptions, and feedback. Doctors belong to departments, appointments link doctors and patients, and prescriptions/feedback link to appointments.

**Q11. What is a foreign key constraint?**  
A: A foreign key enforces referential integrity. For example, `appointments.doctor_id` references `doctors.id`, ensuring no appointment references a non-existent doctor.

**Q12. What is `ON DELETE CASCADE`?**  
A: It means when a parent record is deleted (e.g., a doctor), all related child records (appointments, prescriptions) are automatically deleted too.

**Q13. How are file uploads handled?**  
A: The `uploadImage()` and `uploadPDF()` functions in `auth.php` validate the file extension (against a whitelist), check file size (max 2MB), and move the file to the appropriate `uploads/` subdirectory with a unique filename.

**Q14. What is the `flashMessage()` function?**  
A: It stores a one-time alert message in the session. `showFlash()` displays it on the next page load and immediately clears it, providing user feedback after form submissions.

**Q15. What is Chart.js used for?**  
A: It renders an interactive bar chart on the admin dashboard showing the number of appointments per month for the last 6 months.

**Q16. What is Bootstrap 5?**  
A: A CSS framework that provides a responsive grid system, pre-built UI components (buttons, modals, tables, alerts), and utility classes for rapid front-end development.

**Q17. What is a prepared statement?**  
A: A parameterized query where the SQL structure is compiled first and data is bound separately, preventing SQL injection and improving performance for repeated queries.

**Q18. How is role-based access control (RBAC) implemented?**  
A: Session variables store the user's role. Guard functions at the top of each page check the session role and redirect to login if unauthorized.

**Q19. What happens when a doctor approves an appointment?**  
A: The `appointments.status` field is updated from `'pending'` to `'approved'` via a POST form. The patient can then see the confirmed appointment in their dashboard.

**Q20. How does the prescription flow work?**  
A: The doctor selects an approved appointment, enters medicines, instructions, and optionally uploads a PDF. On save, the prescription record is created and the appointment status is updated to `'completed'`.

**Q21. What is the `doctor_schedules` table for?**  
A: It stores each doctor's weekly availability — which days they work, start/end times, and appointment slot duration in minutes. This data drives the AJAX slot availability checker.

**Q22. What is `session_status()` used for?**  
A: It checks whether a PHP session is already started before calling `session_start()`, preventing "headers already sent" warnings when sessions are initialized in multiple files.

**Q23. What does `htmlspecialchars()` do?**  
A: It converts special characters to HTML entities — for example, `<` becomes `&lt;`. This prevents malicious scripts from being rendered in the browser.

**Q24. What is `uniqid()` used for in file uploads?**  
A: It generates a unique string based on microseconds. When combined with a file extension, it creates a unique filename for each uploaded file, preventing name collisions.

**Q25. How is the appointment cancellation feature implemented?**  
A: Patients can cancel appointments with `status='pending'` by clicking Cancel. A GET request with the appointment ID is sent; the server verifies ownership and changes the status to `'cancelled'`.

**Q26. How is the admin's doctor CRUD implemented?**  
A: `admin/doctors.php` handles listing, add (modal form), edit (pre-filled modal), and delete (confirm + DELETE query) for the `doctors` table. Image upload is handled during add/edit.

**Q27. What is the difference between `GET` and `POST` methods?**  
A: GET sends data via URL query string (suitable for filtering/pagination) and is bookmarkable. POST sends data in the request body (suitable for form submissions with sensitive data).

**Q28. What is `header("Location: ...")` used for?**  
A: It sends an HTTP redirect response, causing the browser to navigate to a new URL. In the `redirect()` helper, it is always followed by `exit()` to stop script execution.

**Q29. How would you deploy this to a live server?**  
A: Upload files to a web host's `public_html` directory, create a MySQL database via cPanel, import the SQL file, update `config.php` with the host's DB credentials, and change `BASE_URL` to the live domain.

**Q30. What future improvements would you add?**  
A: Email notifications (SMTP), online payment integration (Razorpay), SMS appointment reminders (Twilio), mobile app (Flutter), AI-based symptom triage, and multi-hospital support.
