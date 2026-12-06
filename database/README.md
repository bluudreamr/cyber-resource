# Cyber Resource database

The export builds 12 InnoDB tables in the selected database and seeds the same public content as the PHP demo. It starts users, messages, bookmarks, progress and score history empty.

## Import and check the database

1. Start MySQL 8.0.16+ or MariaDB 11.8 and open its SQL client. For XAMPP, start MySQL in the control panel, then open phpMyAdmin with the MySQL **Admin** button.
2. Create an empty database named `cyber_resource_test` for the first run. In phpMyAdmin, choose **New**, enter the name and select **Create**.
3. Select that database, open **Import**, choose `database/cyber_resource.sql` and run the import. Import it once per empty database. The export contains no drop statements.
4. Open **Structure**. You should see 12 tables. Open **SQL** and run the query below. In order, the counts should be 6, 13, 29, 15 and 60.

```sql
SELECT (SELECT COUNT(*) FROM topics) AS topics,
       (SELECT COUNT(*) FROM resources) AS resources,
       (SELECT COUNT(*) FROM checklist_items) AS steps,
       (SELECT COUNT(*) FROM quiz_questions) AS questions,
       (SELECT COUNT(*) FROM quiz_choices) AS choices;
```

5. Open a terminal in the repository root with PHP CLI, PDO MySQL and mbstring installed. Set the variables from `.env.example` in that shell. PHP reads the environment directly. In Git Bash, Bash or zsh, the example below prompts privately for the database password. Substitute your test database user and port as needed.

```bash
export DB_HOST=127.0.0.1 DB_PORT=3306 DB_NAME=cyber_resource_test
export DB_USER=your_test_database_user
read -rs -p 'Test database password: ' DB_PASS
echo
export DB_PASS
php database/verify.php
```

6. Check that the script prints 16 PASS lines and exits successfully. It creates two temporary users and cleans up its rows. In the same shell run `php -S 127.0.0.1:8000`, then open `http://127.0.0.1:8000/resources.php?q=backup&topic=ransomware`. You should see two matching resources. Press Ctrl+C in the terminal to stop the local server.

## Table relationships

| Tables | What a row represents |
|---|---|
| topics, resources | Each resource points to one topic slug. Its numeric ID stays stable when someone bookmarks it. |
| checklists, checklist_items | A checklist belongs to a topic. Its items use a checklist ID and a zero-based item index. |
| quizzes, quiz_questions, quiz_choices | A quiz belongs to a topic. Questions are numbered within a quiz and choices within a question. Each question stores its answer index and explanation. |
| users | One account per email address, with a display name and space for a password hash. |
| saved_resources | One bookmark per user and resource. Two students can independently save the same resource. |
| checklist_progress | One completed step per user. Its composite foreign key must match an existing item on that checklist. |
| quiz_results | One row per graded attempt. The dashboard reads the highest score and most recent attempt for each user and quiz. |
| contact_messages | One submission, with sender name, email, optional subject, message and time. Visitors can send a message without having a user ID. |

Public content retains the resource IDs, topic slugs, display order and zero-based indices used by existing pages and guest storage. Keep question and choice indices contiguous when editing a quiz. Introduce a new quiz ID if changing its scoring scale so past results remain comparable.

## Connect a deployed database

1. Use the team's approved empty MySQL database. Import the SQL export there once and run the count query above.
2. Give the web application a dedicated database account with SELECT, INSERT, UPDATE and DELETE on the application database. Use separate administrative credentials for the import.
3. In the Render web service's environment settings, enter the provider's `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` and `DB_PASS` privately. If the provider requires additional TLS settings, configure its CA and verify connectivity before deployment.
4. After the team merges the branch, open the resource library and run the same topic and keyword search. Review the integration checks in the testing report with Abdullah once the account routes are connected.

The Docker build excludes the database directory. When DB_HOST is absent, public pages use the bundled sample content. A successful page load in that mode cannot establish a database connection.
