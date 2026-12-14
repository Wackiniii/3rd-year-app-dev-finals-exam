# 3rd-year-app-dev-finals-exam

## Group Members
- Bacarro
- Padilla
- Rosal
- Sangueza

# AGOS: Barangay Drainage Monitoring and Issue Ticketing System for Barangay Anabu 1-A
Project **AGOS System** aims to build a web-based barangay drainaige monitoring and ticket management built by PHP for the residents and barangay officials

## User Roles & Core Modules
1. **Resident (`users`)**
2. **Barangay Official (`barangay_officials` : `role = 'official'`)**
3. **Administrator (`barangay_officials` : `role = 'admin'`)**

## Tech Stack
- **backend:** PHP 8+ 
- **database:** MySQL / MariaDB (`agos_db`)
- **frontend:** HTML5, CSS3
- **local environment:** XAMPP

## Testing The AGOS System
- Make sure to enable Apache and MySQL before testing the system
- Make sure to paste the schema on the sql tab on phpmyAdmin
- Login to Admin Account first to add residents `Email: admin@agos.local | Password: AGOS_admin2026`

## Project Structure
    3rd-year-app-dev-finals-exam/
    ├── assets/
    │   ├── css/
    │   │   └── style.css
    │   └── uploads/
    ├── core/
    │   ├── dbConfig.php
    │   ├── handleForms.php
    │   ├── models.php
    │   └── validation.php
    ├── sql/
    │   └── schema.sql
    ├── admin_dashboard.php
    ├── index.php
    ├── login.php
    ├── official_dashboard.php
    ├── post_announcement.php
    ├── profile.php
    ├── README.md
    ├── register_official.php
    ├── registration.php
    ├── resident_dashboard.php
    ├── submit_ticket.php
    └── update_ticket.php
