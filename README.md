# Event Management System

## About the Project

The Event Management System is a web-based application developed using Laravel. It is designed to make event management easier by providing a platform to organize, manage, and maintain event-related information.

This project demonstrates the use of Laravel framework, database management, web development technologies, and CRUD operations.

## Features

- Event management
- Create, view, update, and delete event records
- Manage event-related information
- Database integration
- User-friendly web interface
- Organized application structure using Laravel
- Responsive frontend design

## Technologies Used

- **Backend:** PHP, Laravel
- **Frontend:** HTML, CSS, JavaScript
- **Styling:** Tailwind CSS
- **Database:** MySQL
- **Build Tool:** Vite
- **Package Manager:** Composer, NPM

## Project Structure

```text
Event-Management-System/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── tests/
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── vite.config.js
└── README.md
```

## Installation and Setup

Follow these steps to run the project locally.

### 1. Clone the Repository

```bash
git clone https://github.com/munawaralishykh/Event-Management-System.git
```

### 2. Navigate to the Project Directory

```bash
cd Event-Management-System
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install Node Dependencies

```bash
npm install
```

### 5. Create Environment File

```bash
cp .env.example .env
```

For Windows Command Prompt, use:

```cmd
copy .env.example .env
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Configure Database

Open the `.env` file and configure your database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_management
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in MySQL before running migrations.

### 8. Run Database Migrations

```bash
php artisan migrate
```

### 9. Start the Development Server

```bash
php artisan serve
```

Open the following URL in your browser:

http://127.0.0.1:8000

### 10. Run Frontend Development Server

```bash
npm run dev
```

## Purpose

The purpose of this project is to develop a web-based solution for managing event-related information and to gain practical experience in full-stack web development using Laravel.

## Learning Outcomes

- Understanding Laravel MVC architecture
- Working with routes, controllers, and models
- Database integration using MySQL
- Implementing CRUD operations
- Using frontend technologies with Laravel
- Managing project dependencies using Composer and NPM

## Author

**Munawar Ali**

BS Computer Science

## License

This project was developed for educational and academic purposes.
