Here is a comprehensive `README.md` designed for your GitHub repository. I have expanded it significantly to include the project's purpose, features, architecture, and troubleshooting steps. 

This will act as a complete manual so that if anyone (or your lecturer) asks how it works, you can just point them here.

Copy the code below and save it as `README.md` in the root of your project folder.

***

```markdown
# LATARSMART PA - Meeting Room Booking System

🔗 **Live Demo:** [https://latarbook.laravel.cloud](https://latarbook.laravel.cloud)

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)

A comprehensive, role-based room booking and scheduling system built for LATARSMART PA. This application streamlines the process of reserving meeting rooms, managing schedules, uploading meeting reports, and handling user accounts.

---

## 📖 Table of Contents
1. [Features](#-features)
2. [Tech Stack](#-tech-stack)
3. [Prerequisites (Environment Setup)](#-prerequisites-environment-setup)
4. [Installation Guide (From Scratch)](#-installation-guide-from-scratch)
5. [Test Accounts](#-test-accounts)
6. [Architecture & Project Structure](#-architecture--project-structure)
7. [Troubleshooting & FAQs](#-troubleshooting--faqs)
8. [Production Build](#-production-build)

---

## ✨ Features

### 🔐 Authentication & Authorization
- Secure login and logout.
- Role-based access control (Admin vs. Staff) using custom middleware (`AdminVerifier`, `StaffVerifier`).
- Users are automatically redirected to their respective dashboards upon login.

### 🏢 Admin Capabilities
- **Dashboard:** View all rooms in a Grid or Timeline view. Filter by floor, capacity, and amenities.
- **Booking System:** Book rooms via a custom popup modal with built-in validation (overlap prevention, working hours 8AM-5PM, time validation).
- **My Bookings:** View all bookings, filter by Upcoming, Past, or Cancelled. Edit or cancel existing bookings.
- **Schedule Viewer:** Interactive weekly calendar showing color-coded blocks based on departments.
- **Reports Management:** Upload meeting minutes, PDFs, and images to specific bookings.
- **Account Management:** Full CRUD (Create, Read, Update, Delete) access to all system users.

### 👥 Staff Capabilities
- **Dashboard:** View a personalized greeting, stats, and upcoming schedules.
- **My Schedule:** View the weekly calendar restricted only to their department's bookings.
- **Reports:** Read-only access to view and download reports for their department.
- **Profile:** Read-only access to their account info. Can only edit their Name and Phone Number (Cannot change their Department or Role).

---

## 🛠 Tech Stack
- **Backend:** Laravel 11/12 (PHP 8.3+)
- **Frontend:** Blade Templating, Vanilla JavaScript, Custom CSS (Dark Mode Theme)
- **Database:** MySQL
- **Build Tool:** Vite
- **Icons:** Lucide SVG Icons
- **Development Environment:** Laravel Herd

---

## ⚙️ Prerequisites (Environment Setup)
Before running this project, you must install the following tools on your computer:

1. **Laravel Herd:** Download and install [Herd](https://herd.laravel.com/). It provides PHP, Composer, and a local web server.
   - *Ensure Herd is running in your system tray.*
2. **Node.js:** Download and install the LTS version from [Node.js](https://nodejs.org/).
3. **Database GUI (Optional but recommended):** Download [TablePlus](https://tableplus.com/) or [DBeaver](https://dbeaver.io/) to view your database.

---

## 🚀 Installation Guide (From Scratch)

### Step 1: Clone the Repository
Place the project folder into your Herd directory (e.g., `C:\Users\YourName\Herd` or `~/Herd`).
Open your terminal and navigate into the folder:
```bash
cd Herd/latarsmart-pa
```

### Step 2: Install Dependencies
Install the required PHP and Node packages:
```bash
composer install
npm install
```

### Step 3: Environment Setup
1. Copy the `.env.example` file and rename it to `.env`.
2. Generate the application key:
   ```bash
   php artisan key:generate
   ```
3. Open `.env` and configure your database connection (see Step 4).

### Step 4: Database Setup
1. Open TablePlus (or your preferred GUI).
2. Create a new empty MySQL database named `latarsmart` (or whatever you prefer).
3. Update your `.env` file to match:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=latarsmart
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### Step 5: Migrate & Seed
This command will create all the tables and add the 4 rooms, the 4 default departments, and two starter accounts (admin and staff). No sample bookings are created, so the schedule starts empty.
```bash
php artisan migrate:fresh --seed
```

### Step 6: Link Storage
This is critical for the Report File Upload feature to work properly.
```bash
php artisan storage:link
```

### Step 7: Run the Application
Open **two** terminal windows in the project folder.

**Terminal 1 (Vite Compiler):**
```bash
npm run dev
```
*(Keep this running while developing)*

**Terminal 2:** 
Because you are using Herd, you do **not** need `php artisan serve`. Simply open your browser and go to:
```text
http://latarsmart-pa.test
```

---

## 🔑 Test Accounts
The database seeder generates two primary accounts for testing:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@latar.com` | `password` |
| **Staff** | `staff@latar.com` | `password` |

*(Change these passwords after the first login on a live site.)*

---

## 📂 Architecture & Project Structure

Here is a quick overview of how the files are organized:

- **Controllers (`app/Http/Controllers`)**
  - `AuthController`: Handles login/logout logic.
  - `BookingController`: Handles fetching and cancelling bookings for the "My Bookings" page.
  - `DashboardController`: Handles the heavy lifting for the Admin/Staff dashboards and schedules.
  - `ProfileController`: Handles Account settings, user creation, and profile editing.
  - `ReportController`: Handles file uploads and report listings.
  - `RoomController`: Handles the validation and creation of room bookings.
- **Models (`app/Models`)**
  - `User`: Core auth model, has a One-to-One relation with `Profile`.
  - `Profile`: Stores user phone numbers, language preferences, and notification toggles.
  - `Room`: Stores room details (name, floor, capacity, amenities JSON).
  - `Booking`: The core booking model. Has relations to `Room`, `User`, and `Report`.
  - `Report`: Stores uploaded file metadata.
- **Views (`resources/views`)**
  - `admin/`: Views strictly for Admin (Dashboard, Admin Schedules, Admin Bookings).
  - `staff/`: Views strictly for Staff (Staff Schedule).
  - `shared/`: Views used by both roles (Account Settings, Reports, Account Tabs).
  - `components/`: Reusable Blade components (Header, Sidebar, Modals, Room Cards, Schedule Grids).

---

## 🛠 Troubleshooting & FAQs

**Q: The CSS looks broken or missing.**
A: Run `npm run build` (or ensure `npm run dev` is actively running in a terminal).

**Q: I get a "500 Server Error" when uploading a report.**
A: You likely forgot to run `php artisan storage:link`. This creates a shortcut so the browser can access files stored in the `storage/app/public` folder.

**Q: I get a "419 Page Expired" error when submitting a form.**
A: You are missing the `@csrf` token inside your `<form>` tag. Ensure all POST forms have `@csrf`.

**Q: I cannot edit a booking on the "My Bookings" page.**
A: The edit functionality is handled via a custom modal that re-uses the creation logic. Ensure your JavaScript is enabled and the modal is loading correctly.

**Q: How do I change the colors or branding?**
A: All global colors are stored as CSS variables in `resources/css/app.css` under the `:root` selector. The logo can be changed in `resources/views/components/header.blade.php`.

---

## 🚢 Production Build (Before Presenting)
When you are done developing and need to present or deploy the app, you should compile the assets to remove the Vite dev server dependency.

1. Stop the `npm run dev` terminal (Ctrl+C).
2. Run:
   ```bash
   npm run build
   ```
3. In your `.env` file, change `APP_ENV=local` to `APP_ENV=production` and `APP_DEBUG=true` to `APP_DEBUG=false`.
4. (Optional) Clear the Laravel cache:
   ```bash
   php artisan optimize:clear
   ```