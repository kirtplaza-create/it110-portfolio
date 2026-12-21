# Personal Portfolio & Admin Dashboard

A full-stack personal graduation portfolio and private owner dashboard built with **Laravel**, **Inertia.js**, **Vue 3**, **TypeScript**, **Tailwind CSS**, **FormKit**, and **PostgreSQL**.

## Live Demo

- **URL:** https://it110-portfolio-production.up.railway.app
- **Hosting:** Railway (PostgreSQL database, HTTPS enforced in production)

## 1. Setup and Run Instructions

### Prerequisites

- PHP 8.2+ and Composer
- Node.js 20+ and npm
- PostgreSQL

### Installation & Configuration

1. **Clone the repository and enter the project directory:**

    ```bash
    git clone https://github.com/kirtplaza-create/it110-portfolio.git
    cd portfolio-dashboard
    ```

2. **Install PHP and JavaScript dependencies:**

    ```bash
    composer install
    npm install
    ```

3. **Create your local environment file:**
   Copy `.env.example` to `.env` (do not commit `.env` or real database credentials to Git) and generate an application key:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Configure `.env`:**
   Set your application name, URL, and local PostgreSQL credentials in `.env` (see Section 2 below for database details).

5. **Run migrations and build frontend assets:**

    ```bash
    php artisan migrate
    npm run build
    ```

6. **Run the application locally:**
    - **Using Laravel Herd / local web server:** Open the site URL configured for the folder (e.g., `http://portfolio-dashboard.test`) after running `npm run build`.
    - **Using Artisan & Vite dev server:**
        ```bash
        composer run dev
        ```
        _(Or run `php artisan serve` and `npm run dev` in two terminals and visit `http://127.0.0.1:8000`.)_

---

## 2. Chosen Database & Setup

- **Chosen Database:** **PostgreSQL** (`pgsql`)
- **Database Setup Files Included in Repo:**
    - `database/migrations/` — creates the `users`, `projects`, and `contact_messages` tables.

### How to Set Up PostgreSQL

1. Create a new empty PostgreSQL database (for example, `portfolio_db`) using `psql`, pgAdmin, or TablePlus:

    ```sql
    CREATE DATABASE portfolio_db;
    ```

2. Update the PostgreSQL connection variables in your local `.env` file:

    ```env
    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=portfolio_db
    DB_USERNAME=postgres
    DB_PASSWORD=your_local_password
    ```

3. Apply all database migrations:
    ```bash
    php artisan migrate
    ```

---

## 3. Creating the Demo Owner Account

Project management (`/projects/manage`, creating, updating, and deleting projects) is restricted to the single portfolio owner account (`user_id === 1`). After running `php artisan migrate` on a fresh database, create the owner account using either method below:

- **Option A — Register via Browser:**
    1. Start the application and open `/register`.
    2. Register the first user account. Because it is the first record in the `users` table, it receives `id = 1` and automatically acts as the portfolio owner.

- **Option B — Create via Laravel Tinker:**
    ```bash
    php artisan tinker
    ```
    ```php
    \App\Models\User::factory()->create([
        'name' => 'Kirt Gerald Plaza',
        'email' => 'owner@example.com',
        'password' => bcrypt('password'),
        'email_verified_at' => now(),
    ]);
    ```
    Sign in at `/login` using `owner@example.com` and `password`.

---

## 4. Screenshots

### Public Portfolio (`/`)

![Public Portfolio](./docs/screenshots/public-portfolio.png)

### Contact Form (`/#contact`)

![Contact Form](./docs/screenshots/contact.png)

### Owner Dashboard & Project Management (`/projects/manage`)

![Manage Projects Dashboard](./docs/screenshots/manage-projects.png)

### Private Inbox (`/inbox`)

![Private Inbox](./docs/screenshots/inbox.png)

## 5. Summary of Browser Checks

- **Add, Edit, and Delete a Project (Persistence):** Added a new project, updated its fields, and deleted a project in `/projects/manage`, then refreshed the public portfolio (`/`). Every change persisted in PostgreSQL and updated properly on the public page.
- **Submit an Invalid Project (Validation):** Submitted the FormKit project modal with missing required fields (e.g., blank title/description) and invalid URLs. Server-side Form Request validation displayed field errors cleanly without saving invalid records to the database.
- **Check Owner Access (Authentication & Authorization):** Tested `/projects/manage` and project mutation endpoints while signed out (redirected to `/login`) and while signed in as a secondary non-owner user (`id !== 1`, blocked with `403 Forbidden`).
- **Check Responsive Layout:** Inspected the public portfolio, project management dashboard, and modal dialogs across mobile (`375px`) and desktop (`1280px+`) viewports. Layouts adapted cleanly without horizontal overflow or broken controls.
- **Contact Form & Private Inbox (Bonus Module):** Submitted a visitor inquiry through the public contact form on `/` and verified it appeared in `/inbox`, where marking as read and deleting persisted after page refresh.
