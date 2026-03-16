## Running with Docker (Recommended)

To spin up the entire stack (Laravel, Vue, MySQL, Nginx) quickly:

```bash
# 1. Build and start containers
docker-compose up -d --build

# 2. Setup backend (Migration & Seeding)
docker compose exec task-manager-app php artisan migrate --seed
```

- **Frontend:** [http://localhost:5173](http://localhost:5173)
- **Backend API:** [http://localhost:8000](http://localhost:8000)

---

## 🚀 Local Setup (Manual)

### Prerequisites
- PHP 8.3+
- Composer
- Node.js & npm
- MySQL 8

### 1. Backend Setup (Laravel)
```bash
cd backend

# Install dependencies
composer install

# Configure environment
cp .env.example .env
# Edit .env to set your DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Generate app key
php artisan key:generate

# Run migrations and seed data
php artisan migrate --seed

# Start the server
php artisan serve
```

### 2. Frontend Setup (Vue 3)
```bash
cd frontend

# Install dependencies
npm install
npm install vite-plugin-vuetify --save-dev

# Start the dev server
npm run dev
```

The frontend will be available at `http://localhost:5173`.

---

## 🔑 Login Credentials

The database seeder creates the following test accounts (all passwords are `password`):

| Role  | Email | Password |
|-------|-------|----------|
| **Admin** | admin@example.com | password |
| **User**  | john@example.com  | password |
| **User**  | jane@example.com  | password |

---

## 🛠 Features & Architecture

### Backend (Laravel 11)
- **Authentication:** Token-based security using **Laravel Sanctum**.
- **Authorization:** Role-based access control (RBAC) implemented via **Laravel Policies**.
  - `Admin`: Can view, create, update, and delete all tasks.
  - `User`: Isolated to their own tasks only.
- **Validation:** Strict data validation using **Form Requests**.
- **API Resources:** Clean JSON response structures.

### Frontend (Vue 3 + Vuetify + TS)
- **Theme:** Modern, premium design using **Vuetify 3**.
- **State Management:** **Pinia** for auth and user session handling.
- **Routing:** **Vue Router** with navigation guards (protected routes).
- **Features:** 
  - Server-side pagination.
  - Live search by title.
  - Status filtering.
  - Color-coded status chips.
  - Reusable Task Form (Create/Edit modal).

---

## 📝 Assumptions & Simplifications
- **Delete Strategy:** Hard delete was chosen for tasks as per the minimal scope requirements.
- **Task Assignment:** In the current version, only Admins can reassign tasks to other users. Regular users are forced to assign tasks to themselves.
- **Due Date:** Due dates are optional.
- **Security:** CSRF protection is configured for the SPA, and SQL Injection/XSS is mitigated via Laravel's ORM and Vue's template escaping.

---

## 📄 Documentation
Answers to the performance and security questions can be found in `ANSWERS.md`.
