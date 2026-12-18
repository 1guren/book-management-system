# Shelfwise — Book Management System

A web-based Book Management System designed to help librarians and administrators organize, manage, and monitor library book collections.

Developed as a team laboratory activity demonstrating collaborative software development using PHP, MySQL, Docker, Git, and GitHub.

---

## 1. Project Overview

**Shelfwise** provides a centralized platform for managing book records and library categories. It aims to make book inventory management more organized, accessible, and efficient through a simple and modern interface.

### Objectives

- Develop a functional Book Management System.
- Implement database-driven book inventory management.
- Practice collaborative development using Git and GitHub.
- Apply feature-branch development and Pull Request workflows.
- Use Docker to establish a consistent development environment.

---

## 2. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.2 | Server-side development |
| MySQL 8.0 | Relational database |
| PDO | Database connectivity and prepared statements |
| HTML5 | Application structure |
| CSS3 | Interface styling and responsive design |
| JavaScript | Client-side interactions |
| Apache | Web server |
| Docker | Application containerization |
| Docker Compose | Multi-container management |
| Git | Version control |
| GitHub | Team collaboration and code reviews |
| phpMyAdmin | Database administration |

---

## 3. System Features

The system is designed to support the following required features:

| Feature | Description |
|---|---|
| Dashboard | Displays an overview of the library inventory. |
| Add Book | Registers a new book with its details. |
| View Books | Displays all registered book records. |
| Search Books | Searches books by title or author. |
| Filter Books | Filters book records by category. |
| Edit Book | Updates existing book information. |
| Delete Book | Removes book records with a confirmation prompt. |
| Manage Categories | Adds and displays book categories. |

**Development Status:** The dashboard and shared project foundation are being established first. The remaining book and category modules will be implemented through individual team feature branches.

---

## 4. Database Structure

Database Name: `book_management`

### Categories Table

| Column | Description |
|---|---|
| id | Primary key |
| name | Category name |

### Books Table

| Column | Description |
|---|---|
| id | Primary key |
| title | Book title |
| author | Book author |
| isbn | International Standard Book Number |
| category_id | Foreign key referencing categories |
| year_published | Year the book was published |
| quantity | Number of available copies |
| created_at | Record creation timestamp |

**Database Relationships:**

- One category can have multiple books.
- Each book belongs to one category.
- The `category_id` field establishes the relationship between the tables.

---

## 5. Project Structure

```text
book-management-system/
│
├── database/
│   └── init.sql
│
├── src/
│   ├── config/
│   │   └── db.php
│   │
│   ├── includes/
│   │   ├── header.php
│   │   └── footer.php
│   │
│   ├── books/
│   │
│   ├── categories/
│   │
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   └── js/
│   │       └── app.js
│   │
│   └── index.php
│
├── Dockerfile
├── docker-compose.yaml
├── .env.example
├── .gitignore
├── PLAN.md
└── README.md
```

---

## 6. Installation and Setup

### Prerequisites

Install the following before running the project:

- Git
- Docker Desktop
- Visual Studio Code
- A GitHub account

### Step 1: Clone the Repository

```bash
git clone https://github.com/YOUR-USERNAME/book-management-system.git
```

Navigate into the project directory:

```bash
cd book-management-system
```

### Step 2: Configure Environment Variables

Copy the environment template:

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

Open `.env` and configure your local database credentials:

```env
DB_HOST=db
DB_NAME=book_management
DB_USER=bookuser
DB_PASSWORD=your_local_password
DB_ROOT_PASSWORD=your_local_root_password
```

Use your own local passwords. Never upload the actual `.env` file to GitHub.

### Step 3: Build and Start the Containers

Run:

```bash
docker compose up -d --build
```

Check the running containers:

```bash
docker compose ps
```

### Step 4: Access the Application

| Service | URL |
|---|---|
| Shelfwise Application | http://localhost:8080 |
| phpMyAdmin | http://localhost:8082 |

### Step 5: Access phpMyAdmin

Use the following configuration:

| Field | Value |
|---|---|
| Server | `db` |
| Username | Value of `DB_USER` in `.env` |
| Password | Value of `DB_PASSWORD` in `.env` |

The database is named `book_management`.

### Useful Docker Commands

Stop running containers:

```bash
docker compose stop
```

Start existing containers:

```bash
docker compose start
```

View container status:

```bash
docker compose ps
```

View application logs:

```bash
docker compose logs web
```

View database logs:

```bash
docker compose logs db
```

Stop and remove containers without deleting the database volume:

```bash
docker compose down
```

---

## 7. Database Configuration

The application uses PDO for database connectivity.

Shared database connection:

```text
src/config/db.php
```

All database queries must use prepared statements to help prevent SQL injection.

Database credentials must be obtained from environment variables rather than hardcoded into application code.

The Docker service name `db` must be used as the database host inside the application container.

---

## 8. Team Members and Responsibilities

| Member | Name | Role | Assigned Responsibilities |
|---|---|---|---|
| 1 | Fajardo, Grain JUstin | Project Lead / Frontend Developer | Project coordination, dashboard, shared UI, Docker, integration, and repository management |
| 2 | Gargarino, Mark Jason | Database Engineer | Database design, PDO connection, and category management |
| 3 | Heradura, Alexis      | Backend Developer | Add, edit, and delete book functionalities |
| 4 | Fabiala, Jhon Michael | Backend Developer | Book listing, search, and category filtering |

For the complete task assignments, refer to `PLAN.md`.

---

## 9. Git and GitHub Collaboration Workflow

The project follows a feature-branch development workflow.

### Branch Naming Convention

```text
feature/<short-name>
fix/<short-name>
```

### Assigned Feature Branches

| Member | Branch |
|---|---|
| Fajardo, Grain Justin | `feature/dashboard-layout` |
| Gargarino, Mark Jason | `feature/database-categories` |
| Heradura, Alexis      | `feature/book-crud` |
| Fabiala, Jhon Michael | `feature/list-search` |

### Development Workflow

1. Clone the shared GitHub repository.
2. Update the local `main` branch.
3. Create a branch for the assigned feature.
4. Implement and test the assigned functionality.
5. Commit meaningful changes.
6. Push the feature branch to GitHub.
7. Open a Pull Request targeting `main`.
8. Request a review from another team member.
9. Address feedback and obtain approval.
10. Merge the Pull Request after approval.

### Git Commands

```bash
git switch main
git pull origin main

git switch -c feature/your-feature

git add .
git commit -m "Implement assigned feature"

git push -u origin feature/your-feature
```

**Team Rules:**

- No direct pushes to `main`.
- All changes must go through Pull Requests.
- Every Pull Request requires at least one approval.
- Members must review at least one teammate's Pull Request.
- Commit messages must be clear and descriptive.
- Shared files must be coordinated before modification.

---

## 10. Individual Contribution Requirements

Each team member must complete the following:

- At least 5 meaningful commits under their own GitHub account.
- At least 1 Pull Request.
- At least 1 review of another member's Pull Request.
- At least 1 assigned feature with actual code contributions merged into `main`.

The team must also perform and document at least one merge-conflict resolution, including screenshots of the conflict and its resolution.

---

## 11. Screenshots and Documentation

Screenshots of the following will be added as the project progresses:

- Application dashboard
- Book management interface
- Category management interface
- Search and filtering interface
- phpMyAdmin database structure
- Docker containers running
- GitHub Pull Requests and Projects board
- Merge conflict and resolution

---

## 12. Development and Security Notes

- Use PDO prepared statements for database queries.
- Validate user input on the server side.
- Escape output before displaying user-supplied data.
- Do not commit `.env` or actual database passwords.
- Keep `.env.example` updated with the required environment variable names.
- Test assigned modules before submitting Pull Requests.
- Preserve the shared database structure and coding conventions.

---

## 13. Project Goal

To deliver a functional, organized, and maintainable Book Management System while demonstrating proper software development practices, database management, containerization, and effective team collaboration through Git and GitHub.

---

**Shelfwise — Every Book Has a Place.**

### Merge Conflict Demonstration

Exercise status: Successfully resolved — both proposed changes were reviewed and reconciled by the team.