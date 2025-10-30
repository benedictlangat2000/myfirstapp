# 🎮 MathPlay: A Fun Numbers Game for Kids

**A Laravel + MySQL learning project for beginners.**

This project is part of the **Beginner’s Toolkit with GenAI (Moringa AI Capstone)** — designed to help new developers learn Laravel by building an engaging **math-based game for children**.  
Players answer random math questions (addition, subtraction, multiplication, division) and earn points for correct answers.  

---

## 🧠 Project Objective

To create a **simple and interactive math game** using **Laravel** and **MySQL**, where:
- Kids solve math problems and get instant feedback.
- Scores are saved to the database.
- The game demonstrates CRUD operations, JSON responses, and Blade views in Laravel.

---

## 🧩 Features

✅ Random math questions  
✅ Real-time score updates (AJAX + JSON)  
✅ Player name & score saving  
✅ Clean UI for kids  
✅ Fully powered by Laravel 11 + MySQL  

---

## ⚙️ System Requirements

| Tool | Purpose | Version / Notes |
|------|----------|-----------------|
| **Operating System** | Development environment | Windows 10+, Linux, or macOS |
| **PHP** | Core programming language | 8.1+ |
| **Laravel** | Web framework | 11+ |
| **Composer** | PHP dependency manager | Latest |
| **MySQL** | Database | 8.0+ |
| **Visual Studio Code** | Code editor | Recommended |
| **Node.js + NPM** | For asset bundling (Vite) | Latest |
| **XAMPP / Laragon** | Local server environment | Optional |

---

## 🧰 Setup & Installation Guide

### 🪟 Step 1 — Install Laravel & Dependencies

1. Install **Composer** (from [https://getcomposer.org/download/](https://getcomposer.org/download/))
2. Create a new Laravel project:
   ```bash
   composer create-project laravel/laravel mathplay
   cd mathplay
 3. Run the development server:

    php artisan serve


    Open your browser at: http://127.0.0.1:8000

    🧩 Step 2 — Configure the Database

Create a new MySQL database:

mathplay_db


Open the .env file in your project and update the following lines:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mathplay_db
DB_USERNAME=root
DB_PASSWORD=


Run database migrations:

`php artisan migrate`

🧮 Step 3 — Create a Scores Table

 Create a migration file:

 `php artisan make:migration create_scores_table --create=scores`



`php artisan migrate`

🧠 Step 4 — Create the Model and Controller

Create a model for scores:

`php artisan make:model Score`


Create a controller:

`php artisan make:controller GameController`

Step 7 — Run the Game

Start the Laravel development server:

`php artisan serve`