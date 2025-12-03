Auth

POST /api/auth/register

body (JSON):

{
  "name": "Aman",
  "email": "aman@example.com",
  "password": "secret123",
  "password_confirmation": "secret123"
}
===============================================
POST /api/auth/login

body:

{
  "email": "aman@example.com",
  "password": "secret123"
}
response includes token.
In Postman: set header Authorization: Bearer <token> for all protected routes.
===========================================================================
Tasks

GET /api/tasks?page=1&limit=10&search=test&sort_by=title&order=asc&category_id=1

POST /api/tasks (form-data for file upload):

title (text)

description (text)

status (pending/in_progress/completed)

due_date (YYYY-MM-DD)

category_id (number)

file (file input: image or PDF)

GET /api/tasks/{id}

PUT/PATCH /api/tasks/{id} (same fields as store; file optional)

DELETE /api/tasks/{id}
==============================================================
Categories

GET /api/categories

POST /api/categories (JSON):

{
  "name": "Work",
  "description": "Work related tasks"
}


GET /api/categories/{id}
===========================================================
In your repo, create README.md with sections like:

Project Overview

Short explanation of API, features (auth, tasks, categories, file upload).

Environment Setup

PHP/Laravel version

cp .env.example .env

Set DB credentials.

composer install

php artisan key:generate

php artisan migrate

php artisan storage:link

php artisan serve

Authentication

How to register/login and use Bearer token.

API Endpoints

List of routes with methods, parameters, example requests/responses.

Filtering / Pagination

?page=1&limit=10&search=...&sort_by=title&order=asc&category_id=1

File Upload

Which endpoint, allowed types (jpg, png, pdf), size limit, where files are stored.

Postman Collection

Include file postman_collection.json + environment file (base URL, token variable).
=======================================================================================
2. Postman Collection Tips

Create a collection:

Variables

base_url = http://127.0.0.1:8000/api

token = {{your_token_here}}

Set Authorization for collection:

Type: Bearer Token

Token: {{token}}

Requests:

{{base_url}}/auth/register

{{base_url}}/auth/login

{{base_url}}/auth/me

{{base_url}}/tasks (GET)

{{base_url}}/tasks (POST – form-data)

{{base_url}}/tasks/:id (GET/PUT/DELETE)

{{base_url}}/categories (GET/POST)