# Sanitation and Roads Reporting System

A web-based platform that allows citizens to report sanitation, road, and public infrastructure issues in their city. Administrators can manage reports, update statuses, and oversee users through a dedicated dashboard.

---

## Features

### Citizen
- Register and log in with a secure account
- Submit issue reports with type, description, location (map pin), and optional image upload
- Track the status of submitted reports
- Update profile and change password

### Admin
- View all submitted reports with filtering by status and issue type
- Update report status (Under Review → In Progress → Resolved / Rejected) and priority
- Add admin notes to reports
- Manage users (activate, deactivate, promote to admin, delete)
- View system-wide statistics and a summary dashboard

### General
- Public homepage with recent reports and system statistics
- Four issue categories: **Sanitation**, **Lighting**, **Roads**, **Other**
- Interactive map (Leaflet + OpenStreetMap) for pinpointing issue locations
- Session-based authentication with a 1-hour timeout

---

## Tech Stack

| Layer      | Technology                          |
|------------|-------------------------------------|
| Backend    | PHP 8.2                             |
| Database   | MySQL / MariaDB 10.4                |
| Frontend   | HTML5, CSS3, Vanilla JavaScript     |
| Map        | Leaflet.js + OpenStreetMap          |
| Server     | Apache (XAMPP)                      |

---

## Project Structure

```
sanitation_roads_project/
├── admin/
│   ├── dashboard.php       # Admin overview and statistics
│   ├── manage-reports.php  # View, filter, and update all reports
│   ├── manage-users.php    # User management
│   └── settings.php        # System settings
├── assets/
│   ├── css/style.css       # Global stylesheet
│   ├── js/main.js          # Client-side scripts
│   └── images/             # Static images
├── includes/
│   ├── config.php          # DB connection, constants, helper functions
│   ├── auth.php            # Registration, login, session, profile functions
│   ├── reports.php         # Report CRUD and statistics functions
│   └── users.php           # Admin user management functions
├── pages/
│   ├── dashboard.php       # Citizen dashboard
│   ├── submit-report.php   # Report submission form with map
│   ├── my-reports.php      # Citizen's own report list
│   ├── view-report.php     # Single report detail view
│   ├── profile.php         # Profile and password management
│   └── logout.php          # Session termination
├── index.php               # Public homepage
├── login.php               # Login page
├── register.php            # Registration page
├── sanitation_roads_db.sql # Database schema and seed data
└── README.md
```

---

## Database Schema

Three tables power the application:

- **users** — stores citizen and admin accounts (`user_id`, `name`, `email`, `password`, `role`, `phone`, `city`, `is_active`)
- **reports** — stores issue reports (`report_id`, `user_id`, `issue_type`, `description`, `image`, `location_lat`, `location_lng`, `location_address`, `status`, `priority`, `admin_notes`, `resolved_at`)
- **system_settings** — key/value store for site-wide configuration

---

## Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP 8+ + MySQL stack)

### Steps

1. **Clone or copy** the project into your XAMPP web root:
   ```
   C:\xampp\htdocs\sanitation_roads_project\
   ```

2. **Start Apache and MySQL** from the XAMPP Control Panel.

3. **Create the database** in phpMyAdmin (or MySQL CLI):
   ```sql
   CREATE DATABASE sanitation_roads_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```

4. **Import the schema and seed data**:
   - In phpMyAdmin, select `sanitation_roads_db` → Import → choose `sanitation_roads_db.sql`
   - Or via CLI:
     ```bash
     mysql -u root sanitation_roads_db < sanitation_roads_db.sql
     ```

5. **Configure the site URL** in `includes/config.php` if your port differs from 82:
   ```php
   define('SITE_URL', 'http://localhost:82/sanitation_roads_project');
   ```

6. **Open the app** in your browser:
   ```
   http://localhost:82/sanitation_roads_project/
   ```

---

## Demo Credentials

| Role    | Email                | Password |
|---------|----------------------|----------|
| Admin   | admin@example.com    | 123456   |
| Citizen | ahmed@example.com    | 123456   |

---

## Configuration Reference

All key settings live in `includes/config.php`:

| Constant         | Default                              | Description                     |
|------------------|--------------------------------------|---------------------------------|
| `DB_HOST`        | `localhost`                          | Database host                   |
| `DB_USER`        | `root`                               | Database username                |
| `DB_PASS`        | *(empty)*                            | Database password                |
| `DB_NAME`        | `sanitation_roads_db`                | Database name                    |
| `SITE_URL`       | `http://localhost:82/...`            | Base URL of the application      |
| `UPLOAD_DIR`     | `uploads/` (project root)            | Directory for uploaded images    |
| `SESSION_TIMEOUT`| `3600`                               | Session duration in seconds      |

---

## Report Statuses

| Status       | Meaning                                  |
|--------------|------------------------------------------|
| Under Review | Newly submitted, awaiting admin review   |
| In Progress  | Admin acknowledged, work underway        |
| Resolved     | Issue has been fixed                     |
| Rejected     | Report was dismissed by admin            |

---

## Image Uploads

Uploaded report images are stored in the `uploads/` directory (created automatically on first upload). Allowed formats: JPEG, PNG, GIF, WebP. Maximum file size: **5 MB**.

---

## License

This project is intended for educational and academic use.
