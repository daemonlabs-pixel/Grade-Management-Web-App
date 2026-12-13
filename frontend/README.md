# SGMS – Frontend Application

This React application provides the user interface for the **Student Grade Management System (SGMS)**. It communicates with the Laravel-developed REST API, which is accessible under the `/api` prefix.

## Prerequisites

- Node.js and npm.
- The Laravel backend installed and configured.
- The backend server accessible at `http://127.0.0.1:8000`.

## Installation and Startup

From this directory (`frontend/`):

```bash
npm install
npm run dev
```

The application is available by default at:

```text
http://localhost:5173
```

The backend server must be started separately from the `backend/` directory:

```bash
php artisan serve
```

## API Configuration

Vite is configured by default with a proxy that forwards `/api` requests to the Laravel backend.

Two environment variables allow you to customize this configuration:

| Variable | Description |
|---|---|
| `VITE_BACKEND_URL` | Changes the target address of the Vite proxy. |
| `VITE_API_BASE_URL` | Changes the base URL used by the frontend to communicate with the API. |

By default, the backend is accessible at `http://127.0.0.1:8000`.

## Initial Administrator Account

The application does not provide public registration for administrator accounts.

To create the first administrator account:

1. Configure the following variables in the `backend/.env` file:

```env
ADMIN_NAME="SGMS Administrator"
ADMIN_EMAIL="admin@example.com"
ADMIN_PASSWORD="YourSecurePassword"
```

2. From the `backend/` directory, run:

```bash
php artisan db:seed
```

The `AdminUserSeeder` creates an administrator account with the `ADMIN` role, approved and active, if the configured email address does not already exist.

The password is automatically hashed. The seeder does not overwrite the information of an existing account.

You can then log in through the frontend login page using the configured credentials.

**Important:** Administrator credentials must remain in the backend environment file. Never place them in frontend environment variables or source code.

## Public Registration and Account Approval

Public registration is reserved for regular user accounts.

When a user registers:

- Their account is created with the `PENDING` status.
- Their role is initially set to `NULL`.
- No student, teacher, or parent/guardian profile is created automatically.

The administrator must then approve the account, assign it a role, and associate it with an existing school profile through the user account management interface.

Access to the corresponding user area becomes available once these operations have been completed.

## API Documentation

- [API Coverage Inventory](./API_COVERAGE.md): Mapping between implemented routes and frontend screens.
- [Frontend/API Integration Documentation](../docs/FRONTEND_API_INTEGRATION.md): Request validation, response formats, filters, and authorization rules.

## Available Commands

| Command | Description |
|---|---|
| `npm install` | Installs dependencies. |
| `npm run dev` | Starts the development server. |
| `npm run build` | Generates the production build bundle. |
| `npm run preview` | Previews the production build. |
| `npm run test:routes` | Runs frontend tests using Playwright. |