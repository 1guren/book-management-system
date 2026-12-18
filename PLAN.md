
# BOOK MANAGEMENT SYSTEM
## Team Task Distribution Plan

### 1. Project Overview

Project Name: Book Management System

Technology Stack:
- PHP 8.x
- MySQL 8.x
- Docker
- Docker Compose
- HTML, CSS, and JavaScript
- Git and GitHub

### 2. Team Task Distribution

| Member | Name | Role | Assigned Responsibilities | Branch |
|---|---|---|---|---|
| 1 | Fajardo, Grain Justin | Project Lead / Frontend | Dashboard, shared UI, Docker, integration, repository management | feature/dashboard-layout |
| 2 | Gargarino, Mark Jason | Database Engineer | Database schema, PDO connection, category management | feature/database-categories |
| 3 | Heradura, Alexis | Backend Developer | Add Book, Edit Book, Delete Book, validation | feature/book-crud |
| 4 | Fabiala, Jhon Michael | Backend Developer | Book listing, title search, author search, category filtering | feature/list-search |

### 3. Assigned Features

#### Member 1 – Project Leader
- Develop dashboard and navigation.
- Prepare shared interface components.
- Establish common CSS and JavaScript.
- Configure Docker environment.
- Manage GitHub repository and project board.
- Review and integrate Pull Requests.
- Prepare project documentation.

#### Member 2 – Gargarino, Mark Jason
- Create the categories table.
- Create the books table.
- Establish database relationships.
- Implement PDO database connection.
- Implement category creation and listing.
- Prepare database initialization script.

#### Member 3 – Heradura, Alexis
- Implement Add Book functionality.
- Implement Edit Book functionality.
- Implement Delete Book functionality.
- Add server-side validation.
- Add deletion confirmation.
- Handle success and error messages.

#### Member 4 – Fabiala, Jhon Michael
- Implement Book Listing.
- Implement search by title.
- Implement search by author.
- Implement category filtering.
- Display book records from MySQL.
- Handle empty search results.

### 4. Branch Naming Convention

- feature/<short-name>
- fix/<short-name>

### 5. Commit Message Convention

Use short, descriptive, verb-first commit messages.

Examples:
- Create dashboard layout
- Add database connection
- Implement book registration
- Add category filtering
- Fix book update validation

### 6. Pull Request Rules

1. All feature branches must submit Pull Requests.
2. Every Pull Request requires at least one approval.
3. Every member must review at least one teammate's Pull Request.
4. No direct pushes to main.
5. Resolve requested changes before merging.
6. All merged features must be tested.

### 7. Individual Contribution Requirements

- Minimum of 5 meaningful commits per member.
- At least 1 Pull Request opened per member.
- At least 1 teammate's Pull Request reviewed per member.
- Every member must own at least one feature.
- Every member must contribute actual code that gets merged.

### 8. Merge Conflict Exercise

The team will perform and document at least one merge conflict exercise.

The documentation must include:
- Screenshot of the merge conflict.
- Screenshot of the resolved conflict.
- Explanation of the resolution.

### 9. Team Agreements

- Every member must work on their assigned feature branch.
- No direct pushes to main.
- All changes must be submitted through Pull Requests.
- Every member must understand and test their assigned code.
- Members must coordinate when changing shared files.
- The Project Lead is responsible for coordinating final integration.

### 10. Project Goal

To develop a functional Book Management System using PHP and MySQL, containerized through Docker, while demonstrating proper team collaboration using Git and GitHub.
