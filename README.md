<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

=========================================================
LATARSMART PA - PROJECT SETUP & RUN GUIDE
=========================================================

--- PHASE 1: THE ENVIRONMENT SETUP ---
You need PHP, Node.js, and a Database.

1. Install Herd
   - Download and install Laravel Herd (https://herd.laravel.com/). 
   - It installs PHP, Composer, and the web server automatically.
   - Open Herd and ensure the service is running (green checkmark in system tray).

2. Install Node.js
   - Download and install Node.js (LTS version) from https://nodejs.org/.
   - Open a terminal and run `node -v` and `npm -v` to ensure it is installed.

3. Install a Database GUI (Optional but recommended)
   - Download TablePlus or DBeaver to easily view your database tables.


--- PHASE 2: SETTING UP THE PROJECT ---
1. Get the Project Files
   - Place your project folder into Herd's directory. 
     (Usually: C:\Users\YourName\Herd or ~/Herd).
   - Open your terminal and navigate to the project: cd Herd/your-project-name

2. Install PHP Dependencies
   - Run this command to install all the Laravel packages:
     composer install

3. Install Node Dependencies
   - Run this command to install your CSS and JS build tools:
     npm install

4. Set up the Environment File
   - Ensure you have a .env file in the root of your project.
   - Open it and verify the database credentials match your local setup.

5. Generate the App Key
   - Run this command to secure the app:
     php artisan key:generate


--- PHASE 3: DATABASE & SEEDING ---
1. Create the Database
   - Open TablePlus (or your GUI) and create a new empty database named 
     "latarbook" (or whatever your .env file specifies).

2. Run Migrations & Seeders
   - This builds all tables (users, rooms, bookings) and populates test data:
     php artisan migrate:fresh --seed

3. Link the Storage Folder
   - Critical for Report uploads to work correctly:
     php artisan storage:link


--- PHASE 4: RUNNING THE APP ---
1. Start the Vite Server
   - Open a terminal in the project folder and run:
     npm run dev
   - Keep this terminal open while developing.

2. Open the App
   - Because you are using Herd, go to your browser and visit:
     http://your-project-name.test


--- PHASE 5: LOGGING IN (TEST CREDENTIALS) ---
- ADMIN Account: admin@test.com  | Password: password
- STAFF Account: staff@test.com  | Password: password


--- PHASE 6: BEFORE PRESENTING (PRODUCTION BUILD) ---
To make the app run fast and clean for the presentation without the dev terminal:

1. Stop the `npm run dev` terminal (Ctrl+C).
2. Run this command to compile the final CSS/JS files:
   npm run build
3. You can now present the app without any terminals open!

=========================================================

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
