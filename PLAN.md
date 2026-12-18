
# SHELFWISE — BOOK MANAGEMENT SYSTEM
## Team Task Distribution Plan

### 1. Project Information

**Project Name:** Shelfwise – Book Management System

**Project Description:**
A web-based application designed to help librarians and administrators manage book records, inventory, and categories.

**Technology Stack:**
- PHP 8.2
- MySQL 8.0
- PDO
- HTML5, CSS3, JavaScript
- Apache
- Docker and Docker Compose
- Git and GitHub

---

### 2. Team Members and Task Distribution

| Member | Name | Role | Assigned Tasks | Branch |
|---|---|---|---|---|
| 1 | Fajardo, Grain Justin | Project Lead / Frontend Developer | Dashboard, shared UI, Docker, documentation, repository management, integration | feature/dashboard-layout |
| 2 | Gargarino, Mark Jason | Database Engineer | Database schema, PDO connection, categories management | feature/database-categories |
| 3 | Heradura, Alexis | Backend Developer | Add Book, Edit Book, Delete Book, input validation | feature/book-crud |
| 4 | Fabiala, Jhon Michael | Backend Developer | Book listing, search by title and author, category filtering | feature/list-search |

---

### 3. Detailed Task Responsibilities

#### Member 1 – Project Leader / Frontend Developer

- Establish the project structure.
- Develop the dashboard and navigation.
- Create shared PHP layout components.
- Implement responsive CSS and JavaScript.
- Configure Docker and Docker Compose.
- Manage the GitHub repository and collaborators.
- Review and integrate Pull Requests.
- Maintain project documentation.

#### Member 2 – Gargarino, Mark Jason

- Design and implement the categories table.
- Design and implement the books table.
- Establish database relationships.
- Implement the shared PDO database connection.
- Develop category creation.
- Develop category listing.
- Prepare database initialization scripts.

#### Member 3 – Heradura, Alexis

- Implement Add Book functionality.
- Implement Edit Book functionality.
- Implement Delete Book functionality.
- Add server-side validation.
- Implement deletion confirmation.
- Handle success and error messages.

#### Member 4 – Fabiala, Jhon Michael

- Implement the Book Listing page.
- Display book records from MySQL.
- Implement search by title.
- Implement search by author.
- Implement category filtering.
- Handle empty search results.

---

### 4. Target Dates

All members must complete their assigned tasks before the next scheduled laboratory checking.

Individual milestones and submission dates will be agreed upon by the group.

---

### 5. Branch Naming Convention

Feature branches:
- feature/<short-name>

Bug-fix branches:
- fix/<short-name>

No member is allowed to push directly to the main branch.

---

### 6. Commit Message Convention

All commits must use short, clear, descriptive, verb-first messages.

Examples:
- Create dashboard layout
- Add database connection
- Implement book registration
- Add category filtering
- Fix book update validation

---

### 7. Pull Request and Code Review Rules

1. All feature development must be submitted through Pull Requests.
2. Every Pull Request must receive at least one approval.
3. Every member must review at least one teammate's Pull Request.
4. All requested changes must be addressed before merging.
5. No direct pushes to main are allowed.
6. All merged features must be tested.

---

### 8. Individual Contribution Requirements

Every team member must complete:

- At least 5 meaningful commits under their own GitHub account.
- At least 1 opened Pull Request.
- At least 1 reviewed teammate's Pull Request.
- At least 1 assigned feature with actual code contributions merged into main.

All members must understand and be able to explain their assigned implementations.

---

### 9. Merge Conflict Exercise

The team will perform and document at least one merge conflict exercise.

The exercise must include:

- Two branches modifying the same line of a file.
- Successful merge of the first Pull Request.
- Identification of the resulting conflict.
- Resolution of the conflict.
- Screenshots showing the conflict and its resolution.

Documentation will be included in README.md.

---

### 10. Team Communication and Agreements

- Members must communicate progress and development concerns.
- Shared files must be coordinated before modification.
- All assigned features must follow the agreed database structure.
- Members must test their assigned modules before opening Pull Requests.
- The Project Lead will coordinate integration and final testing.

---

### 11. Project Objective

To develop a functional Book Management System using PHP and MySQL, containerized through Docker, while demonstrating effective team collaboration, version control, feature-branch development, and code review practices using GitHub.
