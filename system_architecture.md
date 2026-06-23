# System Architecture: UCER College Management System

This document outlines the architectural design and structural components of the UCER College Management System (UCER Portal).

## 1. Architectural Overview
The UCER Portal is built on a standard **3-Tier Architecture**, which separates the system into three logical layers: Presentation, Application (Business Logic), and Data. This decoupling ensures modularity, easier maintenance, and scalability.

```mermaid
graph TD
    subgraph "Client Layer (Presentation)"
        B[Web Browser]
        UI[HTML5 / Tailwind CSS / JS]
    end

    subgraph "Server Layer (Logic)"
        S[XAMPP / Apache Server]
        PHP[PHP Processing Engine]
        AUTH[Authentication & Session Mgmt]
        MOD1[Attendance Module]
        MOD2[Library Module]
        MOD3[Helpdesk Module]
    end

    subgraph "Data Layer"
        DB[(MySQL Database)]
    end

    B <--> UI
    UI <--> PHP
    PHP <--> DB
    PHP --- AUTH
    PHP --- MOD1
    PHP --- MOD2
    PHP --- MOD3
```

---

## 2. Layered Responsibilities

### Tier 1: Presentation Layer
*   **Technologies**: HTML5, CSS3 (Tailwind CSS), JavaScript (vanilla).
*   **Role**: Handles user interaction and data visualization. 
*   **Key Files**: `index.php` (Main Landing), `navbar.php`, `dashboard.php`.
*   **Features**: Responsive UI, dynamic sliders, real-time news updates, and role-based navigation.

### Tier 2: Application Layer (Business Logic)
*   **Technology**: PHP (Server-Side).
*   **Role**: Processes user requests, validates data, handles file uploads, and communicates with the database.
*   **Modules**:
    *   **Attendance Management**: Logic for marking attendance and generating percentage reports (`mark_attendance.php`, `save_attendance.php`).
    *   **Library System**: Workflow for book issuance, return tracking, and inventory management (`issue_book.php`, `return_book.php`).
    *   **Helpdesk**: Complaint routing and status tracking (`complaint_form.php`, `track_complaint.php`).
    *   **Authentication**: Secure login for Students, Librarians, and Staff (`login.php`, `student_login.php`).

### Tier 3: Data Layer
*   **Technology**: MySQL.
*   **Role**: Persistent storage of system data.
*   **Schema Overview**:
    *   `students`: Personal and academic details.
    *   `books`: Catalog of library resources.
    *   `attendance_records`: Daily logs of student presence.
    *   `complaints`: Records of student/staff grievances.
    *   `news_events`: Dynamic content for the portal frontpage.

---

## 3. Data Flow Diagram (DFD)

The following diagram illustrates how data moves from a user request to the database and back.

```mermaid
sequenceDiagram
    participant User as Student/Staff
    participant UI as Frontend (Browser)
    participant Server as PHP Logic (Apache)
    participant DB as MySQL Database

    User->>UI: Input Data (e.g., File Complaint)
    UI->>Server: POST Request (complaint_form.php)
    Server->>Server: Validate Input & Check Session
    Server->>DB: INSERT INTO complaints (...)
    DB-->>Server: Success Confirmation
    Server->>UI: Redirect with Success Message
    UI->>User: Display "Complaint Filed Successfully"
```

---

## 4. Key Security Controls
*   **Session Management**: PHP `$_SESSION` is used to maintain state and restrict access to dashboards.
*   **Input Sanitization**: Basic mysqli escaping (or prepared statements where applicable) to prevent SQL Injection.
*   **Role-Based Access Control (RBAC)**: Specific files are restricted based on user types (e.g., only librarians can access `add_book.php`).

---

## 5. Technology Stack Summary
| Component | Technology |
| :--- | :--- |
| **Operating System** | Windows (XAMPP Environment) |
| **Server** | Apache 2.4 |
| **Backend** | PHP 7.4/8.x |
| **Frontend** | HTML5, CSS3, Tailwind CSS |
| **Database** | MySQL |
| **Iconography** | FontAwesome |
| **Scripts** | JavaScript, AJAX (for dynamic updates) |
