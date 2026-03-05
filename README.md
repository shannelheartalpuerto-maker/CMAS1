# Computer Laboratory Monitoring Access System (CLMAS)

A comprehensive web-based system for monitoring computer laboratory access using QR codes, real-time monitoring, and role-based access control.

## Technology Stack

-   **Backend**: PHP 8+ (MVC Architecture)
-   **Database**: Supabase (PostgreSQL) with Row Level Security (RLS)
-   **Frontend**: Tailwind CSS, Vanilla JavaScript
-   **Authentication**: Supabase Auth

## Prerequisites

1.  **PHP 8.0 or higher**: Ensure PHP is installed and added to your system's PATH.
    -   Verify by running `php -v` in your terminal.
2.  **Web Server**: You can use the built-in PHP development server.
3.  **Supabase Account**: A Supabase project with the schema applied.

## Setup & Configuration

1.  **Environment Variables**:
    -   Copy `.env.example` to `.env`.
    -   Update `.env` with your Supabase credentials (`SUPABASE_URL`, `SUPABASE_KEY`, Database details).
    -   Update `js/supabase-client.js` with the same `SUPABASE_URL` and `SUPABASE_KEY`.

2.  **Database Migration**:
    -   Run the SQL script located at `supabase/migrations/20250121120000_initial_schema.sql` in your Supabase SQL Editor.

## How to Run

1.  Open a terminal in the project root (`d:\computer-lab-monitoring-system`).
2.  Start the PHP built-in server:
    ```bash
    php -S localhost:8000
    ```
3.  Open your browser and navigate to:
    -   [http://localhost:8000](http://localhost:8000)

## User Roles & Accounts

Create users via the Sign Up page.

| Role | Permissions | Dashboard |
|------|-------------|-----------|
| **Student** | View Profile, QR Code, History | `student/dashboard.php` |
| **Faculty** | Monitor Classes, Attendance, Grades | `faculty/dashboard.php` |
| **Admin** | Full System Control, Analytics | `admin/dashboard.php` |

## Features

-   **QR Code Attendance**: Kiosk mode for scanning student IDs.
-   **Real-time Dashboard**: Live updates of active sessions.
-   **Security**: Role-based access control and secure authentication.
