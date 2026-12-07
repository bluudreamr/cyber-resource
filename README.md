# Cyber Resource

**Practical cybersecurity help for students and families.** Group 5 final project.

Cyber Resource is a responsive PHP/MySQL website that explains common cyber threats
(phishing, ransomware, malware, social engineering, data privacy, passwords), gives
step-by-step prevention checklists, and lets visitors test themselves with quizzes.

- **Live site:** https://cyber-resource.onrender.com
- **Repository:** https://github.com/bluudreamr/cyber-resource

| Team member | Role |
|---|---|
| Jose Sanchez | Team lead, coordination, integration and merging |
| Cruz Martin | Front end: page structure, navigation, search/filter, checklists, quizzes |
| Jaden Wood | Database tables, sample data, testing |
| Abdullah | Server routes, validation, security |

---

## Pages

| Page | File | What it does |
|---|---|---|
| Home | `index.php` | Intro, topic cards, quick tips, calls to action |
| Resource Library | `resources.php` | Live search + topic filter + bookmark (☆) each resource |
| Prevention Checklists | `checklists.php` | Tick-off steps per threat with progress bars |
| Quizzes | `quiz.php` | 3 quizzes, instant scoring with explanations, best score saved |
| About / Contact | `about.php` | Mission, team, validated contact form, privacy & accessibility statements |
| Log in / Register | `login.php`, `register.php` | Validated forms with CSRF tokens (back end pending) |
| Dashboard | `dashboard.php` | Saved resources, quiz results, checklist progress |

## Project structure

```
cyber-resource/
├── index.php, resources.php, checklists.php, quiz.php, about.php
├── login.php, register.php, dashboard.php, logout.php
├── includes/
│   ├── config.php      ← session, settings, db() connection (reads env vars)
│   ├── functions.php   ← e() escaping, CSRF, flash messages
│   ├── data.php        ← database-backed catalog with bundled demo content
│   ├── header.php      ← shared header, nav, search, breadcrumbs
│   └── footer.php      ← shared footer
├── assets/
│   ├── css/style.css   ← all styles (mobile-first, CSS variables)
│   ├── js/api.js       ← CRApi: the ONE place user data is saved/loaded
│   ├── js/main.js      ← mobile menu, bookmark buttons
│   ├── js/resources.js, checklists.js, quiz.js, dashboard.js, forms.js
│   └── img/logo.svg
├── api/                ← back-end routes go here (see docs/ROUTES.md)
├── database/           ← SQL export, import instructions and verification
├── docs/               ← ROUTES.md contract + work logs
├── Dockerfile          ← PHP 8.3 + Apache image Render builds
└── render.yaml         ← Render Blueprint (free web service)
```

## How the pieces connect

- Every page starts with `require_once 'includes/config.php'`, sets `$pageTitle`/`$pageKey`,
  then includes `header.php` and `footer.php`. Add a new page by copying `about.php`.
- **Public content** comes from `includes/data.php`. The pages use MySQL when configured and bundled sample content otherwise. See [database setup](database/README.md) and [testing results](docs/TESTING.md).
- **User data** (bookmarks, checklist ticks, quiz scores) goes through `CRApi` in
  `assets/js/api.js`. Today it uses the browser's localStorage; Saturday's integration swaps
  each function for a `fetch()` to the routes in [`docs/ROUTES.md`](docs/ROUTES.md).

## Run it on your computer

You need PHP 8.1+ (comes with XAMPP/MAMP, or `brew install php` on Mac).

**Option A: PHP's built-in server (quickest)**

```bash
git clone https://github.com/bluudreamr/cyber-resource
cd cyber-resource
php -S localhost:8000
```

Open http://localhost:8000.

**Option B: XAMPP / MAMP.** Copy the folder into `htdocs/`, start Apache (and MySQL for the database-backed catalog), then open http://localhost/cyber-resource/.

**Database settings** (optional for the public demo): set `DB_HOST`, `DB_PORT`,
`DB_NAME`, `DB_USER`, `DB_PASS` as environment variables. See `.env.example` and
[`database/README.md`](database/README.md). With no database set, the site runs on sample data.

## Deployment (Render, free)

The site is hosted on Render as a free Docker web service linked to this repo.
**Every push to `main` automatically rebuilds and redeploys the live site** (about 3–5 minutes).
Free services sleep after ~15 minutes with no visitors, so the first page load after
a break can take ~30–60 seconds.

To set it up from scratch: Render dashboard → **New → Web Service** → pick this repo → choose the **Free** instance type →
Deploy. Render detects the `Dockerfile` automatically (`render.yaml` documents the same settings as a Blueprint).

## Team workflow (GitHub)

1. Accept the collaborator invite from GitHub, then clone:
   `git clone https://github.com/bluudreamr/cyber-resource`
2. Make a branch for your work: `git checkout -b jaden/database`
3. Commit and push: `git add . && git commit -m "Add users table" && git push -u origin jaden/database`
4. Open a Pull Request on GitHub. Jose reviews and merges it into `main`, which deploys it.

Using Claude Code (or any AI assistant)? Open the cloned folder and ask it to work on a branch,
then push and open a PR the same way.

**Rules:** never commit passwords or `.env` files · escape output with `e()` · use prepared
statements · test on a phone-sized window before merging.
