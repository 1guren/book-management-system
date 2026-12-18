# Shelfwise — Book Management System

**Every Book Has a Place.**

Shelfwise is a web-based Book Management System designed to help librarians and administrators organize, manage, and monitor library book collections.

Developed as a team laboratory activity, the project demonstrates database-driven web development, containerization, version control, and collaborative software development using PHP, MySQL, Docker, Git, and GitHub.

---

## 1. Project Overview

Shelfwise provides a centralized platform for managing book records and library categories. It aims to make library inventory management more organized, accessible, and efficient through a simple and user-friendly interface.

### Project Objectives

- Develop a functional Book Management System.
- Implement database-driven book inventory management.
- Provide features for adding, viewing, searching, editing, and deleting book records.
- Organize books through category management.
- Practice collaborative software development using Git and GitHub.
- Apply feature-branch development and Pull Request workflows.
- Use Docker to establish a consistent development environment.

---

## 2. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.2 | Server-side development |
| MySQL 8.0 | Relational database management |
| PDO | Database connectivity and prepared statements |
| HTML5 | Application structure |
| CSS3 | Interface styling and responsive design |
| JavaScript | Client-side interactions |
| Apache | Web server |
| Docker | Application containerization |
| Docker Compose | Multi-container management |
| Git | Version control |
| GitHub | Repository hosting and team collaboration |
| phpMyAdmin | Database administration |

---

## 3. System Features

Shelfwise includes the following core modules:

| Feature | Description |
|---|---|
| Dashboard | Displays an overview of the library inventory. |
| Add Book | Registers new books with their corresponding information. |
| View Books | Displays registered book records. |
| Search Books | Searches for books using their titles or authors. |
| Filter Books | Filters book records according to their categories. |
| Edit Book | Updates existing book information. |
| Delete Book | Removes book records with a confirmation prompt. |
| Manage Categories | Allows users to add and view book categories. |

The core modules were developed through individual feature branches and integrated into the project's main branch. The team also performed functional checks on the integrated application.

---

## 4. Database Structure

**Database Name:** `book_management`

The system uses a relational MySQL database consisting of the following primary tables.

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
| category_id | Foreign key referencing the categories table |
| year_published | Year the book was published |
| quantity | Number of available copies |
| created_at | Record creation timestamp |

### Database Relationships

- One category can have multiple books.
- Each book belongs to one category.
- The `category_id` field establishes the relationship between the `books` and `categories` tables.

---

## 5. Project Structure

The project follows a modular structure that separates database configuration, reusable components, book management, category management, and frontend assets.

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

*Note: The directory listing above summarizes the main project structure. Refer to the repository for the complete source files.*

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
git clone https://github.com/1guren/book-management-system.git
```

Navigate into the project directory:

```bash
cd book-management-system
```

### Step 2: Configure Environment Variables

Create a local environment file from the provided template.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

Open the `.env` file and configure the required database credentials.

Use the exact environment variable names defined in `.env.example` and referenced by `docker-compose.yaml`.

**Important:**

- Use your own local database passwords.
- Do not commit `.env` to GitHub.
- Keep `.env.example` updated with the required variable names, without exposing actual passwords.

### Step 3: Build and Start the Containers

Run:

```bash
docker compose up -d --build
```

Check the container status:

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
| Username | Configured database username |
| Password | Corresponding password from `.env` |

The database is named `book_management`.

The phpMyAdmin service uses the database service name `db` to connect to MySQL.

### Step 6: Database Initialization

The database initialization script is located at:

```text
database/init.sql
```

Make sure the database tables are initialized before using the application. Follow the database initialization configuration in the project's Docker Compose setup.

If initialization is performed manually, use phpMyAdmin to import the appropriate SQL file into the `book_management` database.

### Useful Docker Commands

Check running containers:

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

Stop running containers:

```bash
docker compose stop
```

Start existing containers:

```bash
docker compose start
```

Stop and remove containers without deleting the database volume:

```bash
docker compose down
```

---

## 7. Database Configuration

The application uses PHP Data Objects (PDO) for database connectivity.

The shared database connection is located at:

```text
src/config/db.php
```

Database configuration is obtained through environment variables.

The application uses the Docker service name `db` as the database host rather than `localhost` when connecting from inside the application container.

Prepared statements should be used for parameterized database queries to help prevent SQL injection.

---

## 8. Team Members and Responsibilities

| Member | Name | Role | Responsibilities |
|---|---|---|---|
| 1 | Fajardo, Grain Justin | Project Lead / Frontend Developer | Project coordination, dashboard, shared UI, Docker configuration, documentation, repository management, and integration |
| 2 | Gargarino, Mark Jason | Database Engineer | Database schema, PDO connection, and category management |
| 3 | Heradura, Alexis | Backend Developer | Add, Edit, and Delete Book functionalities, including input validation |
| 4 | Fabiala, Jhon Michael | Backend Developer | Book listing, title and author search, and category filtering |

For the detailed task distribution and team agreements, refer to `PLAN.md`.

---

## 9. Git and GitHub Collaboration Workflow

The team follows a feature-branch development workflow to organize individual contributions and minimize direct changes to the main branch.

### Branch Naming Convention

Feature branches:

```text
feature/<short-name>
```

Bug-fix branches:

```text
fix/<short-name>
```

### Assigned Feature Branches

| Member | Branch |
|---|---|
| Fajardo, Grain Justin | `feature/dashboard-layout` |
| Gargarino, Mark Jason | `feature/database-categories` |
| Heradura, Alexis | `feature/book-crud` |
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
9. Address review comments and obtain approval.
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

### Team Git Rules

- No direct pushes to `main`.
- All feature changes must go through Pull Requests.
- Every Pull Request must receive at least one approval.
- Every member must review at least one teammate's Pull Request.
- Commit messages must be clear, descriptive, and verb-first.
- Members must coordinate changes to shared files.
- All merged features must be tested.

---

## 10. Individual Contribution Requirements

To demonstrate individual participation and accountability, each team member is expected to complete the following:

- At least five meaningful commits under their own GitHub account.
- At least one opened Pull Request.
- At least one review of a teammate's Pull Request.
- At least one assigned feature with actual code contributions merged into `main`.

The team also maintains GitHub Issues and a GitHub Projects board to monitor task assignments and development progress.

The Project Board follows these stages:

```text
To Do → In Progress → In Review → Done
```

---

## 11. Merge Conflict Exercise and Documentation

As part of the laboratory activity, the team is required to perform and document at least one Git merge-conflict resolution.

The documentation must reflect the team's actual conflict-resolution exercise.

## 12. Development Standards and Security Considerations

The project follows these development practices:

- Use PDO prepared statements for parameterized database queries.
- Validate user input on the server side.
- Escape user-supplied output before displaying it.
- Obtain database credentials from environment variables.
- Do not commit `.env` files or actual database passwords.
- Maintain the `.env.example` file.
- Test assigned modules before submitting Pull Requests.
- Coordinate shared database changes.
- Maintain consistent naming conventions and project structure.

---

## 13. Project Goal

Shelfwise aims to deliver a functional, organized, and maintainable Book Management System while demonstrating proper software development practices, relational database management, containerization, and effective team collaboration through Git and GitHub.

---

**Shelfwise — Every Book Has a Place.**

### Merge Conflict Demonstration

Exercise status: PENDING