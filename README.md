# ⚖️ LexViet Counsel — Law Firm Web Application (Topic T5)

A dynamic, database-driven web application built with **PHP** and **MySQL (PDO)** for the Web Programming Semester Project (**Topic T5: Law Firm Website**). The platform enables visitors to explore legal services, practice areas, and attorney profiles, while providing authenticated clients and lawyers with a complete consultation request and case workflow management system.

---

## ✨ Key Features

### 1. Topic-Specific Functionality (T5 - Law Firm)
* **Legal Services & Practice Areas:** Browse legal services categorized by practice areas (*Corporate Law, Family Law, Intellectual Property, Real Estate Law*) with transparent consultation fees.
* **Attorney Profiles:** View detailed lawyer profiles including portrait photos, positions, practice areas, biographies, and areas of expertise. Lawyers can also upload/update profile photos directly.
* **Consultation Request & Case Workflow:** Implements the core business logic:
  $$\text{Client} \rightarrow \text{Legal Service} \rightarrow \text{Lawyer} \rightarrow \text{Consultation Request}$$
  Supports a real-time status workflow:
  $$\text{Submitted} \rightarrow \text{Under Review} \rightarrow \text{Accepted} \rightarrow \text{Completed}$$

### 2. Dynamic AJAX Interactions
* **AJAX Feature 1 — Live Search & Category Filtering (`public/services.php`):** Uses the JavaScript `fetch()` API to filter legal services by keyword and Practice Area asynchronously via `public/ajax_filter_services.php` without reloading the page.
* **AJAX Feature 2 — Instant Case Status Update & Deletion (`public/manage_requests.php`):** Allows authorized Lawyers to update consultation request statuses (`Submitted`, `Under Review`, `Accepted`, `Completed`) or delete case records dynamically via background `POST` requests returning JSON.
* **Instant Theme Switching (`components/header.php`):** Toggles between Executive Light and Dark modes instantly using CSS custom properties while persisting the preference via a background `fetch()` cookie update.

### 3. Authentication, Authorization & Security
* **Role-Based Access Control (RBAC):** Supports two distinct roles (`Lawyer` and `Client`). Restricts service CRUD (`manage_services.php`) and case workflow management (`manage_requests.php`) strictly to authenticated Lawyers.
* **Password Security:** Uses PHP `password_hash()` (Bcrypt) and `password_verify()`.
* **SQL Injection & XSS Protection:** All database queries use PDO Prepared Statements; all dynamic HTML output is escaped via `htmlspecialchars()`.
* **Dual Validation:** Implements both client-side JavaScript validation and server-side PHP validation on forms.
* **Cookie Persistence:** Remembers user preferences for **Light/Dark Theme** (`site_theme`) and **English/Vietnamese Bilingual UI** (`site_lang`).

### 4. Responsive UI & SEO
* **Executive Legal Design:** Styled with *Playfair Display* and *Inter* fonts, a Navy & Gold color palette, CSS Grid, and `@media (max-width: 768px)` breakpoints for mobile, tablet, and desktop devices.
* **SEO Practices:** Semantic HTML5 structure (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>`), meta descriptions, breadcrumb navigation, and descriptive image `alt` attributes.

---

## 📁 Project Structure

```text
law_firm/
├── assets/
│   └── images/                  # Attorney profile photos (tuan.jpg, ha.jpg, etc.)
├── auth/
│   ├── login.php                # User authentication (Bilingual EN/VI)
│   ├── logout.php               # Secure session termination
│   └── register.php             # Client account registration
├── components/
│   └── header.php               # Global responsive UI, navigation, theme & language toggles
├── config/
│   └── db.php                   # PDO MySQL database connection
├── public/
│   ├── ajax_filter_services.php # Backend endpoint for AJAX live search & filtering
│   ├── lawyers.php              # Public attorney profiles & Lawyer photo uploader
│   ├── manage_requests.php      # Lawyer dashboard for AJAX case status workflow & deletion
│   ├── manage_services.php      # Lawyer dashboard for Legal Services CRUD
│   ├── request_consultation.php # Client consultation booking form & request history
│   ├── services.php             # Main landing page with search & practice area filter
│   ├── set_language.php         # Persists EN/VI language preference cookie
│   └── set_preference.php       # Persists Light/Dark theme preference cookie
├── law_firm_db.sql              # Complete MySQL database schema & sample data
└── README.md                    # Project documentation
```

---

## 🗄️ Database Schema (`law_firm_db`)

1. **`users`** — Stores user accounts (`id`, `full_name`, `email`, `password_hash`, `role` ENUM `['Lawyer', 'Client']`).
2. **`practice_areas`** — Reference table for legal categories (`id`, `area_name`, `description`).
3. **`lawyer_profiles`** — Attorney details (`id`, `user_id` FK, `practice_area_id` FK, `position`, `biography`, `expertise`, `photo_url`).
4. **`legal_services`** — Firm services (`id`, `practice_area_id` FK, `service_name`, `description`, `consultation_fee`).
5. **`consultation_requests`** — Client bookings and case workflow (`id`, `client_id` FK, `service_id` FK, `lawyer_id` FK, `issue_description`, `preferred_contact`, `preferred_time`, `status`).

---

## 🚀 Setup & Sync Guide (PC $\leftrightarrow$ Laptop)

### Prerequisites
* **XAMPP** (Apache + MySQL)
* Web Browser & **VS Code**

### Installation Steps
1. **Download / Clone the Repository:**
   * Place the project folder inside your XAMPP `htdocs` directory:
     `C:\xampp\htdocs\law_firm`
2. **Start XAMPP:**
   * Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. **Import the Database:**
   * Open `http://localhost/phpmyadmin` in your browser.
   * Create a new database named **`law_firm_db`**.
   * Click on `law_firm_db`, select the **Import** tab, choose the `law_firm_db.sql` file from the project root, and click **Import**.
4. **Check Database Configuration:**
   * Verify `config/db.php` matches your local MySQL credentials (default XAMPP: host `localhost`, dbname `law_firm_db`, user `root`, password `""`).
5. **Launch the Application:**
   * Open `http://localhost/law_firm/public/services.php` in your browser.

---

## 🔑 Sample Login Credentials

| Role | Full Name | Email Address | Password | Access Capabilities |
| :--- | :--- | :--- | :--- | :--- |
| **Lawyer** | Atty. Nguyễn Minh Tuấn | `tuan.nguyen@lawfirm.vn` | `password` | Full CRUD on Services, AJAX Case Status Management, Photo Upload, Book Consultations |
| **Lawyer** | Atty. Trần Thu Hà | `ha.tran@lawfirm.vn` | `password` | Full CRUD on Services, AJAX Case Status Management, Photo Upload, Book Consultations |
| **Client** | *(Register via `/auth/register.php`)* | *(Any email)* | *(Custom)* | Browse Services/Lawyers, Submit Consultation Requests, Track Case Status |
