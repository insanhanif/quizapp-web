# QuizApp

> A web-based quiz application developed using Laravel to support online learning evaluation in vocational schools.

---

## 📚 Overview

QuizApp is a web-based learning evaluation system designed to help teachers create and manage online quizzes efficiently. The application provides three different user roles: Administrator, Teacher, and Student.

This application was developed as an Undergraduate Final Project (Thesis) at **Universitas Negeri Padang**.

---

## ✨ Features

### 👨‍💼 Administrator
- Dashboard
- Manage Teacher Accounts
- Manage Student Accounts
- Manage Classes
- Manage Subjects

### 👨‍🏫 Teacher
- Dashboard
- Question Category Management
- Question Bank Management
- Quiz Management
- Quiz Result Management
- Learning Analytics Dashboard

### 👨‍🎓 Student
- Join Quiz
- View Quiz Results
- Quiz History

---

## 🛠️ Tech Stack

| Technology | Version |
|------------|----------|
| Laravel | 12 |
| PHP | 8.2+ |
| MySQL | 8 |
| Bootstrap | 5 |
| Blade | Template Engine |
| Vite | Latest |

---

## 📂 Project Structure

```
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
```

---

## 🚀 Installation

Clone repository

```bash
git clone https://github.com/insanhanif/quizapp-web.git
```

Go to project

```bash
cd quizapp-web
```

Install dependencies

```bash
composer install
npm install
```

Copy environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Configure database inside `.env`

Run migration

```bash
php artisan migrate --seed
```

Build assets

```bash
npm run build
```

Run application

```bash
php artisan serve
```

---

## 📸 Screenshots

Coming Soon.

---

## 👨‍💻 Developer

**Insan Matin Hanif**

Undergraduate Student  
Department of Informatics Engineering Education  
Universitas Negeri Padang

GitHub: https://github.com/insanhanif

---

## 📄 License

This project was developed for academic purposes as part of an undergraduate thesis at Universitas Negeri Padang.
