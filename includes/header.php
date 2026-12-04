<?php
/**
 * Shared page header: <head>, site header, primary navigation, search bar,
 * page title and breadcrumb trail.
 *
 * Set these before including:
 *   $pageTitle   string  e.g. 'Resource Library'
 *   $pageKey     string  nav key of the current page (home, resources, ...)
 *   $pageIntro   string  optional one-line description under the title
 *   $pageScripts array   optional extra JS files from assets/js/
 */
$pageTitle   = $pageTitle ?? SITE_NAME;
$pageKey     = $pageKey ?? '';
$pageIntro   = $pageIntro ?? '';
$pageScripts = $pageScripts ?? [];

$navItems = [
    'home'       => ['Home', 'index.php'],
    'resources'  => ['Resource Library', 'resources.php'],
    'checklists' => ['Prevention Checklists', 'checklists.php'],
    'quiz'       => ['Quizzes', 'quiz.php'],
    'about'      => ['About / Contact', 'about.php'],
];
$searchValue = isset($_GET['q']) && is_string($_GET['q']) ? $_GET['q'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle === SITE_NAME ? SITE_NAME : $pageTitle . ' | ' . SITE_NAME) ?></title>
  <meta name="description" content="<?= e(SITE_TAGLINE) ?>">
  <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="assets/css/style.css">
  <script>document.documentElement.classList.add('js');</script>
  <script src="assets/js/api.js" defer></script>
  <script src="assets/js/main.js" defer></script>
  <?php foreach ($pageScripts as $script): ?>
  <script src="assets/js/<?= e($script) ?>" defer></script>
  <?php endforeach; ?>
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>

<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="index.php">
      <img src="assets/img/logo.svg" alt="" width="40" height="40">
      <span>
        <span class="brand-name"><?= e(SITE_NAME) ?></span>
        <span class="brand-tagline"><?= e(SITE_TAGLINE) ?></span>
      </span>
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
      <span class="nav-toggle-bars" aria-hidden="true"></span>
      <span class="nav-toggle-label">Menu</span>
    </button>
  </div>

  <nav id="primary-nav" class="primary-nav" aria-label="Primary">
    <div class="container nav-row">
      <ul class="nav-links">
        <?php foreach ($navItems as $key => [$label, $href]): ?>
        <li><a href="<?= e($href) ?>"<?= $key === $pageKey ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <ul class="nav-account">
        <?php if (is_logged_in()): ?>
          <li><a href="dashboard.php"<?= $pageKey === 'dashboard' ? ' aria-current="page"' : '' ?>>My Dashboard</a></li>
          <li><a href="logout.php">Log out</a></li>
        <?php else: ?>
          <li><a href="dashboard.php"<?= $pageKey === 'dashboard' ? ' aria-current="page"' : '' ?>>My Saved</a></li>
          <li><a class="btn btn-small" href="login.php"<?= in_array($pageKey, ['login', 'register'], true) ? ' aria-current="page"' : '' ?>>Log in</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>
</header>

<div class="page-context">
  <div class="container context-row">
    <div>
      <?php if ($pageKey !== 'home'): ?>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ol>
          <li><a href="index.php">Home</a></li>
          <li aria-current="page"><?= e($pageTitle) ?></li>
        </ol>
      </nav>
      <?php endif; ?>
      <h1 class="page-title"><?= e($pageKey === 'home' ? 'Stay safe online, one step at a time' : $pageTitle) ?></h1>
      <?php if ($pageIntro !== ''): ?><p class="page-intro"><?= e($pageIntro) ?></p><?php endif; ?>
    </div>
    <form class="site-search" action="resources.php" method="get" role="search">
      <label for="site-search-input" class="visually-hidden">Search resources</label>
      <input id="site-search-input" type="search" name="q" placeholder="Search threats, tips…" value="<?= e($searchValue) ?>">
      <button class="btn" type="submit">Search</button>
    </form>
  </div>
</div>

<main id="main" class="container" tabindex="-1">
<?php foreach (take_flashes() as $flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endforeach; ?>
