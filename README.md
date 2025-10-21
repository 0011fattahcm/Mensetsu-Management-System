# Mansetsu Management System (JECA)

**Mansetsu Management System (JECA)** is a web-based scheduling and coordination platform designed to manage online interview sessions (面接 / *mensetsu*) between JECA, TSK, and Kumiai.  
Built using **PHP Native**, this system centralizes the registration, scheduling, and reporting process for **Tokutei Ginou (SSW)** and **Ginou Jisshu (Technical Intern)** interviews via Zoom or other online platforms.

---

## 🧱 System Overview

This system was developed to support the administrative process of managing candidate interviews efficiently.  
It enables administrators to plan interview sessions, register participants, assign companies (TSK/Kumiai), and track interview results — all within a unified dashboard.

The goal is to replace manual Excel or chat-based scheduling workflows with a structured, centralized, and secure web system.

---

## ⚙️ Core Features

### 👨‍💼 Admin Side
- Create and manage interview sessions (date, time, Zoom link).  
- Assign candidates to TSK/Kumiai sessions.  
- Track attendance and interview results.  
- Export interview data in Excel format.  
- Manage TSK and Kumiai information.  
- Dashboard overview with interview statistics.

### 🧑‍🎓 Candidate Side
- View assigned interview schedule.  
- Receive session details and Zoom link.  
- Status updates: *Scheduled*, *Completed*, *Selected*, or *Not Selected*.  
- Simple user interface for checking upcoming sessions.

### 💻 System Functions
- Automatic session ID generation.  
- Timezone management for Japan (JST).  
- Integration field for Zoom meeting URLs.  
- Search and filter by TSK, Kumiai, or date.  
- CSV/Excel export of all interview data.

---

## 🧩 Technology Stack

| Layer | Technology |
|-------|-------------|
| **Language** | PHP 8+ |
| **Framework** | Native PHP (MVC structured) |
| **Database** | MySQL |
| **Frontend** | HTML5, CSS3, JavaScript, Bootstrap 5 |
| **Export** | PhpSpreadsheet |
| **Authentication** | Session-based login system |
| **Environment** | Apache (XAMPP/LAMP) |

---

## 📦 Installation Guide

### Prerequisites
- PHP ≥ 8.0  
- MySQL ≥ 5.7  
- Apache web server  
- Composer (optional, for PhpSpreadsheet)  

### Steps
1. Clone or download the repository:
   ```bash
   git clone https://github.com/yourusername/jeca-mansetsu-management.git
   ```
2. Install dependencies:
   ```bash
   composer install
   ```
3. Create a database (e.g., `db_mansetsu_jeca`) and import the SQL schema:
   ```sql
   source /database/db_mansetsu_jeca.sql
   ```
4. Edit database configuration in `config/koneksi.php`:
   ```php
   $db_host = "localhost";
   $db_user = "root";
   $db_pass = "";
   $db_name = "db_mansetsu_jeca";
   ```
5. Access the system locally:
   ```
   http://localhost/jeca-mansetsu-management/
   ```

---

## 🧠 Project Structure

```
📦 jeca-mansetsu-management
 ┣ 📁 assets/               # CSS, JS, and image files
 ┣ 📁 includes/             # Session and utility functions
 ┣ 📁 admin/                # Admin dashboard pages
 ┣ 📁 candidate/            # Candidate pages for viewing schedules
 ┣ 📁 export/               # Excel export scripts (PhpSpreadsheet)
 ┣ 📁 database/             # Database schema and seed data
 ┣ 📁 vendor/               # Composer dependencies
 ┣ 📄 index.php             # Main entry point
 ┣ 📄 config/koneksi.php    # Database configuration
 ┣ 📄 composer.json         # Composer configuration file
 ┗ 📄 README.md             # Documentation file
```

---

## 🧾 Database Schema Overview

### **Table: tsk_list**
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Primary key |
| `company_name` | VARCHAR(150) | TSK company name |
| `industry` | VARCHAR(100) | Field of work |
| `contact_person` | VARCHAR(100) | Person in charge |
| `email` | VARCHAR(100) | Contact email |
| `created_at` | DATETIME | Record timestamp |

### **Table: kumiai_list**
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Primary key |
| `name` | VARCHAR(150) | Kumiai name |
| `region` | VARCHAR(100) | Area of responsibility |
| `contact` | VARCHAR(100) | Person in charge |
| `created_at` | DATETIME | Record timestamp |

### **Table: interviews**
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Primary key |
| `session_code` | VARCHAR(50) | Unique session code |
| `date` | DATE | Interview date |
| `time` | TIME | Interview time (JST) |
| `zoom_link` | TEXT | Zoom meeting URL |
| `tsk_id` | INT | Linked TSK company |
| `kumiai_id` | INT | Linked Kumiai |
| `status` | ENUM('scheduled','completed') | Status of session |
| `created_at` | DATETIME | Creation timestamp |

### **Table: participants**
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Primary key |
| `name` | VARCHAR(100) | Candidate name |
| `email` | VARCHAR(100) | Candidate email |
| `interview_id` | INT | Assigned interview |
| `result` | ENUM('pending','selected','not_selected') | Interview result |
| `remarks` | TEXT | Notes or comments |
| `created_at` | DATETIME | Registration timestamp |

---

## 📤 Excel Export Specification

- Export participant data by interview session.  
- Columns: Candidate Name, TSK, Kumiai, Date, Time, Result, Remarks.  
- Filename pattern:
  ```
  Mansetsu_[SessionCode]_[Date].xlsx
  ```
- Uses **PhpSpreadsheet** for styling and formatting.

---

## 🔐 Security Features

- Admin login required for data operations.  
- Session-based access protection.  
- Input sanitization to prevent SQL injection.  
- CSRF protection for form submission.

---

## 🚀 Deployment Guide

1. Upload project files to hosting root (`/var/www/html/` or `public_html`).  
2. Adjust database credentials in `config/koneksi.php`.  
3. Ensure `vendor/` folder is uploaded or run `composer install`.  
4. Set writable permissions for `/export/` directory.  
5. Access live site via:
   ```
   https://mansetsu.jecaid.com/
   ```
---

## 🏷️ Keywords
`PHP` `MySQL` `Interview Management` `Mansetsu System` `JECA` `Tokutei Ginou` `Ginou Jisshu` `Zoom Scheduler` `PhpSpreadsheet`
