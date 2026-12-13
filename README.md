
# Student Grade Management System (SGMS)

**School Grade and Academic Progress Management System**

SGMS is a web-based school management application designed for primary and secondary educational institutions. It centralises the management of students, teachers, classes, assessments, grades, academic deliberations and school report cards within a secure platform.

The application follows a client-server architecture consisting of a REST API developed with Laravel and a user interface built with React.

It provides four separate user spaces: Administrator, Teacher, Student and Parent/Guardian. Each space offers features and permissions tailored to the user's role.

---

## Table of Contents

- [Project Overview](#project-overview)
- [Features](#features)
  - [1. Administrator Space](#1-administrator-space)
  - [2. Teacher Space](#2-teacher-space)
  - [3. Student Space](#3-student-space)
  - [4. Parent or Guardian Space](#4-parent-or-guardian-space)
- [Academic Workflow](#academic-workflow)
- [Technical Architecture](#technical-architecture)
- [Project Structure](#project-structure)
- [Data Model](#data-model)
- [Security](#security)
- [Installation and Configuration](#installation-and-configuration)
- [Running the Application](#running-the-application)
- [Testing](#testing)
- [API Documentation](#api-documentation)
- [Project Status](#project-status)
- [Author and Contributions](#author-and-contributions)
- [License](#license)

---

## Project Overview

School administration involves numerous operations, including student enrolment, teacher assignments, class organisation, assessments, grade entry and validation, academic deliberations and result publication.

SGMS aims to simplify and secure these operations by providing a centralised system in which each participant performs tasks according to their responsibilities.

### Main Objectives

- Centralise school and academic information.
- Simplify the management of students, teachers and legal guardians.
- Automate the calculation of averages and academic results.
- Maintain an audit trail of grade modifications.
- Establish a structured grade validation and deliberation workflow.
- Generate and publish school report cards.
- Allow students and their guardians to access authorised academic information.
- Protect data confidentiality through role-based access control and permissions.

---

## Features

### 1. Administrator Space

The administrator has access to management and supervision features across the entire institution.

#### Account and User Management

- View user accounts.
- Approve or reject registration requests.
- Activate and deactivate accounts.
- Assign roles: administrator, teacher, student and parent/guardian.
- Link user accounts to existing school profiles.
- Modify and manage account-to-profile associations.

#### School Structure Management

- Manage academic years.
- Manage academic periods (terms or semesters).
- Manage education levels.
- Manage educational programmes and streams.
- Manage specialisations.
- Manage classes.
- Manage subjects.
- Manage subjects assigned to classes.
- Configure subject coefficients.

#### Staff and Student Management

- Create and update teacher profiles.
- Create and update student profiles.
- Create and update parent/guardian profiles.
- Manage relationships between students and their parents/guardians.
- Manage student enrolments.
- Assign teachers to classes and subjects.

#### Assessment and Grade Management

- Configure grading scales.
- Manage assessment types.
- Create and manage assessments.
- Define maximum scores and assessment coefficients.
- View and manage grades.
- View grade modification history.
- Approve or reject grades submitted by teachers.

#### Academic Deliberation Management

- Review result proposals submitted by teachers.
- Approve or reject proposals.
- Create and manage official deliberation results.
- Validate results.
- Close deliberations once all required conditions have been met.

#### School Report Card Management

- Generate report cards from official results.
- Calculate overall averages and rankings.
- View and modify draft report cards.
- Add comments and teacher remarks.
- Publish school report cards.

---

### 2. Teacher Space

The teacher space allows teachers to manage educational activities related to their assigned classes and subjects.

Features:

- View teaching assignments.
- View assigned classes and their students.
- View student enrolments.
- View assessments.
- Enter student grades.
- Modify grades according to the applicable management rules.
- View grade history.
- Submit grades for administrative validation.
- Track grade validation status.
- Create academic result proposals.
- Track submitted proposals.
- View accessible academic results and report cards.

---

### 3. Student Space

Each authenticated student has a personal space where they can access their academic information.

Features:

- View personal profile information.
- View school enrolments.
- View class information.
- View obtained grades.
- View official academic deliberation results.
- View academic averages.
- Access published report cards.

Students can only access data associated with their own profiles.

---

### 4. Parent or Guardian Space

The parent/guardian space allows users to monitor the academic progress of students associated with their accounts.

Features:

- View the list of associated students.
- View the profiles of those students.
- View school enrolments.
- View grades.
- View official academic deliberation results.
- View academic averages.
- Access published report cards.

Access is strictly limited to students associated with the authenticated parent or guardian account.

---

## Academic Workflow

SGMS organises school operations into a structured workflow to ensure consistency and traceability throughout the academic process.

### General Workflow

**1. Registration and Account Approval**

- A user submits a registration request.
- The account remains pending until approval.
- The administrator approves or rejects the request.
- Once approved, the administrator assigns a role and links the account to the corresponding school profile.

**2. School Organisation**

- Create academic years and academic periods.
- Configure education levels, classes and subjects.
- Create student and teacher profiles.
- Manage enrolments and teaching assignments.

**3. Assessment Creation**

- The administrator configures grading scales and assessment types.
- Assessments are created for the relevant classes, subjects and academic periods.

**4. Grade Entry**

- Teachers enter student grades.
- Significant grade modifications are recorded in the grade history.

**5. Grade Validation**

- Teachers submit grades for validation.
- The administrator reviews and approves or rejects the submissions.

**6. Academic Deliberations**

- Teachers submit their proposed academic results.
- The administrator reviews the proposals.
- Official results are created and validated.

**7. Closing Academic Deliberations**

- A deliberation cannot be closed until all required validation conditions have been satisfied.

**8. Report Card Generation and Publication**

- Report cards are generated from official results.
- Academic averages and rankings are calculated.
- The administrator reviews and publishes the report cards.

**9. Academic Result Consultation**

- Students and their parents/guardians access results and published report cards through their respective spaces.

---

## Technical Architecture

The project uses an architecture that clearly separates the frontend, backend and database layers.

### Technologies Used

| Component | Technologies |
|---|---|
| User Interface | React 18, JavaScript |
| Frontend Development Tool | Vite 6 |
| Styling | Tailwind CSS 3 |
| Routing | React Router 7 |
| HTTP Requests | Axios |
| Data Management | TanStack Query |
| Internationalisation | i18next, react-i18next |
| Backend | PHP 8.3+, Laravel 13 |
| API | REST API |
| API Authentication | Laravel Sanctum |
| ORM | Eloquent |
| Database | PostgreSQL |
| Backend Testing | PHPUnit, Laravel Testing |
| Frontend Testing | Playwright |
| Version Control | Git, GitHub |

### Component Communication

- The React frontend communicates with the Laravel backend through HTTP requests.
- The backend exposes application functionality through a REST API.
- Laravel Sanctum handles token-based authentication.
- Eloquent manages interactions with PostgreSQL.
- Business logic is primarily centralised in backend services.

---

## Project Structure

```text
Student Grade Management Web-App/
│
├── backend/
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   └── Api/
│   │   │   │       ├── Guardian/
│   │   │   │       ├── Student/
│   │   │   │       └── Teacher/
│   │   │   ├── Middleware/
│   │   │   └── Requests/
│   │   ├── Models/
│   │   ├── Providers/
│   │   ├── Services/
│   │   └── Support/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   │   ├── factories/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── public/
│   ├── resources/
│   ├── routes/
│   ├── tests/
│   │   ├── Feature/
│   │   └── Unit/
│   ├── artisan
│   └── composer.json
│
├── frontend/
│   ├── src/
│   │   ├── assets/
│   │   ├── components/
│   │   ├── features/
│   │   ├── hooks/
│   │   ├── layouts/
│   │   ├── pages/
│   │   └── services/
│   ├── tests/
│   ├── API_COVERAGE.md
│   ├── package.json
│   └── vite.config.js
│
├── design/
│
├── docs/
│   ├── BACKEND_ENHANCEMENT_PROPOSAL.md
│   ├── FRONTEND_API_INTEGRATION.md
│   └── FRONTEND_IMPLEMENTATION_PLAN.md
│
├── tests/
│
├── .gitignore
└── README.md
```

*This representation shows the main project directories and components. Dependency files and generated files are not included.*

---

## Data Model

The database is built around several interconnected entities that support school management operations.

### Users and Profiles

- `users`
- `students`
- `teachers`
- `guardians`
- `student_guardians`

### School Organisation

- `academic_years`
- `academic_periods`
- `education_levels`
- `education_programs`
- `specializations`
- `school_classes`
- `subjects`
- `class_subjects`
- `enrollments`
- `teacher_assignments`

### Assessments and Grades

- `assessment_types`
- `grading_scales`
- `assessments`
- `grades`
- `grade_histories`
- `grade_validations`

### Academic Deliberations and Report Cards

- `deliberations`
- `deliberation_results`
- `report_cards`
- `report_card_items`

Relationships between these entities ensure data consistency and make it possible to track students' academic progress.

---

## Security

Security is an essential aspect of the application.

The implemented mechanisms include:

- Authentication using Laravel Sanctum.
- Role management: `ADMIN`, `TEACHER`, `STUDENT`, `GUARDIAN`.
- Account validation before access to protected features.
- Account activation and deactivation controls.
- Role-based route protection.
- API request validation using Laravel Form Requests.
- Verification of associations between users and their school profiles.
- Restricted access to student data based on the authenticated account.
- Tracking of grade modifications.
- Database transactions for sensitive business operations.
- Protection against unauthorised modifications to official results.

Credentials and sensitive configuration parameters must be stored in environment files and must never be published in the Git repository.

---

## Installation and Configuration

### Prerequisites

Before getting started, make sure you have the following tools installed:

- PHP 8.3 or later.
- Composer.
- Node.js and npm.
- PostgreSQL.
- Git.

### 1. Clone the Repository

```bash
git clone https://github.com/daemonlabs-pixel/Grade-Management-Web-App.git

cd Grade-Management-Web-App
```

### 2. Backend Configuration

Navigate to the backend directory:

```bash
cd backend
```

Install PHP dependencies:

```bash
composer install
```

Create the environment file:

```bash
cp .env.example .env
```

On Windows PowerShell, you can use:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 3. Database Configuration

In `backend/.env`, configure your PostgreSQL connection settings:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sgms
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Make sure to create a PostgreSQL database matching the configured database name beforehand.

### 4. Initial Administrator Account Configuration

Configure the following environment variables in `backend/.env`:

```env
ADMIN_NAME="SGMS Administrator"
ADMIN_EMAIL="admin@example.com"
ADMIN_PASSWORD="YourSecurePassword"
```

Then execute the administrator seeder:

```bash
php artisan db:seed --class=AdminUserSeeder
```

This seeder creates the initial administrator account.

### 5. Run Database Migrations

```bash
php artisan migrate
```

This creates the database tables.

### 6. Start the Backend

```bash
php artisan serve
```

By default, the API is available at:

```text
http://127.0.0.1:8000
```

### 7. Frontend Configuration

Open a second terminal and navigate to the frontend directory:

```bash
cd frontend
```

Install frontend dependencies:

```bash
npm install
```

Start the development server:

```bash
npm run dev
```

By default, the user interface is available at:

```text
http://localhost:5173
```

---

## Running the Application

To use the application locally, both servers must be running simultaneously:

| Component | Command | Address |
|---|---|---|
| Laravel Backend | `php artisan serve` | `http://127.0.0.1:8000` |
| React Frontend | `npm run dev` | `http://localhost:5173` |

Also make sure that the API URL configured in the frontend matches the backend address.

---

## Testing

The project includes backend and frontend tests to verify functionality and help prevent regressions.

### Backend Tests

From the `backend` directory, run:

```bash
php artisan test
```

The tests cover areas including:

- CRUD operations.
- Authentication and account security.
- Role-based permissions.
- Enrolments and teaching assignments.
- Grade management and grade history.
- Grade validation.
- Academic deliberations and official results.
- Report card generation and publication.
- Access to student, teacher and parent/guardian spaces.

### Frontend Tests

From the `frontend` directory, run:

```bash
npm run build
```

This checks the production build.

To run Playwright tests:

```bash
npm run test:routes
```

Frontend tests cover navigation, role-based access and several functional application workflows.

---

## API Documentation

Additional documentation regarding frontend integration and API endpoints is available in:

```text
frontend/API_COVERAGE.md
```

Other technical documents are available in the `docs/` directory:

- `BACKEND_ENHANCEMENT_PROPOSAL.md`
- `FRONTEND_API_INTEGRATION.md`
- `FRONTEND_IMPLEMENTATION_PLAN.md`

---

## Project Status

The main system features have been developed, and the primary academic workflow has been tested end to end.

All four user spaces are operational:

- Administrator
- Teacher
- Student
- Parent/Guardian

The tested end-to-end workflow includes:

- User registration and account approval.
- Linking accounts to school profiles.
- Class organisation and teaching assignments.
- Assessment creation.
- Grade entry and validation.
- Submission and validation of academic deliberation proposals.
- Creation of official results.
- Report card generation and publication.
- Result consultation by students and their parents/guardians.

---

## Author and Contributions

This project was developed as part of a school management system project.

Contributions, suggestions and issue reports are welcome.

To contribute:

1. Create a dedicated branch.
2. Make your changes.
3. Ensure that the relevant tests pass.
4. Submit a Pull Request with a clear description of your changes.

---

## License AND Attribution
If you use, modify, or build upon SGMS, I would appreciate a mention of
DaemonLabs and a link to the original repository.

Original project:
https://github.com/daemonlabs-pixel/Grade-Management-Web-App