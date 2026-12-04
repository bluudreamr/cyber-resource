<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle   = 'Resource Library';
$pageKey     = 'resources';
$pageIntro   = 'Search or filter short explainers about common cyber threats. Each one links to a trusted source.';
$pageScripts = ['resources.js'];

$topics    = get_topics();
$resources = get_library_resources();

// Server-side filtering keeps search working even without JavaScript.
$query       = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$activeTopic = isset($_GET['topic']) && is_string($_GET['topic']) && topic_by_slug($_GET['topic']) ? $_GET['topic'] : 'all';

function resource_matches(array $r, string $query, string $topic): bool
{
    if ($topic !== 'all' && $r['topic'] !== $topic) {
        return false;
    }
    if ($query === '') {
        return true;
    }
    $haystack = mb_strtolower($r['title'] . ' ' . $r['summary'] . ' ' . $r['body'] . ' ' . $r['keywords']);
    foreach (preg_split('/\s+/', mb_strtolower($query)) as $word) {
        if ($word !== '' && !str_contains($haystack, $word)) {
            return false;
        }
    }
    return true;
}

$visibleCount = count(array_filter($resources, fn($r) => resource_matches($r, $query, $activeTopic)));

require __DIR__ . '/includes/header.php';
?>

<form class="filter-bar bracketed" action="resources.php" method="get" data-resource-filter>
  <div class="field">
    <label for="resource-search">Search the library</label>
    <input id="resource-search" type="search" name="q" value="<?= e($query) ?>" placeholder="e.g. password, text message, backup">
  </div>
  <fieldset class="chip-group">
    <legend>Filter by topic</legend>
    <label class="chip"><input type="radio" name="topic" value="all"<?= $activeTopic === 'all' ? ' checked' : '' ?>> All</label>
    <?php foreach ($topics as $topic): ?>
    <label class="chip"><input type="radio" name="topic" value="<?= e($topic['slug']) ?>"<?= $activeTopic === $topic['slug'] ? ' checked' : '' ?>> <?= e($topic['name']) ?></label>
    <?php endforeach; ?>
  </fieldset>
  <div class="filter-actions">
    <label class="toggle"><input type="checkbox" data-saved-only> Saved only</label>
    <button class="btn" type="submit" data-no-js>Apply</button>
  </div>
</form>

<p class="result-count" aria-live="polite" data-result-count><?= $visibleCount ?> of <?= count($resources) ?> resources shown</p>

<ul class="card-grid resource-grid" role="list" data-resource-list>
  <?php foreach ($resources as $r): $topic = topic_by_slug($r['topic']); ?>
  <li class="card resource-card"
      data-id="<?= (int) $r['id'] ?>"
      data-topic="<?= e($r['topic']) ?>"
      data-search="<?= e(mb_strtolower($r['title'] . ' ' . $r['summary'] . ' ' . $r['body'] . ' ' . $r['keywords'])) ?>"
      <?= resource_matches($r, $query, $activeTopic) ? '' : 'hidden' ?>>
    <div class="card-top">
      <span class="tag"><span class="tag-code"><?= e($topic['code']) ?></span><?= e($topic['name']) ?></span>
      <button class="bookmark-btn" type="button" data-bookmark="<?= (int) $r['id'] ?>" aria-pressed="false">
        <span aria-hidden="true">☆</span><span class="visually-hidden">Save “<?= e($r['title']) ?>”</span>
      </button>
    </div>
    <h2 class="card-title"><?= e($r['title']) ?></h2>
    <p><?= e($r['summary']) ?></p>
    <details>
      <summary>Read more</summary>
      <p><?= e($r['body']) ?></p>
    </details>
    <p class="source">Source: <a href="<?= e($r['url']) ?>" rel="noopener" target="_blank"><?= e($r['source']) ?><span class="visually-hidden"> (opens in a new tab)</span></a></p>
  </li>
  <?php endforeach; ?>
</ul>

<p class="empty-state" data-empty-state <?= $visibleCount === 0 ? '' : 'hidden' ?>>
  No resources match your search. Try a different word or <a href="resources.php">clear the filters</a>.
</p>

<aside class="card card-accent related" aria-labelledby="related-heading">
  <h2 id="related-heading">Ready to take action?</h2>
  <p>Turn what you read into steps with the <a href="checklists.php">Prevention Checklists</a>, then <a href="quiz.php">test yourself</a>.</p>
</aside>

<script type="application/json" id="resource-data"><?= json_for_script(array_map(fn($r) => ['id' => $r['id'], 'title' => $r['title'], 'topic' => $r['topic'], 'url' => $r['url']], $resources)) ?></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
