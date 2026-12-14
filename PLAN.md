# Project Plan: Book Management System

**Repository:** `CCS112_book-management_group-4M`

**Tech Stack:** PHP 8.2 (Apache), MySQL 8.0, Docker & Docker Compose, Git & GitHub

## 1. Task Distribution Plan

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
| :--- | :--- | :--- | :--- | :--- |
| **Mercadal** | Project Lead / Repo Maintainer & DevOps / Docker Engineer | Repo setup, branch protection, Projects board, PR reviews & merges; `Dockerfile`, `docker-compose.yml`, `.env.example`, `.gitignore`, base folder skeleton | `feature/docker-setup`, `chore/repo-setup` | Dec 14 |
| **Mandap** | Database Engineer & Backend Developer | Database schema (`database/init.sql`), sample seed data, `src/config/db.php` connection; **Add Book** & **List Books** backend logic | `feature/db-setup`, `feature/add-book`, `feature/list-books` | Dec 15 |
| **Martin** | Backend Developer & Frontend / UI Developer | **Edit Book** & **Search / Filter** (by title, author, category) backend queries; Forms, tables, layout, and CSS styling | `feature/edit-book`, `feature/search-books`, `feature/ui-layout` | Dec 15 |
| **Morada** | Backend Developer & QA / Documentation | **Delete Book** (with confirmation) & **Categories (add/list)** backend logic; End-to-end feature testing, bug Issues, and **Merge Conflict Log** documentation | `feature/delete-book`, `feature/categories`, `docs/qa-conflict-log` | Dec 15 |
| **Merilles** | Frontend / UI Developer & QA / Documentation | Client-side form validation, responsive UI refinements, confirmation modals/prompts; `README.md` (project overview, setup steps, screenshots, member roles) | `feature/form-validation`, `docs/readme` | Dec 15 |

## 2. Team Agreements & Branch Rules

* **Branch Naming Convention:**
  * New features: `feature/<short-name>` (e.g., `feature/add-book`, `feature/categories`)
  * Bug fixes: `fix/<short-name>` (e.g., `fix/search-filter-query`)
  * Documentation / chores: `docs/<short-name>` or `chore/<short-name>`
* **Main Branch Protection:**
  * **No one pushes directly to `main`.** All changes must enter `main` through a Pull Request.
  * Every Pull Request requires **at least 1 approval** and constructive review comments from another team member before merging.
* **Commit Message Format:**
  * Use short, clear, verb-first messages (e.g., `Add insert query and form handler for new books`).
  * Every member must have **at least 5 meaningful commits** linked to their own GitHub account email.
* **Security & Coding Standards:**
  * Use **PDO or MySQLi prepared statements** for all SQL queries—no raw string concatenation.
  * Never commit real passwords or `.env`. Only `.env.example` is tracked in Git; `.env` remains in `.gitignore`.
  * Database host in `src/config/db.php` must be set to `db` (the Docker Compose service name), not `localhost`.

## 3. Collaboration Workflow (Step-by-Step)

### A. Initial Setup (Every Member)

1. Configure Git locally using the exact name and email associated with your GitHub account:
   ```bash
   git config --global user.name "Your Full Name"
   git config --global user.email "your-github-email@example.com"
   ```
2. Clone the repository and initialize your local environment:
   ```bash
   git clone https://github.com/bananabeam12/CCS112_book-management_group-4M.git
   cd CCS112_book-management_group-4M
   cp .env.example .env
   docker compose up -d --build
   ```
3. Verify the app runs at `http://localhost:8080` and phpMyAdmin at `http://localhost:8081`.

### B. Feature-Branch & Pull Request Cycle

1. **Claim Task:** Pick your assigned GitHub Issue on the **Projects** board and move its card from **To Do** to **In Progress**.
2. **Create Branch from Latest `main`:**
   ```bash
   git checkout main
   git pull origin main
   git checkout -b feature/<your-task-name>
   ```
3. **Code & Commit:** Write your code in small, logical increments and commit often:
   ```bash
   git add <files>
   git commit -m "Verb-first description of change"
   git push -u origin feature/<your-task-name>
   ```
4. **Open Pull Request:**
   * Open a PR targeting `main` on GitHub.
   * Include `Closes #<issue-number>` in the PR description and attach a screenshot if the change affects the UI.
   * Move the Projects card to **In Review** and request a review from a teammate.
5. **Review & Merge:**
   * Reviewer tests the branch or inspects the diff, leaves at least one comment, and approves.
   * Once approved, merge the PR into `main`, delete the remote/local feature branch, and move the Projects card to **Done**.

## 4. Required Team Deliverables & Checkpoints

* **GitHub Projects Board:** Maintain cards across `To Do` $\rightarrow$ `In Progress` $\rightarrow$ `In Review` $\rightarrow$ `Done`.
* **Individual Activity Thresholds:** Every member must complete **5+ meaningful commits**, open **at least 1 PR**, and review **at least 1 teammate's PR**.
* **Merge Conflict Exercise:** Two members (e.g., Martin & Merilles or Mandap & Morada) will intentionally edit the same line in `src/index.php` on separate branches, merge the first PR, resolve the conflict locally (`<<<<<<<`, `=======`, `>>>>>>>`) on the second branch, and document screenshots of the conflict and resolution in `README.md` under **Merge Conflict Log**.
* **Final Verification (Before Lab Checking):** Confirm `docker compose up -d --build` launches the entire PHP + MySQL stack cleanly with one command and all CRUD + search/category features work end-to-end.