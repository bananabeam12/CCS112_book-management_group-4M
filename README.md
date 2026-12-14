# Book Management System

A containerized PHP 8.2, MySQL 8, and phpMyAdmin web application for managing books and categories, built collaboratively using GitHub Issues, Projects, protected branches, and Pull Requests.

> **Quick Links:** [Task Plan & Workflow (`PLAN.md`)](./PLAN.md) · [Issues](https://github.com/bananabeam12/CCS112_book-management_group-4M/issues) · [Project Board](https://github.com/bananabeam12/CCS112_book-management_group-4M/projects)

---

## Tech Stack

* **Backend:** PHP 8.2 (Apache)
* **Database:** MySQL 8.0 + phpMyAdmin
* **Containerization:** Docker & Docker Compose

---

## Quick Start (Docker)

1. **Clone the repository:**

   ```bash
   git clone https://github.com/bananabeam12/CCS112_book-management_group-4M.git
   cd CCS112_book-management_group-4M
   ```

2. **Create your local environment file:**

   ```bash
   copy .env.example .env
   ```

3. **Start all services:**

   ```bash
   docker compose up -d --build
   ```

4. **Access the services:**
   * **Web App:** `http://localhost:8080`
   * **phpMyAdmin:** `http://localhost:8081` (Server: `db` | Credentials from `.env`)

*(Note: If you modify `database/init.sql` or `.env` credentials after initial startup, reset the database volume with `docker compose down -v` before running `docker compose up -d --build`.)*

---

## Team Members & Roles

| Member | Role(s) | Assigned Focus | Target Date |
| :--- | :--- | :--- | :--- |
| **Mercadal** | Project Lead / Repo Maintainer, DevOps / Docker | Repo setup, branch protection, Docker config, `PLAN.md`, `README.md` | Dec 14 |
| **Mandap** | Database Engineer, Backend Developer | `init.sql`, `config/db.php`, Add Book, List Books | Dec 15 |
| **Martin** | Backend Developer, Frontend / UI Developer | Edit Book, Search / Filter, UI components | Dec 15 |
| **Morada** | Backend Developer, QA / Documentation | Delete Book, Categories, QA testing & conflict log | Dec 15 |
| **Merilles** | Frontend / UI Developer, QA / Documentation | Layout, forms, tables, CSS styling, QA testing & conflict log | Dec 15 |

See [`PLAN.md`](./PLAN.md) for the full branch mapping and detailed task breakdown.

---

## Collaboration & Workflow Summary

* **Track Tasks First:** Check [Issues](https://github.com/bananabeam12/CCS112_book-management_group-4M/issues) and move your card on the [Project Board](https://github.com/bananabeam12/CCS112_book-management_group-4M/projects) (`To Do` $\rightarrow$ `In Progress` $\rightarrow$ `In Review` $\rightarrow$ `Done`).
* **Branching:** Never push directly to `main`. Branch from updated `main` using `feature/<task>` or `fix/<issue>`.
* **Pull Requests:** Link your Issue (`Closes #<issue-number>`), attach screenshots for UI changes, and request at least **1 peer review approval** before merging.
* **Security:** Never commit `.env` or hardcode database credentials in PHP files.
