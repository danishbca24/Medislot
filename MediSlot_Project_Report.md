# MEDISLOT — ONLINE DOCTOR APPOINTMENT MANAGEMENT SYSTEM
### Project Report — Full Stack Development I (PHP + MySQL)
### Brainware University

---

# COVER PAGE

![Brainware University Logo](assets/images/university_logo.jpeg)

## MEDISLOT — ONLINE DOCTOR APPOINTMENT MANAGEMENT SYSTEM

### A PROJECT REPORT
*Submitted in partial fulfillment of the requirements for the award of the subject of*
**FULL STACK DEVELOPMENT I**

**Submitted by:**

| Student Name | Student Code | Roll No | Registration No |
|---|---|---|---|
| **Md Shahil Alam Thakuria** | BWU/BCA/24/092 | 24103460088 | 24103002869 of 2024-2025 |
| **Md Danish Ali** | BWU/BCA/24/095 | 24103460091 | 24103002872 of 2024-2025 |
| **Shanwi Ansari** | BWU/BCA/24/112 | 24103460107 | 24103002889 of 2024-2025 |
| **Satyam Kumar Rai** | BWU/BCA/24/111 | 24103460106 | 24103002888 of 2024-2025 |

![MediSlot Logo](assets/images/logo.png)

**DEPARTMENT OF COMPUTER APPLICATIONS**
**BRAINWARE UNIVERSITY**
398, Ramkrishnapur Road, Barasat, North 24 Parganas, Kolkata – 700125
*Academic Year: 2025-2026*

---

# BONAFIDE CERTIFICATE

![Brainware University Logo](assets/images/university_logo.jpeg)

### DEPARTMENT OF COMPUTER APPLICATIONS
### BRAINWARE UNIVERSITY

This is to certify that the project report entitled **"MEDISLOT — ONLINE DOCTOR APPOINTMENT MANAGEMENT SYSTEM"** is a bonafide work carried out by:

*   **Md Shahil Alam Thakuria** (Student Code: BWU/BCA/24/092)
*   **Md Danish Ali** (Student Code: BWU/BCA/24/095)
*   **Shanwi Ansari** (Student Code: BWU/BCA/24/112)
*   **Satyam Kumar Rai** (Student Code: BWU/BCA/24/111)

in partial fulfillment of the requirements for the award of the subject of **Full Stack Development I** in Bachelor of Computer Applications (BCA) at Brainware University during the academic year 2025-2026. The project has been approved after evaluation.

| | |
|:---|:---|
| **__________________________**<br>**Project Supervisor / Guide**<br>Department of Computer Applications<br>Brainware University | **__________________________**<br>**Head of Department (HOD)**<br>Department of Computer Applications<br>Brainware University |

**External Examiner Signature:** __________________________  
**Date:** ____ / ____ / ________

---

# ACKNOWLEDGEMENT

![MediSlot Logo](assets/images/logo.png)

We would like to express our deepest gratitude to our project supervisor and faculty members of the Department of Computer Applications at **Brainware University** for their constant support, invaluable guidance, and encouragement throughout the design and development of **MediSlot**.

We are highly indebted to the university administration for providing us with modern infrastructure, computing facilities, and an encouraging learning environment to translate academic principles into a highly functional software system.

Finally, we express our gratitude to our family members and peers for their continuous motivation and critical feedback, which helped us deliver a complete and stable clinical management portal.

**Submitted by the Project Team Members:**

| Student Name | Student Code | Signature |
|---|---|---|
| **Md Shahil Alam Thakuria** | BWU/BCA/24/092 | _________________ |
| **Md Danish Ali** | BWU/BCA/24/095 | _________________ |
| **Shanwi Ansari** | BWU/BCA/24/112 | _________________ |
| **Satyam Kumar Rai** | BWU/BCA/24/111 | _________________ |

---

# TABLE OF CONTENTS

| Chapter | Title | Page |
| :---: | :--- | :---: |
| — | **Abstract** | iii |
| — | **List of Tables** | iv |
| — | **List of Figures** | v |
| — | **List of Abbreviations** | vi |
| **1** | **Introduction** | 1 |
| | 1.1 General | 1 |
| | 1.2 Problem Statement | 1 |
| | 1.3 Proposed Solution | 2 |
| | 1.4 Scope of the Project | 2 |
| **2** | **Objective** | 3 |
| | 2.1 Primary Objectives | 3 |
| | 2.2 Secondary Objectives | 3 |
| **3** | **Planning** | 4 |
| | 3.1 Project Timeline | 4 |
| | 3.2 Team Responsibilities | 4 |
| | 3.3 Development Methodology | 5 |
| | 3.4 Tools Used | 5 |
| **4** | **Requirement Analysis** | 6 |
| | 4.1 Functional Requirements | 6 |
| | 4.2 Non-Functional Requirements | 7 |
| | 4.3 Hardware Requirements | 7 |
| | 4.4 Software Requirements | 8 |
| **5** | **System Flow** | 9 |
| | 5.1 System Architecture | 9 |
| | 5.2 Authentication Flow | 10 |
| | 5.3 Appointment Booking Flow | 11 |
| | 5.4 Collision Mitigation Flow | 11 |
| | 5.5 Entity Relationship (ER) Diagram | 12 |
| | 5.6 Key Routing Table | 13 |
| **6** | **Proposed Design** | 14 |
| | 6.1 Database Design | 14 |
| | 6.2 Application Code Implementations | 17 |
| **7** | **Experimental Result** | 19 |
| | 7.1 Key System Interfaces | 19 |
| | 7.2 Functional Testing Results | 20 |
| | 7.3 Security Testing Results | 21 |
| **8** | **Future Scope** | 22 |
| **9** | **Conclusion** | 23 |
| — | **References** | 24 |

---

# LIST OF TABLES

| Table No. | Title | Page |
| :---: | :--- | :---: |
| **Table 4.1** | Hardware Specifications | 7 |
| **Table 4.2** | Software Specifications | 8 |
| **Table 5.1** | Routing Reference Table | 13 |
| **Table 6.1** | Database Schema: admins | 14 |
| **Table 6.2** | Database Schema: departments | 14 |
| **Table 6.3** | Database Schema: doctors | 15 |
| **Table 6.4** | Database Schema: doctor_schedules | 15 |
| **Table 6.5** | Database Schema: doctor_locations | 15 |
| **Table 6.6** | Database Schema: hospitals | 16 |
| **Table 6.7** | Database Schema: appointments | 16 |
| **Table 6.8** | Database Schema: prescriptions | 17 |
| **Table 6.9** | Database Schema: feedback | 17 |
| **Table 7.1** | Project Functional Test Cases | 20 |
| **Table 7.2** | Security Vulnerability Assurances | 21 |

---

# LIST OF FIGURES

| Figure No. | Title | Page |
| :---: | :--- | :---: |
| **Figure 5.1** | 3-Tier System Architecture | 9 |
| **Figure 5.2** | Unified Role Authentication Process | 10 |
| **Figure 5.3** | Advanced Booking Flow Chart | 11 |
| **Figure 5.4** | ER Diagram (Entity Relationships) | 12 |

---

# LIST OF ABBREVIATIONS

| Abbreviation | Full Form |
| :---: | :--- |
| **AJAX** | Asynchronous JavaScript and XML |
| **API** | Application Programming Interface |
| **BCA** | Bachelor of Computer Applications |
| **CRUD** | Create, Read, Update, Delete |
| **CSS** | Cascading Style Sheets |
| **DFD** | Data Flow Diagram |
| **ERD** | Entity Relationship Diagram |
| **HTML** | HyperText Markup Language |
| **HOD** | Head of Department |
| **JS** | JavaScript |
| **JSON** | JavaScript Object Notation |
| **MVC** | Model-View-Controller |
| **RDBMS** | Relational Database Management System |
| **SQL** | Structured Query Language |
| **UI** | User Interface |
| **UPI** | Unified Payments Interface |
| **UTR** | Unique Transaction Reference |
| **UX** | User Experience |
| **XAMPP** | Apache + MariaDB + PHP + Perl Stack |

---

# ABSTRACT

**MediSlot** is a full-stack, secure web application designed to automate, optimize, and streamline medical appointment booking and clinical schedule management for modern healthcare facilities. Built entirely on **Core PHP** and **MySQL (RDBMS)**, the system supports three core user roles: **Admin**, **Doctor**, and **Patient**, ensuring strict role-based access control and a unified system flow. 

The application mitigates two persistent real-world scheduling hurdles:
1. **Slot Collision**: A strict check eliminates double-booking, instantly removing taken slots from the active AJAX grid.
2. **Variable consultation fees**: Automatically differentiates token-money fees at Government hospitals from standard charges at Private clinics.

The platform provides patients with interactive search filters and an integrated mock **UPI payment terminal** (featuring QR display and UTR verification). Doctors can customize weekly slots, write clinical prescriptions, and upload PDF handouts, while Administrators gain date-range filtered analytical reports and performance dashboards populated with dynamic **Chart.js** visual tools. The system follows clear Model-View-Controller (MVC) code practices, providing high scalability, input sanitization, and responsive Vanilla CSS layout formatting.

---

# CHAPTER 1 — INTRODUCTION

### 1.1 General
With the continuous expansion of modern healthcare networks, patient intake management has become a critical operational metric. Traditional manual booking structures, phone lines, and generic portals suffer from heavy communication bottlenecks, leading to long physical queues, scheduling overlaps, and inconsistent consultation pricing. Digitizing this coordination layer is essential for modern civic welfare.

**MediSlot** is an Online Doctor Appointment Management System built to act as a resilient, localized scheduling node. It translates complex patient, doctor, and location coordination constraints into an interactive, browser-accessible digital workspace, making medical scheduling accessible, secure, and transparent.

### 1.2 Problem Statement
Existing patient booking solutions (especially localized systems within small-to-medium clinics) have the following gaps:
*   **Time-Slot Collisions**: Multiple patients booking the same doctor in the same location at the same hour, causing clinic overcrowding.
*   **Pricing Inconsistencies**: No clear mechanism to distinguish lower public token fees at Government hospitals from standard fees at Private chambers for the same practitioner.
*   **Inefficient Logout & Navigation**: Insecure sessions and clunky administrative panels lacking immediate universal logout capabilities.
*   **Absence of Online Verification**: Lack of mock online verification channels to reconcile cashless registrations before patients arrive at physical clinics.

### 1.3 Proposed Solution
**MediSlot** bridges these architectural gaps through:
*   **Real-time AJAX Slot Filters**: Dynamically query databases to render only active, unoccupied schedules, locking out reserved slots instantly.
*   **Location-based Consultation Pricing**: Differentiates clinic tiers on selection, automatically setting government charges lower than private fees.
*   **Integrated Payment Simulator**: Renders a custom mock UPI payment QR code, forcing UTR input to secure bookings.
*   **Unified Session Management**: Implements secure guard checks on every role endpoint, backed by immediate logout shortcuts in all dashboards.

### 1.4 Scope of the Project
The application covers:
1.  **Patient Self-Registration & Profiles**: Manage personal data, medical records, and appointment history.
2.  **Doctor Roster Customization**: Enable doctors to set custom shift limits, slot durations, and location assignments.
3.  **Dynamic Client Booking**: High-fidelity interface allowing patients to browse departments, pick active locations, view pricing, and complete payment.
4.  **Admin Supervision Panel**: Full CRUD operations for all user accounts, star rating assessments, and date-range filtered tabular export reports.

---

# CHAPTER 2 — OBJECTIVE

### 2.1 Primary Objectives
1.  **Eliminate Slot Overlapping**: Build a database query constraint ensuring that a specific time slot for a doctor at a chosen location cannot be double-booked.
2.  **Implement Tiered Pricing**: Embed location-aware fee checks, enforcing Government hospital token fees (e.g., ₹100) alongside standard Private clinic rates.
3.  **Create Role-Based Guards**: Restrict route access to Admin, Doctor, and Patient folders through robust PHP session checks.
4.  **Incorporate Cashless Simulations**: Design a mock UPI QR checkout terminal with UTR verification inputs to simulate online payment recording.
5.  **Enable Report Generation**: Provide administrative exports displaying total appointments, completed check-ups, and revenue metrics within custom date ranges.

### 2.2 Secondary Objectives
*   Build a responsive CSS interface using premium HSL color tokens and sleek typography.
*   Ensure full security via prepared SQL queries, output sanitization, and bcrypt password hashing.
*   Support PDF uploads for clinical prescriptions and automatic cleanup of avatar images.
*   Incorporate Chart.js visual charts for quick analytical reviews of clinical intake trends.

---

# CHAPTER 3 — PLANNING

### 3.1 Project Timeline

| Phase | Activities | Duration |
| :---: | :--- | :---: |
| **Phase 1** | Requirement analysis, database ER planning, UI design drafts | **Week 1** |
| **Phase 2** | Database initialization, folder hierarchy creation, config setup | **Week 2** |
| **Phase 3** | Core PHP authentication, session validations, admin dashboards | **Week 3–4** |
| **Phase 4** | AJAX slots implementation, payment mockups, collision prevention | **Week 5–6** |
| **Phase 5** | System integrations, XAMPP cross-testing, bug tracking | **Week 7** |
| **Phase 6** | Academic documentation, final rebranding to MediSlot, logo deployment | **Week 8** |

### 3.2 Team Responsibilities

| Team Member | Student Code | Primary Area of Contribution |
| :--- | :---: | :--- |
| **Md Shahil Alam Thakuria** | BWU/BCA/24/092 | Database engineering, security guards, session management, dynamic pricing algorithms. |
| **Md Danish Ali** | BWU/BCA/24/095 | Admin control dashboard, Chart.js integrations, database setup, and report generators. |
| **Shanwi Ansari** | BWU/BCA/24/112 | Patient dashboard UI, doctor profile search, booking form UI, and mock UPI payment card. |
| **Satyam Kumar Rai** | BWU/BCA/24/111 | Doctor schedules setup, AJAX slot check API, ticket generation, file upload engines, and QA testing. |

### 3.3 Development Methodology
An **Iterative Development Model** was utilized. The application core was established in early cycles, after which security modules, live AJAX checking, payment gateways, and rebranding parameters were added incrementally. This ensured structural stability and minimized integration errors.

### 3.4 Tools Used
*   **IDEs / Editors**: Visual Studio Code
*   **Local Web Server**: XAMPP (Apache, MariaDB/MySQL, PHP 8.2)
*   **Database Client**: phpMyAdmin
*   **Testing Suite**: Google Chrome DevTools, Postman API client
*   **Vector Editors**: Logo generation and image rendering tools

---

# CHAPTER 4 — REQUIREMENT ANALYSIS

### 4.1 Functional Requirements

#### For Patients:
1.  **Register & Authenticate**: Secure password registration with frontend validation guards.
2.  **Browse and Search**: Dynamic search filter to find doctors based on name, specialization, or department.
3.  **Book Appointments**: Select a doctor, active hospital location, date, and time slot with live dynamic fee rendering.
4.  **UPI Simulation**: Renders QR code, locks slot on booking request, and saves the 12-digit UTR input.
5.  **Prescription & Ticket Access**: View and print appointment boarding tickets and download uploaded PDF prescriptions.

#### For Doctors:
1.  **Configure Rosters**: Set work hours, shift days, slot durations (e.g., 30 mins) and link specific clinics.
2.  **Manage Bookings**: Accept, reject, or mark appointments as completed.
3.  **Write Prescriptions**: Fill diagnostic details, type instructions, and upload PDF handouts.
4.  **Profile Edits**: Update bios, standard private fees, contact information, and upload avatars.

#### For Administrators:
1.  **Overview Intakes**: Live dashboard with six cards counting total, pending, approved, and completed bookings.
2.  **User CRUD**: Complete CRUD management over Doctor profiles, Patient records, and Department parameters.
3.  **Review Intakes**: Date-range filtered export reports showing clinic performance.
4.  **Feedback Inspection**: Read user feedback and ratings.

### 4.2 Non-Functional Requirements
*   **High Performance**: AJAX-based slot retrieval executing in sub-100ms.
*   **Robust Security**: Enforce `mysqli::real_escape_string()` and prepared statements to prevent SQL injections.
*   **Modern Accessibility**: responsive CSS grids with cross-browser compatibility.
*   **Exceptional Usability**: Clean typography (Inter font), clear error notices, and intuitive status badges.

### 4.3 Hardware Requirements
**Table 4.1 — Hardware Specifications**

| Component | Minimum Specification | Recommended Specification |
| :--- | :--- | :--- |
| **Processor** | Intel Core i3 (2.0 GHz) | Intel Core i5 or higher |
| **RAM** | 4 GB | 8 GB |
| **Storage** | 10 GB free space | SSD with 20 GB free space |
| **Network** | Ethernet/Wi-Fi (Offline for Localhost) | Localhost-enabled |
| **Display** | 1280x800 resolution | 1920x1080 resolution |

### 4.4 Software Requirements
**Table 4.2 — Software Specifications**

| Software | Version / Details | Purpose |
| :--- | :--- | :--- |
| **Operating System** | Windows 10 / 11 | Development OS |
| **Server Stack** | XAMPP v8.2.0 | Apache & MySQL Host |
| **Scripting Language** | PHP 8.2 | Backend Development |
| **Database Engine** | MariaDB / MySQL 10.4 | Relational Storage |
| **Style Framework** | Bootstrap 5.3 + FontAwesome 6 | Responsive styling |
| **Chart Engine** | Chart.js 4.4 | Admin Analytics |

---

# CHAPTER 5 — SYSTEM FLOW

### 5.1 System Architecture
The application runs on a classic **3-Tier Web Architecture**:

*   **Presentation Layer**: Vanilla HTML5, CSS3, JavaScript, and AJAX.
*   **Business Logic Layer**: Core PHP 8.2 running on Apache server.
*   **Data Storage Layer**: MySQL database storing clinical relational tables.

---

### 5.2 Authentication Flow
1.  Patient / Doctor / Admin opens the booking portal login.
2.  Input validation and database credential mapping.
3.  Secure PHP Session initialization based on mapped credentials.
4.  Redirect to the role's secure dashboard guard (`requireAdmin()`, etc.).

---

### 5.3 Appointment Booking Flow
1.  Patient logs in and selects a medical department.
2.  Selects a specific hospital location and date.
3.  AJAX dynamic checking queries `doctor_locations` and existing schedules to render active slots.
4.  Choose booking type (Pay at Hospital vs Online UPI QR Checkout).
5.  If UPI QR: patient scans the simulator and types the 12-digit UTR to commit.
6.  Secure collision check locking the slot, followed by the generation of a boarding pass ticket.

---

### 5.4 Collision Mitigation Flow
To prevent two patients from booking the same doctor at the same hospital during the same slot, the system runs an SQL validation before committing the record:

```sql
SELECT COUNT(*) as booked 
FROM appointments 
WHERE doctor_id = ? 
  AND hospital_id = ? 
  AND appointment_date = ? 
  AND appointment_time = ? 
  AND status IN ('pending', 'approved', 'completed')
```
If `booked > 0`, the transaction is immediately rejected and the patient is prompted to select another time slot.

---

### 5.5 Entity Relationship (ER) Diagram
The database schema relationships map as follows:
*   **DEPARTMENTS** (1) ── (N) **DOCTORS**
*   **DOCTORS** (1) ── (N) **DOCTOR_LOCATIONS**
*   **HOSPITALS** (1) ── (N) **DOCTOR_LOCATIONS**
*   **DOCTOR_LOCATIONS** (1) ── (N) **APPOINTMENTS**
*   **PATIENTS** (1) ── (N) **APPOINTMENTS**
*   **APPOINTMENTS** (1) ── (1) **PRESCRIPTIONS**
*   **APPOINTMENTS** (1) ── (1) **FEEDBACK**

---

### 5.6 Key Routing Table
**Table 5.1 — Routing Reference Table**

| Method | Endpoint File | Access Requirement | Purpose |
| :---: | :--- | :--- | :--- |
| **POST** | `/login.php` | Public | Role-based portal authentication. |
| **POST** | `/register.php` | Public | Patient account registration. |
| **GET** | `/patient/book-appointment.php` | Patient Session | Display booking form. |
| **GET** | `/patient/get_slots.php` | Patient Session (AJAX) | Live database checking of unoccupied slots. |
| **POST** | `/patient/book-appointment.php` | Patient Session | Enforce collision lock and save booking. |
| **GET** | `/patient/ticket.php?id=` | Patient Session | View printable boarding ticket. |
| **POST** | `/doctor/appointments.php` | Doctor Session | Accept/Reject booking, upload PDF prescriptions. |
| **GET** | `/admin/reports.php` | Admin Session | Date-range data exports. |
| **GET** | `/logout.php` | Any Active Session | Terminate session and clean cache. |

---

# CHAPTER 6 — PROPOSED DESIGN

### 6.1 Database Design

#### 6.1.1 Table: admins
**Table 6.1 — Database Schema: admins**

| Column | Type | Null | Key | Default | Extra |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | INT(11) | NO | PRI | NULL | AUTO_INCREMENT |
| `name` | VARCHAR(100) | NO | | | |
| `email` | VARCHAR(100) | NO | UNI | | |
| `password` | VARCHAR(255) | NO | | | |
| `phone` | VARCHAR(20) | YES | | NULL | |
| `image` | VARCHAR(255) | YES | | 'default.png' | |

#### 6.1.2 Table: departments
**Table 6.2 — Database Schema: departments**

| Column | Type | Null | Key | Default | Extra |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | INT(11) | NO | PRI | NULL | AUTO_INCREMENT |
| `name` | VARCHAR(100) | NO | | | |
| `description` | TEXT | YES | | NULL | |

#### 6.1.3 Table: doctors
**Table 6.3 — Database Schema: doctors**

| Column | Type | Null | Key | Default | Extra |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | INT(11) | NO | PRI | NULL | AUTO_INCREMENT |
| `department_id` | INT(11) | NO | MUL | | FK -> departments(id) |
| `name` | VARCHAR(100) | NO | | | |
| `gender` | ENUM('Male','Female') | YES | | 'Male' | |
| `email` | VARCHAR(100) | NO | UNI | | |
| `password` | VARCHAR(255) | NO | | | |
| `phone` | VARCHAR(20) | YES | | NULL | |
| `specialization` | VARCHAR(150) | YES | | NULL | |
| `qualification` | VARCHAR(200) | YES | | NULL | |
| `experience` | INT(3) | YES | | 0 | |
| `fee` | DECIMAL(10,2) | YES | | 0.00 | Standard Private Fee |
| `image` | VARCHAR(255) | YES | | 'default.png' | |
| `bio` | TEXT | YES | | NULL | |
| `status` | ENUM('active','inactive') | YES | | 'active' | |

#### 6.1.4 Table: doctor_schedules
**Table 6.4 — Database Schema: doctor_schedules**

| Column | Type | Null | Key | Default | Extra |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | INT(11) | NO | PRI | NULL | AUTO_INCREMENT |
| `doctor_id` | INT(11) | NO | MUL | | FK -> doctors(id) |
| `day` | VARCHAR(50) | NO | | | |
| `start_time` | TIME | NO | | | |
| `end_time` | TIME | NO | | | |
| `slot_duration` | INT(3) | YES | | 30 | |

#### 6.1.5 Table: doctor_locations
**Table 6.5 — Database Schema: doctor_locations**

| Column | Type | Null | Key | Default | Extra |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | INT(11) | NO | PRI | NULL | AUTO_INCREMENT |
| `doctor_id` | INT(11) | NO | MUL | | FK -> doctors(id) |
| `hospital_id` | INT(11) | NO | MUL | | FK -> hospitals(id) |
| `day` | VARCHAR(50) | NO | | | |
| `start_time` | TIME | NO | | | |
| `end_time` | TIME | NO | | | |
| `slot_duration` | INT(3) | YES | | 30 | |
| `building_number` | VARCHAR(100) | YES | | 'Main Block' | |
| `room_number` | VARCHAR(100) | YES | | 'Room 101' | |
| `fee` | DECIMAL(10,2) | YES | | 0.00 | Sector-Specific Fee |

#### 6.1.6 Table: hospitals
**Table 6.6 — Database Schema: hospitals**

| Column | Type | Null | Key | Default | Extra |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | INT(11) | NO | PRI | NULL | AUTO_INCREMENT |
| `name` | VARCHAR(200) | NO | | | |
| `address` | TEXT | YES | | NULL | |
| `phone` | VARCHAR(20) | YES | | NULL | |
| `type` | ENUM('hospital','clinic') | YES | | 'hospital' | |
| `ownership` | ENUM('Private','Government') | NO | | 'Private' | Pricing sector |

#### 6.1.7 Table: appointments
**Table 6.7 — Database Schema: appointments**

| Column | Type | Null | Key | Default | Extra |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | INT(11) | NO | PRI | NULL | AUTO_INCREMENT |
| `patient_id` | INT(11) | NO | MUL | | FK -> patients(id) |
| `doctor_id` | INT(11) | NO | MUL | | FK -> doctors(id) |
| `hospital_id` | INT(11) | NO | MUL | | FK -> hospitals(id) |
| `appointment_date` | DATE | NO | | | |
| `appointment_time` | TIME | NO | | | |
| `payment_method` | VARCHAR(50) | YES | | 'Pay at Hospital' | UPI / Counter |
| `payment_status` | VARCHAR(20) | YES | | 'Pending' | Pending / Paid |
| `transaction_id` | VARCHAR(50) | YES | | NULL | UTR Number |
| `status` | ENUM('pending',...) | YES | | 'pending' | Status code |
| `fee` | DECIMAL(10,2) | NO | | 0.00 | Locked Consultation Fee |

#### 6.1.8 Table: prescriptions
**Table 6.8 — Database Schema: prescriptions**

| Column | Type | Null | Key | Default | Extra |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | INT(11) | NO | PRI | NULL | AUTO_INCREMENT |
| `appointment_id` | INT(11) | NO | MUL | | FK -> appointments(id) |
| `medicines` | TEXT | NO | | | |
| `instructions` | TEXT | YES | | NULL | |
| `file_path` | VARCHAR(255) | YES | | NULL | PDF handout location |

#### 6.1.9 Table: feedback
**Table 6.9 — Database Schema: feedback**

| Column | Type | Null | Key | Default | Extra |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | INT(11) | NO | PRI | NULL | AUTO_INCREMENT |
| `appointment_id` | INT(11) | NO | MUL | | FK -> appointments(id) |
| `rating` | INT(1) | NO | | | Star index (1-5) |
| `comments` | TEXT | YES | | NULL | |

---

### 6.2 Application Code Implementations

#### 6.2.1 Dynamic Database Session Init (`includes/config.php`)
This code dynamically evaluates the active XAMPP path to generate system-wide assets links automatically, while supporting automated schema updates:

```php
// config.php - Base URL and auto-migrations
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'doctor_system');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script_dir = str_replace('\\', '/', dirname(__DIR__));
    $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    
    $relative_path = '';
    if (!empty($doc_root) && strpos($script_dir, $doc_root) === 0) {
        $relative_path = substr($script_dir, strlen($doc_root));
    }
    define('BASE_URL', rtrim($protocol . $host . $relative_path, '/'));
}
```

#### 6.2.2 AJAX Time-Slot Dispatcher (`patient/get_slots.php`)
This code checks the doctor's weekly location schedule and filters out slots that have already been booked on that day:

```php
require_once '../includes/config.php';

$doctor_id   = intval($_GET['doctor_id'] ?? 0);
$hospital_id = intval($_GET['hospital_id'] ?? 0);
$date        = sanitize($_GET['date'] ?? '');

if (!$doctor_id || !$hospital_id || !$date) {
    echo json_encode(['slots' => []]);
    exit();
}

$day_name = date('l', strtotime($date));

// Fetch active location shift
$loc_q = $conn->prepare("SELECT start_time, end_time, slot_duration FROM doctor_locations WHERE doctor_id = ? AND hospital_id = ? AND day = ?");
$loc_q->bind_param("iis", $doctor_id, $hospital_id, $day_name);
$loc_q->execute();
$loc_res = $loc_q->get_result()->fetch_assoc();

if (!$loc_res) {
    echo json_encode(['slots' => []]);
    exit();
}

// Generate base slots
$slots = [];
$start = strtotime($loc_res['start_time']);
$end   = strtotime($loc_res['end_time']);
$duration = intval($loc_res['slot_duration']) * 60;

// Fetch booked slots for that day
$booked_q = $conn->prepare("SELECT appointment_time FROM appointments WHERE doctor_id = ? AND hospital_id = ? AND appointment_date = ? AND status IN ('pending','approved','completed')");
$booked_q->bind_param("iis", $doctor_id, $hospital_id, $date);
$booked_q->execute();
$booked_res = $booked_q->get_result();
$booked_slots = [];
while ($row = $booked_res->fetch_assoc()) {
    $booked_slots[] = date('H:i', strtotime($row['appointment_time']));
}

for ($i = $start; $i < $end; $i += $duration) {
    $time_str = date('H:i', $i);
    $is_taken = in_array($time_str, $booked_slots);
    $slots[] = [
        'time'  => date('g:i A', $i),
        'value' => date('H:i:s', $i),
        'taken' => $is_taken
    ];
}

echo json_encode(['slots' => $slots]);
```

---

# CHAPTER 7 — EXPERIMENTAL RESULT

### 7.1 Key System Interfaces
The application interface has been fully deployed and tested on the local XAMPP environment:

1.  **Rebranded Cover Header**: Shows the new modern teal-circle **MediSlot** logo and clean typography on the main portal homepage.
2.  **Central Login Interface (`login.php`)**: Features a clean glassmorphic container displaying the custom brand logo. Accounts are protected via role sessions.
3.  **Active Booking Sheet (`patient/book-appointment.php`)**:
    *   Selecting a **Government Hospital** (e.g., AIIMS) dynamically updates the pricing display card to show a token fee of **₹100.00**.
    *   Selecting a **Private Hospital** sets the charge to the doctor's standard rate (e.g., **₹800.00**).
4.  **Mock UPI Checkout Terminal**: Selecting "Online UPI" displays a secure mock QR payment interface. Booking is locked once a valid 12-digit UTR is entered.
5.  **Clean Print Tickets (`patient/ticket.php`)**: Generates a high-contrast clinical print layout, displaying the consultation location, locked fee, and verified transaction reference.
6.  **Universal Topbar Logout Button**: Renders a quick logout button on all sub-pages in both Doctor and Admin panels for faster role switching.

---

### 7.2 Functional Testing Results
**Table 7.1 — Project Functional Test Cases**

| Test Case ID | Test Scenario | Input Data | Expected Outcome | Actual Result |
| :---: | :--- | :--- | :--- | :---: |
| **TC-01** | Account Registration | Valid Name, unique Email, strong Pass | Creates record, sets session. | **PASS** |
| **TC-02** | Secure Role Verification | Accessing `/admin/` as a Patient | Redirects to `login.php`. | **PASS** |
| **TC-03** | Dynamic Location Fee | Select AIIMS (Govt) | Booking fee shows ₹100.00. | **PASS** |
| **TC-04** | Dynamic Private Fee | Select Apollo (Private) | Booking fee shows doctor's standard rate (e.g., ₹800.00). | **PASS** |
| **TC-05** | Real-time AJAX Slots | Select active shift day | Displays clickable unoccupied slots. | **PASS** |
| **TC-06** | Collision Mitigation Lock | Book same slot twice | Rejects the second booking request. | **PASS** |
| **TC-07** | Mock UPI Verification | Enter valid UTR | Registers booking as "Paid via UPI". | **PASS** |
| **TC-08** | Print Boarding Ticket | Click print on completed booking | Loads clean, styled printable PDF layout. | **PASS** |
| **TC-09** | Universal Panel Logout | Click logout button in topbar | Safely clears the session. | **PASS** |

---

### 7.3 Security Testing Results
**Table 7.2 — Security Vulnerability Assurances**

| Vulnerability Checked | Resolution Strategy | System Validation Status |
| :--- | :--- | :---: |
| **SQL Injection** | Parameterized SQL prepared statements on all INSERT, UPDATE, and SELECT operations. | **SECURE** |
| **Cross-Site Scripting (XSS)** | Enforces wrapper functions using `htmlspecialchars()` on all dynamic data displays. | **SECURE** |
| **Password Theft** | Hashing passwords with `password_hash(PASSWORD_BCRYPT)` using 10 salt rounds. | **SECURE** |
| **Route Exploits** | Strict Guard checks (`requireAdmin()`, `requireDoctor()`, etc.) at the top of every dashboard script. | **SECURE** |

---

# CHAPTER 8 — FUTURE SCOPE

While **MediSlot** delivers a robust, secure, and fully verified local appointment solution, it can be extended with the following upgrades for real-world municipal healthcare deployments:

1.  **Telehealth Video Chambers**: Integrate WebRTC frameworks to enable high-definition in-browser video consultations between patients and doctors.
2.  **SMS Queue Reminders**: Integrate SMS gateway APIs (like Twilio or MSG91) to send automated booking alerts and queue number notices.
3.  **Real-Time Live Queue Tracking**: Use WebSockets (Socket.io) to display the active token number being treated in OPD rooms.
4.  **AI Clinic Recommender**: Implement a machine learning classifier to analyze a patient's symptoms and suggest the appropriate clinical department automatically.
5.  **Multi-Tenant SAAS Support**: Re-architect the core directory structure to support isolated operations for multiple clinics and hospital groups on a single hosted network.
6.  **Secure Medical Wallet**: Build a patient health vault allowing users to upload and share their historic medical records securely.

---

# CHAPTER 9 — CONCLUSION

The **MediSlot — Online Doctor Appointment Management System** was successfully planned, designed, developed, and deployed on a local XAMPP web server, fulfilling all core academic and functional criteria.

By using **Core PHP** and **MySQL**, the system demonstrates that highly responsive, stable, and secure portal applications can be built with minimal reliance on heavy front-end libraries. Key features include dynamic location-based pricing, real-time AJAX slot availability checking, and strict collision mitigation.

Furthermore, security is prioritized through password hashing, input sanitization, prepared SQL queries, and role-based guards. **MediSlot** successfully bridges the coordination gap between patients and practitioners, bringing order and transparency to healthcare scheduling.

---

# REFERENCES

1.  **PHP Group (2025)** *PHP Manual: Session Management & Prepared Statements*. Available at: https://www.php.net/docs.php (Accessed: 12 May 2026).
2.  **Oracle Corporation (2025)** *MySQL 8.0 Reference Manual: Referential Integrity and Foreign Key Constraints*. Available at: https://dev.mysql.com/doc/ (Accessed: 14 May 2026).
3.  **Bootstrap Core Team (2025)** *Bootstrap v5.3 Framework: Flexbox Grids and Responsive Styling*. Available at: https://getbootstrap.com/ (Accessed: 18 May 2026).
4.  **Chart.js Project Maintainers (2025)** *Chart.js v4.4 Documentation: HTML5 Canvas Chart Renderings*. Available at: https://www.chartjs.org/ (Accessed: 20 May 2026).
5.  **W3Schools Web Learning (2025)** *Asynchronous JavaScript and XML (AJAX) Fetch API Reference*. Available at: https://www.w3schools.com/js/js_api_fetch.asp (Accessed: 22 May 2026).

---

**End of Project Report**
