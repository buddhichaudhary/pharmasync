# PharmaSync on Laravel: setup (macOS + XAMPP)

This folder is an OVERLAY: it holds only PharmaSync's own files. You copy it on top of a fresh Laravel project.

## 1. Create a fresh Laravel project
(Composer is needed: `brew install composer`, or https://getcomposer.org)

    cd ~/Documents
    composer create-project laravel/laravel pharmasync-laravel

## 2. Copy this overlay on top
    unzip -o ~/Downloads/PharmaSync_Laravel_overlay.zip -d pharmasync-laravel
    cd pharmasync-laravel

## 3. Remove files that belong to Laravel's demo user
    rm -f tests/Feature/ExampleTest.php tests/Unit/ExampleTest.php database/factories/UserFactory.php

## 4. Edit .env  (these lines already exist; change their values)
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=pharmasync_laravel
    DB_USERNAME=root
    DB_PASSWORD=
    SESSION_DRIVER=database
    SESSION_LIFETIME=30

SESSION_LIFETIME is in minutes: 30 = the 30-minute timeout of NFR-02.
Start MySQL in XAMPP first. (The database name is new, so your old plain-PHP `pharmasync` database is untouched.)

## 5. Create the tables, the first pharmacy and the Admin
    php artisan migrate --seed
    php artisan pharmasync:create-admin

If `migrate` asks to create the database, answer yes.

## 6. Run
    php artisan serve
Open http://127.0.0.1:8000 and log in.

## 7. Tests (use an in-memory SQLite database, your MySQL data is never touched)
    php artisan test
