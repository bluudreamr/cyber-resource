# Back-end routes (proposed contract)

This is the agreement between the front end (Cruz) and the back end (Jaden & Abdullah).
The front end already calls these through **`assets/js/api.js`** (`CRApi`), which stores
data in the browser for now. When a route below is ready, replace the matching
`CRApi` function body with a `fetch()` call; no page code needs to change.

All routes live in `/api/`, return JSON, and must use:

- `db()` from `includes/config.php` with **prepared statements only**
- `password_hash()` / `password_verify()` for passwords
- `$_SESSION['user_id']` for access control (return `401` if missing)
- CSRF token check (`csrf_is_valid()`) on every POST/DELETE
- Input validation with clear error messages: `{"ok": false, "errors": {"field": "message"}}`

| Method | Route | Body / query | Returns | Used by |
|---|---|---|---|---|
| POST | `/api/register.php` | `name, email, password` | `{ok, user}` | register.php |
| POST | `/api/login.php` | `email, password` | `{ok, user}` | login.php |
| POST | `/api/logout.php` | – | `{ok}` | logout.php |
| GET | `/api/resources.php` | `?q=&topic=` | `[{id, topic, title, summary, body, url, source, keywords, date_added}]` | resources.php |
| GET | `/api/bookmarks.php` | – | `[resourceId, ...]` | `CRApi.getBookmarks` |
| POST | `/api/bookmarks.php` | `resource_id` | `[resourceId, ...]` | `CRApi.toggleBookmark` (save) |
| DELETE | `/api/bookmarks.php` | `?resource_id=` | `[resourceId, ...]` | `CRApi.toggleBookmark` (remove) |
| GET | `/api/checklist-progress.php` | – | `{checklistId: [itemIndex, ...]}` | `CRApi.getChecklistProgress` |
| POST | `/api/checklist-progress.php` | `checklist_id, items[]` | `{ok}` | `CRApi.saveChecklistProgress` |
| GET | `/api/quizzes.php` | `?id=` | quiz **without** answers | quiz.php |
| POST | `/api/quiz-results.php` | `quiz_id, answers[]` | `{score, total, correct[]}` (graded on server) | `CRApi.saveQuizResult` |
| GET | `/api/quiz-results.php` | – | `{quizId: {best, last, total, takenAt}}` | `CRApi.getQuizResults` |
| POST | `/api/contact.php` | `name, email, subject, message` | `{ok}` | about.php |

## Data shapes the front end expects

These match the sample data in `includes/data.php`, so the tables can mirror them.

- **topics**: `slug, name, icon, summary`
- **resources**: `id, topic (slug), title, summary, body, url, source, keywords, date_added`
- **checklists**: `id, topic, title, items[]` → suggested tables `checklists` + `checklist_items`
- **quizzes**: `id, topic, title, questions[{q, choices[], answer, explain}]` → suggested tables `quizzes`, `quiz_questions`, `quiz_choices`
- **users**: `user_id, name, email, password_hash, created_at`
- **saved_resources**: `user_id, resource_id, saved_at`
- **checklist_progress**: `user_id, checklist_id, item_index, completed_at`
- **quiz_results**: `result_id, user_id, quiz_id, score, total, taken_at`
- **contact_messages**: `id, name, email, subject, message, created_at`

## Example route skeleton

```php
<?php
// api/bookmarks.php
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json');

if (!is_logged_in()) { http_response_code(401); echo json_encode(['ok' => false]); exit; }

$stmt = db()->prepare('SELECT resource_id FROM saved_resources WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
echo json_encode(array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN)));
```
