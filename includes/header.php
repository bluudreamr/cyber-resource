<?php
/**
 * Shared page header: <head>, background track canvas, site header,
 * primary navigation, search bar, page title and breadcrumb trail.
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

// key => [label, file, short mono sub-label]
$navItems = [
    'home'       => ['Home', 'index.php', 'Start'],
    'resources'  => ['Resource Library', 'resources.php', 'Learn'],
    'checklists' => ['Prevention Checklists', 'checklists.php', 'Act'],
    'quiz'       => ['Quizzes', 'quiz.php', 'Test'],
    'about'      => ['About / Contact', 'about.php', 'Team'],
];

// Section number shown in the title bar (matches the nav numbering).
$sectionCodes = ['home' => '01', 'resources' => '02', 'checklists' => '03', 'quiz' => '04', 'about' => '05', 'dashboard' => '06', 'login' => '07', 'register' => '07'];
$sectionCode  = $sectionCodes[$pageKey] ?? '00';

$searchValue = isset($_GET['q']) && is_string($_GET['q']) ? $_GET['q'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle === SITE_NAME ? SITE_NAME : $pageTitle . ' | ' . SITE_NAME) ?></title>
  <meta name="description" content="<?= e(SITE_TAGLINE) ?>">
  <meta name="theme-color" content="#0f1a24">
  <meta name="color-scheme" content="light">
  <link rel="icon" href="<?= e(asset('img/logo.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anton&family=IBM+Plex+Mono:wght@400;600&display=swap">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <script>document.documentElement.classList.add('js');</script>
  <script src="<?= e(asset('js/chamber.js')) ?>" defer></script>
  <script src="<?= e(asset('js/api.js')) ?>" defer></script>
  <script src="<?= e(asset('js/main.js')) ?>" defer></script>
  <?php foreach ($pageScripts as $script): ?>
  <script src="<?= e(asset('js/' . $script)) ?>" defer></script>
  <?php endforeach; ?>
</head>
<body class="page-<?= e($pageKey) ?>">
<canvas class="chamber" aria-hidden="true"></canvas>
<a class="skip-link" href="#main">Skip to main content</a>

<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="index.php">
      <img src="<?= e(asset('img/logo.svg')) ?>" alt="" width="40" height="40" decoding="async">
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
        <?php $n = 0; foreach ($navItems as $key => [$label, $href, $sub]): $n++; ?>
        <li style="--i: <?= $n ?>">
          <a href="<?= e($href) ?>"<?= $key === $pageKey ? ' aria-current="page"' : '' ?>>
            <span class="nav-num" aria-hidden="true"><?= sprintf('%02d', $n) ?></span>
            <span class="nav-label"><?= e($label) ?></span>
            <span class="nav-sub" aria-hidden="true"><?= e($sub) ?></span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
      <ul class="nav-account">
        <?php if (is_logged_in()): ?>
          <li><a href="dashboard.php"<?= $pageKey === 'dashboard' ? ' aria-current="page"' : '' ?>>My Dashboard</a></li>
          <li><a href="logout.php">Log out</a></li>
        <?php else: ?>
          <li><a href="dashboard.php"<?= $pageKey === 'dashboard' ? ' aria-current="page"' : '' ?>>My Saved</a></li>
          <li><a class="btn btn-small btn-login" href="login.php"<?= in_array($pageKey, ['login', 'register'], true) ? ' aria-current="page"' : '' ?>>Log in</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>
</header>

<div class="page-context">
  <div class="container context-row">
    <div class="context-main">
      <p class="readout" aria-hidden="true">
        <span>CR//<?= e($sectionCode) ?></span>
        <span><?= e(strtoupper($pageKey === 'home' ? 'Overview' : $pageTitle)) ?></span>
        <span><?= e(date('Y.m.d')) ?></span>
      </p>
      <?php if ($pageKey !== 'home'): ?>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ol>
          <li><a href="index.php">Home</a></li>
          <li aria-current="page"><?= e($pageTitle) ?></li>
        </ol>
      </nav>
      <?php endif; ?>
      <h1 class="page-title">
        <span class="title-code" aria-hidden="true"><?= e($sectionCode) ?></span>
        <span class="title-text"><?= e($pageKey === 'home' ? 'Stay safe online, one step at a time' : $pageTitle) ?></span>
      </h1>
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
