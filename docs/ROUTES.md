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

- **topics**: `slug, name, code, summary`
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

## Database handoff for route implementation

The page catalog reads from MySQL when DB_HOST is configured. The account storage functions are available after including `includes/config.php`. Pass a connected PDO object to each and use the signed-in session's ID for operations on user data. The HTTP layer still handles request validation, authentication, CSRF, authorization and status codes.

| Route | Database calls and response details |
|---|---|
| Register, login, logout | Registration passes the output of `password_hash()` to `create_user($pdo, $name, $email, $hash)`. The unique email index handles concurrent sign-ups. Login uses `find_user_by_email($pdo, $email)` and `password_verify()`. After success rotate the session ID and return only public user fields. Logout clears the session after the POST token check. |
| GET resources | `get_library_resources()` returns ordered rows. Apply the same keyword and topic rules as resources.php. The topic card field used by the pages is `code`. |
| GET quizzes | `get_quizzes()` returns the full catalog for internal use. Select the requested quiz and include only its ID, title, topic, question text and choices in the public JSON. |
| Bookmarks | Use `save_resource()` or `remove_saved_resource()` with the session user ID and resource ID. Return `saved_resource_ids($pdo, $userId)`. Repeated saves or removes are safe. |
| Checklist progress | Convert validated indices to integers, then use `save_checklist_progress($pdo, $userId, $checklistId, $indices)`. An empty array clears that list. For GET, encode `(object) checklist_progress($pdo, $userId)` to keep an empty JSON object. |
| Quiz results | Validate one selected choice per question and grade against the stored answer indices on the server. Pass the computed score and total to `record_quiz_result($pdo, $userId, $quizId, $score, $total)`. For GET, encode `(object) quiz_result_summary($pdo, $userId)`. |
| Contact | Use `store_contact_message($pdo, $name, $email, $subject, $message)` after validating the form. Report success after the insert completes. |

For a route that needs persistence, return a service-unavailable response when `db()` returns null or the connection fails. See the [database tests and integration checklist](TESTING.md) for verification.
