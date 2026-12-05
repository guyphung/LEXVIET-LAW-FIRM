# ⚖️ LexViet Counsel — Law Firm Web Application (Topic T5)

**Course:** Web Programming — Personal Assignment (Semester Project)

**Institution:** Ho Chi Minh City University of Technology (HCMUT)

**Student:** Phùng Gia Huy — `2352406`

**Assigned Topic:** T5 — Law Firm Website (`2352406 mod 6 = 4`)

A dynamic, database-driven web application built with **PHP 8** and **MySQL / MariaDB (PDO)**. The platform enables visitors to explore legal services, practice areas, attorney profiles, and office location details, while providing authenticated clients and lawyers with a structured, role-scoped consultation request and case workflow management system.

## ✨ Key Features

### 1. Topic-Specific Business Logic (T5 — Law Firm)

* **Legal Services & Practice Areas:** Browse legal services categorized by practice areas (*Corporate Law, Family Law, Intellectual Property, Real Estate Law*) with transparent consultation fees.

* **Attorney Profiles:** View detailed lawyer profiles including portrait photos, positions, practice areas, biographies, and areas of expertise. Lawyers can also upload or update profile photos directly.

* **End-to-End Consultation Workflow:** Enforces the core Law Firm business pipeline:
  

  $$
  \text{Client} \rightarrow \text{Legal Service} \rightarrow \text{Lawyer} \rightarrow \text{Consultation Request}
  $$

  
  with a four-stage status lifecycle:
  

  $$
  \text{Submitted} \rightarrow \text{Under Review} \rightarrow \text{Accepted} \rightarrow \text{Completed}
  $$

* **Lawyer-Scoped Case Routing & Preferred Contact:** Clients specify their preferred contact method (`Email`, `Phone`, or `In-Person`), preferred consultation datetime, and issue summary (minimum 15 characters). On `public/manage_requests.php`, each logged-in lawyer sees **only the consultation requests assigned to their own `lawyer_profiles.id`**, complete with the client's preferred contact method and email address.

### 2. Dynamic AJAX Interactions (`fetch()` API)

* **AJAX Feature 1 — Live Search & Category Filtering (`public/services.php`):** Asynchronously filters legal services by keyword and Practice Area via `public/ajax_filter_services.php` without reloading the page, including graceful empty-state handling.

* **AJAX Feature 2 — Instant Case Status Update & Deletion (`public/manage_requests.php`):** Allows the assigned Lawyer to update case statuses or delete case records via background `POST` requests returning JSON, updating the DOM and showing live confirmation feedback without refreshing.

* **Instant Theme Switching (`components/header.php`):** Toggles between Executive Light and Dark modes immediately using CSS custom properties while persisting the preference via a background `fetch()` cookie update.

### 3. Authentication, Authorization & Security

* **Role-Based Access Control (RBAC) & IDOR Protection:** Enforces strict server-side `Lawyer` role checks on `manage_services.php` and `manage_requests.php`. AJAX `UPDATE` and `DELETE` queries additionally verify `WHERE id = ? AND lawyer_id = ?` so one lawyer cannot modify another lawyer's assigned cases.

* **Password Security:** Stores salted Bcrypt hashes via `password_hash(..., PASSWORD_DEFAULT)` and verifies credentials with `password_verify()`.

* **Session Hardening & Cache Control:** Uses `session_regenerate_id(true)` on login, `httponly` / `SameSite=Lax` cookie parameters, complete session/cookie destruction on logout, and `Cache-Control: no-store, no-cache, must-revalidate` headers on protected pages to prevent browser Back-button access after logout.

* **SQL Injection & XSS Protection:** All database operations use PDO Prepared Statements; all dynamic HTML output is escaped with `htmlspecialchars()`.

* **Dual Validation:** Combines HTML5/JavaScript client-side validation with mandatory PHP server-side validation and strict status whitelisting.

* **Cookie Persistence:** Remembers user preferences for **Light/Dark Theme** (`site_theme`) and **English/Vietnamese Bilingual UI** (`site_lang`).

### 4. Responsive UI, SEO & Location Integration

* **Executive Legal Design:** Styled with *Playfair Display* and *Inter* fonts, a Navy & Gold color palette, fluid CSS Grid, and responsive media queries for desktop, tablet, and mobile viewports.

* **SEO Practices:** Meaningful page `<title>` tags, keyword-rich `<meta name="description">`, `<html lang>` declarations, semantic HTML5 landmarks (`<header>`, `<nav>`, `<main>`, `<footer>`), breadcrumb navigation, and descriptive image `alt` attributes.

* **Location Integration:** Interactive, lazy-loaded Google Maps `<iframe>` embedded in the global footer alongside LexViet Law Firm's office address (*268 Ly Thuong Kiet Street, District 10, Ho Chi Minh City*), phone number, and contact email.

## 📁 Project Structure

```text
law_firm/
├── app/
│   └── helpers.php              # Shared PHP helper functions & utilities
├── auth/
│   ├── login.php                # User authentication (Bilingual EN/VI)
│   ├── logout.php               # Secure session & cookie termination
│   └── register.php             # Client account registration
├── components/
│   └── header.php               # Global responsive UI, SEO metadata, theme & language toggles
├── config/
│   └── db.php                   # Centralized PDO MySQL connection
├── public/
│   ├── css/                     # Stylesheets (Light/Dark theme tokens & responsive rules)
│   ├── images/                  # Attorney profile photos (tuan.jpg, ha.jpg, etc.)
│   ├── js/                      # Client-side AJAX (fetch) & DOM interaction scripts
│   ├── ajax_filter_services.php # Backend endpoint for AJAX live search & filtering
│   ├── lawyers.php              # Public attorney profiles & Lawyer photo uploader
│   ├── manage_requests.php      # Lawyer-scoped dashboard for AJAX status workflow & deletion
│   ├── manage_services.php      # Lawyer dashboard for Legal Services CRUD
│   ├── request_consultation.php # Client consultation booking form & request history
│   ├── services.php             # Main landing page with AJAX search, filter & map footer
│   ├── set_language.php         # Persists EN/VI language preference cookie
│   └── set_preference.php       # Persists Light/Dark theme preference cookie
├── storage/
│   └── law_firm_db.sql          # Complete MySQL database schema & fictional sample data
└── README.md                    # Project documentation & setup guide
```

## 🗄️ Database Schema (`law_firm_db`)

All tables use InnoDB with `utf8mb4_general_ci` collation and enforced Primary/Foreign Key constraints:

1. **`users`** — User accounts (`id` PK, `full_name`, `email` UNIQUE, `password_hash`, `role` ENUM `['Lawyer', 'Client']`, `created_at`).

2. **`practice_areas`** — Legal categories (`id` PK, `area_name`, `description`).

3. **`lawyer_profiles`** — Attorney profiles (`id` PK, `user_id` FK $\rightarrow$ `users.id`, `practice_area_id` FK $\rightarrow$ `practice_areas.id`, `position`, `biography`, `expertise`, `photo_url`).

4. **`legal_services`** — Firm services (`id` PK, `practice_area_id` FK $\rightarrow$ `practice_areas.id`, `service_name`, `description`, `consultation_fee`).

5. **`consultation_requests`** — Client bookings & case workflow (`id` PK, `client_id` FK $\rightarrow$ `users.id`, `service_id` FK $\rightarrow$ `legal_services.id`, `lawyer_id` FK $\rightarrow$ `lawyer_profiles.id`, `issue_description`, `preferred_contact` ENUM `['Email', 'Phone', 'In-Person']`, `preferred_time`, `status` ENUM `['Submitted', 'Under Review', 'Accepted', 'Completed']`, `created_at`).

## 🚀 Setup & Installation Guide

### Prerequisites

* **XAMPP** (Apache + MariaDB/MySQL + PHP 8.x)

* Modern Web Browser (Chrome / Edge / Firefox)

### Installation Steps

1. **Place the Project in `htdocs`:**

   * Copy the `law_firm` folder into your XAMPP web root:
     `C:\xampp\htdocs\law_firm`

2. **Start Local Servers:**

   * Open the **XAMPP Control Panel** and start both **Apache** and **MySQL**.

3. **Import the Database:**

   * Open `http://localhost/phpmyadmin`.

   * Create a new database named **`law_firm_db`**.

   * Select `law_firm_db`, open the **Import** tab, choose `storage/law_firm_db.sql`, and click **Import**.

4. **Verify Database Configuration:**

   * Confirm `config/db.php` matches your local MySQL credentials (default XAMPP: host `localhost`, dbname `law_firm_db`, user `root`, password `""`).

5. **Launch the Application:**

   * Navigate to `http://localhost/law_firm/public/services.php`.

## 🔑 Sample Login Credentials

> *Note: All accounts, attorney profiles, and case descriptions use fictional sample data for academic demonstration.*

| Role | Full Name | Email Address | Password | Notes / Access Capabilities | 
| ----- | ----- | ----- | ----- | ----- | 
| **Lawyer** | Atty. Trần Thu Hà | `ha.tran@lawfirm.vn` | `password` | Assigned to sample Case `#11`; full Service CRUD & AJAX Case Workflow | 
| **Lawyer** | Atty. Nguyễn Minh Tuấn | `tuan.nguyen@lawfirm.vn` | `password` | Lawyer profile `#1`; full Service CRUD & AJAX Case Workflow | 
| **Client** | *(Register via `/auth/register.php`)* | *(Any new email)* | *(Custom)* | Browse Services/Lawyers, Submit Consultation Requests, Track Case Status | 