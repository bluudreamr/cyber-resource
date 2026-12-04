<?php
require_once __DIR__ . '/includes/config.php';

// TODO(back end): once login works, require an account here:
//   if (!is_logged_in()) { header('Location: login.php'); exit; }
// and load saved items from GET /api/bookmarks.php etc. instead of this device's storage.

$pageTitle   = is_logged_in() ? 'My Dashboard' : 'My Saved Items';
$pageKey     = 'dashboard';
$pageIntro   = is_logged_in()
    ? 'Welcome back, ' . current_user_name() . '. Here is everything you have saved.'
    : 'Your bookmarks, checklist progress, and quiz scores saved on this device.';
$pageScripts = ['dashboard.js'];

$checklists = get_checklists();
require __DIR__ . '/includes/header.php';
?>

<?php if (!is_logged_in()): ?>
<div class="alert alert-info" role="note">
  You are not logged in, so progress is stored only in this browser.
  <a href="register.php">Create an account</a> to keep it everywhere (coming soon).
</div>
<?php endif; ?>

<div class="stat-row bracketed">
  <div class="card stat"><span class="stat-value" data-stat="saved">0</span><span class="stat-label">Saved resources</span></div>
  <div class="card stat"><span class="stat-value" data-stat="steps">0</span><span class="stat-label">Checklist steps done</span></div>
  <div class="card stat"><span class="stat-value" data-stat="quizzes">0</span><span class="stat-label">Quizzes taken</span></div>
</div>

<div class="two-col">
  <section class="card" aria-labelledby="saved-heading">
    <h2 id="saved-heading">Saved resources</h2>
    <ul class="saved-list" role="list" data-saved-list></ul>
    <p class="empty-state" data-saved-empty>Nothing saved yet. Tap the ☆ on any card in the <a href="resources.php">Resource Library</a>.</p>
  </section>

  <section class="card" aria-labelledby="quiz-results-heading">
    <h2 id="quiz-results-heading">Quiz results</h2>
    <ul class="result-list" role="list" data-quiz-results></ul>
    <p class="empty-state" data-quiz-empty>No quizzes taken yet. <a href="quiz.php">Try one now</a>.</p>
  </section>
</div>

<section class="card" aria-labelledby="checklist-progress-heading">
  <h2 id="checklist-progress-heading">Checklist progress</h2>
  <ul class="progress-list" role="list" data-checklist-progress></ul>
</section>

<script type="application/json" id="dashboard-data"><?= json_for_script([
    'resources'  => array_map(fn($r) => ['id' => $r['id'], 'title' => $r['title'], 'topic' => $r['topic'], 'url' => $r['url']], get_library_resources()),
    'checklists' => array_map(fn($c) => ['id' => $c['id'], 'title' => $c['title'], 'total' => count($c['items'])], $checklists),
    'quizzes'    => array_map(fn($q) => ['id' => $q['id'], 'title' => $q['title'], 'total' => count($q['questions'])], get_quizzes()),
]) ?></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
