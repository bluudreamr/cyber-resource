# Database (Jaden & Abdullah)

Put the exported MySQL script here as **`database/cyber_resource.sql`**
(CREATE TABLE statements, relationships/foreign keys, and sample data).

Tables needed (from the project outline): users, topics, resources, quizzes and
questions, quiz results, saved resources, checklist progress, contact messages.
Column names the front end expects are listed in [`docs/ROUTES.md`](../docs/ROUTES.md);
the sample rows in `includes/data.php` can be copied straight into INSERT statements.

## Where to host MySQL

Render's free plan does not include MySQL, so pick one:

- **Local development:** XAMPP or MAMP. Import the .sql file with phpMyAdmin.
- **Free cloud MySQL for the live site:** Aiven (free MySQL plan) or TiDB Cloud Serverless
  (MySQL-compatible). Copy the host, port, database, user, and password into
  Render → cyber-resource → **Environment** as `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.

Never commit passwords to GitHub. `includes/config.php` reads them from environment variables.
This folder is excluded from the deployed container, so .sql files are never publicly downloadable.
