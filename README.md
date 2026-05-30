# 📚 Book Management System

A mini backend system built with **Laravel + MySQL + JWT Authentication** featuring complete CRUD operations for Books management.

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.3, Laravel 13
- **Database:** MySQL
- **Authentication:** JWT (JSON Web Token)
- **Frontend:** Blade Templates + Bootstrap 5

---

## 📁 Project Structure

```
book-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── API/
│   │   │   │   ├── AuthController.php   # JWT Auth (register, login, profile)
│   │   │   │   └── BookController.php   # Books API (CRUD)
│   │   │   ├── AuthController.php       # Web Auth (session-based)
│   │   │   └── BookController.php       # Web Books (Blade views)
│   │   └── Middleware/
│   │       └── JwtMiddleware.php        # JWT Token verification
│   └── Models/
│       ├── User.php                     # User model (JWT support)
│       └── Book.php                     # Book model (soft delete)
├── database/
│   └── migrations/                      # Database tables
├── resources/views/
│   ├── layouts/app.blade.php            # Main layout (Bootstrap 5)
│   ├── auth/                            # Login & Register pages
│   └── books/                           # Books CRUD pages
└── routes/
    ├── api.php                          # API routes (JWT protected)
    └── web.php                          # Web routes (Session protected)
```

---

## ⚙️ Installation Steps

### 1. Project Clone karo

```bash
git clone https://github.com/ravidhiman003/Book-Management-System.git
cd Book-Management-System
```

### 2. Dependencies install karo

```bash
composer install
```

### 3. Environment file banao

```bash
cp .env.example .env
php artisan key:generate
```

---

## 🗄️ Database Setup

### 1. MySQL mein database banao

```sql
CREATE DATABASE book_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. `.env` file mein database configure karo

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_system
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Migrations run karo (tables banenge)

```bash
php artisan migrate
```

### 4. Storage link banao (cover images ke liye)

```bash
php artisan storage:link
```

---

## 🔐 JWT Setup

### 1. JWT package install karo

```bash
composer require php-open-source-saver/jwt-auth
```

### 2. JWT config publish karo

```bash
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
```

### 3. JWT secret key generate karo

```bash
php artisan jwt:secret
```

Yeh command `.env` file mein automatically `JWT_SECRET` add kar deta hai.

### 4. `config/auth.php` mein API guard set karo

```php
'guards' => [
    'api' => [
        'driver'   => 'jwt',
        'provider' => 'users',
    ],
],
```

---

## 🚀 Server Start karo

```bash
php artisan serve
```

App available hogi: **http://127.0.0.1:8000**

---

## 📡 API Documentation

### Base URL
```
http://127.0.0.1:8000/api
```

### Authentication Header (Protected routes ke liye)
```
Authorization: Bearer <your_jwt_token>
```

---

### 🔑 Auth Endpoints

#### 1. Register — Naya user banao

```
POST /api/auth/register
```

**Request Body (JSON):**
```json
{
    "name": "Ravi Dhiman",
    "email": "ravi@example.com",
    "password": "password123"
}
```

**Success Response (201):**
```json
{
    "success": true,
    "message": "User registered successfully.",
    "user": {
        "id": 1,
        "name": "Ravi Dhiman",
        "email": "ravi@example.com"
    }
}
```

---

#### 2. Login — Token prapt karo

```
POST /api/auth/login
```

**Request Body (JSON):**
```json
{
    "email": "ravi@example.com",
    "password": "password123"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
        "id": 1,
        "name": "Ravi Dhiman",
        "email": "ravi@example.com"
    }
}
```

---

#### 3. Profile — Apni info dekho 🔒

```
GET /api/auth/profile
```

**Headers:**
```
Authorization: Bearer <token>
```

**Success Response (200):**
```json
{
    "success": true,
    "user": {
        "id": 1,
        "name": "Ravi Dhiman",
        "email": "ravi@example.com"
    }
}
```

---

#### 4. Logout 🔒

```
POST /api/auth/logout
```

**Headers:**
```
Authorization: Bearer <token>
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Logged out successfully."
}
```

---

### 📖 Books Endpoints (Sab JWT protected hain 🔒)

#### 1. All Books — List with Search & Pagination

```
GET /api/books
GET /api/books?search=harry
GET /api/books?search=rowling&per_page=5&page=2
```

**Success Response (200):**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "title": "Harry Potter",
            "author": "J.K. Rowling",
            "cover_image": "covers/abc.jpg",
            "price": 299.99,
            "published_date": "1997-06-26",
            "_deleted": false
        }
    ],
    "meta": {
        "total": 1,
        "per_page": 10,
        "current_page": 1,
        "last_page": 1
    }
}
```

---

#### 2. Add Book

```
POST /api/books
Content-Type: multipart/form-data
```

**Request Body (form-data):**
| Field | Type | Required |
|-------|------|----------|
| title | string | ✅ Yes |
| author | string | ✅ Yes |
| price | number | ✅ Yes |
| published_date | date (YYYY-MM-DD) | ✅ Yes |
| cover_image | file (jpg/png) | ❌ Optional |

**Success Response (201):**
```json
{
    "success": true,
    "message": "Book added successfully.",
    "data": { ... }
}
```

---

#### 3. Single Book

```
GET /api/books/{id}
```

**Success Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Harry Potter",
        "author": "J.K. Rowling",
        "price": 299.99,
        "published_date": "1997-06-26"
    }
}
```

---

#### 4. Update Book

```
PUT /api/books/{id}
Content-Type: multipart/form-data
```

**Request Body:** (sirf woh fields jo update karne hain)
```
title=Harry Potter Updated
price=349.99
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Book updated successfully.",
    "data": { ... }
}
```

---

#### 5. Delete Book (Soft Delete)

```
DELETE /api/books/{id}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Book deleted successfully."
}
```

> **Note:** Book actually delete nahi hoti — `_deleted = 1` ho jaata hai. Isliye data safe rehta hai.

---

### ❌ Error Responses

**Validation Error (422):**
```json
{
    "success": false,
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password must be at least 6 characters."]
    }
}
```

**Unauthenticated (401):**
```json
{
    "success": false,
    "message": "Token not provided."
}
```

**Not Found (404):**
```json
{
    "success": false,
    "message": "Book not found."
}
```

---

## 📮 Postman Collection

Postman mein import karne ke liye neeche diya gaya JSON copy karo aur **Postman → Import → Raw Text** mein paste karo:

```json
{
    "info": {
        "name": "Book Management System API",
        "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
    },
    "variable": [
        {
            "key": "base_url",
            "value": "http://127.0.0.1:8000/api"
        },
        {
            "key": "token",
            "value": ""
        }
    ],
    "item": [
        {
            "name": "Auth",
            "item": [
                {
                    "name": "Register",
                    "request": {
                        "method": "POST",
                        "url": "{{base_url}}/auth/register",
                        "header": [{"key": "Accept", "value": "application/json"}],
                        "body": {
                            "mode": "raw",
                            "raw": "{\"name\":\"Ravi Dhiman\",\"email\":\"ravi@example.com\",\"password\":\"password123\"}",
                            "options": {"raw": {"language": "json"}}
                        }
                    }
                },
                {
                    "name": "Login",
                    "event": [
                        {
                            "listen": "test",
                            "script": {
                                "exec": ["var res = pm.response.json();", "pm.collectionVariables.set('token', res.token);"],
                                "type": "text/javascript"
                            }
                        }
                    ],
                    "request": {
                        "method": "POST",
                        "url": "{{base_url}}/auth/login",
                        "header": [{"key": "Accept", "value": "application/json"}],
                        "body": {
                            "mode": "raw",
                            "raw": "{\"email\":\"ravi@example.com\",\"password\":\"password123\"}",
                            "options": {"raw": {"language": "json"}}
                        }
                    }
                },
                {
                    "name": "Profile",
                    "request": {
                        "method": "GET",
                        "url": "{{base_url}}/auth/profile",
                        "header": [
                            {"key": "Accept", "value": "application/json"},
                            {"key": "Authorization", "value": "Bearer {{token}}"}
                        ]
                    }
                },
                {
                    "name": "Logout",
                    "request": {
                        "method": "POST",
                        "url": "{{base_url}}/auth/logout",
                        "header": [
                            {"key": "Accept", "value": "application/json"},
                            {"key": "Authorization", "value": "Bearer {{token}}"}
                        ]
                    }
                }
            ]
        },
        {
            "name": "Books",
            "item": [
                {
                    "name": "Get All Books",
                    "request": {
                        "method": "GET",
                        "url": {
                            "raw": "{{base_url}}/books?search=&per_page=10&page=1",
                            "query": [
                                {"key": "search", "value": ""},
                                {"key": "per_page", "value": "10"},
                                {"key": "page", "value": "1"}
                            ]
                        },
                        "header": [
                            {"key": "Accept", "value": "application/json"},
                            {"key": "Authorization", "value": "Bearer {{token}}"}
                        ]
                    }
                },
                {
                    "name": "Add Book",
                    "request": {
                        "method": "POST",
                        "url": "{{base_url}}/books",
                        "header": [
                            {"key": "Accept", "value": "application/json"},
                            {"key": "Authorization", "value": "Bearer {{token}}"}
                        ],
                        "body": {
                            "mode": "formdata",
                            "formdata": [
                                {"key": "title", "value": "Harry Potter", "type": "text"},
                                {"key": "author", "value": "J.K. Rowling", "type": "text"},
                                {"key": "price", "value": "299.99", "type": "text"},
                                {"key": "published_date", "value": "1997-06-26", "type": "text"},
                                {"key": "cover_image", "type": "file", "src": ""}
                            ]
                        }
                    }
                },
                {
                    "name": "Get Single Book",
                    "request": {
                        "method": "GET",
                        "url": "{{base_url}}/books/1",
                        "header": [
                            {"key": "Accept", "value": "application/json"},
                            {"key": "Authorization", "value": "Bearer {{token}}"}
                        ]
                    }
                },
                {
                    "name": "Update Book",
                    "request": {
                        "method": "PUT",
                        "url": "{{base_url}}/books/1",
                        "header": [
                            {"key": "Accept", "value": "application/json"},
                            {"key": "Authorization", "value": "Bearer {{token}}"}
                        ],
                        "body": {
                            "mode": "raw",
                            "raw": "{\"title\":\"Harry Potter Updated\",\"price\":\"349.99\"}",
                            "options": {"raw": {"language": "json"}}
                        }
                    }
                },
                {
                    "name": "Delete Book (Soft Delete)",
                    "request": {
                        "method": "DELETE",
                        "url": "{{base_url}}/books/1",
                        "header": [
                            {"key": "Accept", "value": "application/json"},
                            {"key": "Authorization", "value": "Bearer {{token}}"}
                        ]
                    }
                }
            ]
        }
    ]
}
```

### Postman mein Token Auto-Set kaise hoga?

**Login** request mein ek **Test Script** add hai jo automatically token save kar leta hai:
1. `Login` request chalao
2. Token automatically `{{token}}` variable mein save ho jaayega
3. Baaki saari requests mein `Bearer {{token}}` automatically lag jaayega

---

## 🌐 Web Interface

Browser mein open karo: **http://127.0.0.1:8000**

| Page | URL |
|------|-----|
| Register | `/register` |
| Login | `/login` |
| Books List | `/books` |
| Add Book | `/books/create` |
| Edit Book | `/books/{id}/edit` |

---

## 🗃️ Database Schema

### `users` table
| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | Auto increment |
| name | VARCHAR | User ka naam |
| email | VARCHAR (unique) | Email address |
| password | VARCHAR | Hashed password |
| timestamps | DATETIME | created_at, updated_at |

### `books` table
| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | Auto increment |
| title | VARCHAR | Book ka naam |
| author | VARCHAR | Likhne wale ka naam |
| cover_image | VARCHAR | Image path (nullable) |
| price | DECIMAL(10,2) | Book ki price |
| published_date | DATE | Publish hone ki date |
| _deleted | BOOLEAN | 0=active, 1=soft deleted |
| timestamps | DATETIME | created_at, updated_at |

---

## ✅ Assignment Checklist

- [x] JWT Authentication (Register, Login, Profile, Logout)
- [x] Books CRUD (Create, Read, Update, Delete)
- [x] Soft Delete (`_deleted` flag)
- [x] Search (title aur author se)
- [x] Pagination
- [x] Input Validation
- [x] SQL Injection Prevention (Laravel Eloquent ORM)
- [x] Password Hashing (bcrypt)
- [x] JSON Responses
- [x] JWT Middleware
- [x] Web Interface (Blade + Bootstrap 5)
- [x] README Documentation
- [x] Postman Collection
