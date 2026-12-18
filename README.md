
# Book Management System

A web-based Book Management System developed
as a team laboratory activity.

## Technology Stack

- PHP 8.x
- MySQL 8.x
- Apache
- Docker and Docker Compose
- HTML, CSS, and JavaScript

## Project Features

- Add Books
- View Books
- Search Books by Title or Author
- Filter Books by Category
- Edit Book Information
- Delete Books
- Manage Book Categories

## Installation

### 1. Clone the Repository

git clone https://github.com/1guren/book-management-system.git

cd book-management-system

### 2. Create Environment File

Copy .env.example to .env.

PowerShell:

Copy-Item .env.example .env

### 3. Start Docker

docker compose up -d --build

### 4. Access the Application

Application:
http://localhost:8080

phpMyAdmin:
http://localhost:8082

## Team Members

| Name | Role |
|---|---|
| Fajardo, Grain Justin | Project Lead / Frontend |
| Gargarino, Mark Jason | Database Engineer |
| Heradura, Alexis      | Backend Developer |
| Fabiala, Jhon Michael | Backend Developer |

## Development Workflow

All members must use feature branches and Pull Requests.

Direct pushes to main are prohibited.

## Database

Database name: book_management

Database tables:
- books
- categories
