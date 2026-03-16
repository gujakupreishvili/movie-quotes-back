## Table of Contents
- [Introduction](#introduction)
- [Prerequisites](#prerequisites)
- [Tech Stack](#tech-stack)
- [Getting Started](#getting-started)
  - [Local Setup](#local-setup)
- [Resources](#resources)

---

## Introduction

Movie Quote is a Laravel-based back-end application that powers the core functionality of the platform through a RESTful API.
It includes features such as user authentication (including Google OAuth via Laravel Socialite), movie and quote CRUD operations, comment and like management, email verification, and real-time event broadcasting.

Users can register and log in, create movies with multilingual titles and descriptions, attach quotes to those movies, and allow other users to interact by liking and commenting. The system also supports media uploads, advanced filtering and sorting, and is fully tested using Pest.


## Prerequisites
Before starting development, ensure you have the following installed:

PHP >= 8.4

Composer

Node.js & npm

MySQL

Nginx

Git

---

## Tech Stack
- **Backend:** Laravel 12
- **Database:** MySQL
- **Authentication:** Laravel Sanctum
- **OAuth:** Laravel Socialite (Google)
- **Uploads:** Spatie Media Library
- **Multilingual:** Spatie Translatable
- **Filters/Sorting:** Spatie Query Builder
- **Testing:** Pest

---

## Getting Started

### Local Setup

1. **Clone the repository:**
```bash
git clone https://github.com/RedberryInternship/guja-kupreishvili-movie-quotes-back.git
cd guja-kupreishvili-movie-quotes-back
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install Node.js dependencies and build assets:
```bash
npm install
npm run build
```

4. Copy the .env.example file to .env:
```bash
cp .env.example .env
```

5. Configure the .env file for local MySQL:
```bash
DB_CONNECTION=mysql
DB_DATABASE=moviequotes
```

6. Generate Laravel application key:
```bash
php artisan key:generate
```

7. Run database migrations:
```bash
php artisan migrate
```

8. Serve the application locally:
```bash
composer run dev 
```


---

## Resources
- [Database Schema (DrawSQL)](https://drawsql.app/teams/gsb-1/diagrams/quotes)