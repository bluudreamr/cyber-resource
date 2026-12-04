<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle   = 'Prevention Checklists';
$pageKey     = 'checklists';
$pageIntro   = 'Hands-on steps for each threat. Tick them off as you go; your progress is saved on this device.';
$pageScripts = ['checklists.js'];

$checklists = get_checklists();
$totalItems = array_sum(array_map(fn($c) => count($c['items']), $checklists));

require __DIR__ . '/includes/header.php';
?>

<section class="card progress-summary" aria-labelledby="overall-heading">
  <div class="progress-summary-text">
    <h2 id="overall-heading">Your overall progress</h2>
    <p><span data-overall-done>0</span> of <?= $totalItems ?> steps complete</p>
  </div>
  <div class="progress" role="progressbar" aria-labelledby="overall-heading" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-overall-bar>
    <span class="progress-fill" style="width:0%"></span>
  </div>
  <button class="btn btn-ghost btn-small" type="button" data-reset-all>Reset all</button>
</section>

<nav class="jump-links" aria-label="Jump to a checklist">
  <?php foreach ($checklists as $list): $topic = topic_by_slug($list['topic']); ?>
  <a href="#checklist-<?= e($list['id']) ?>"><span class="tag-code"><?= e($topic['code']) ?></span><?= e($topic['name']) ?></a>
  <?php endforeach; ?>
</nav>

<div class="card-grid checklist-grid">
  <?php foreach ($checklists as $list): $topic = topic_by_slug($list['topic']); $headingId = 'checklist-' . $list['id']; ?>
  <section class="card checklist" id="<?= e($headingId) ?>" data-checklist="<?= e($list['id']) ?>" aria-labelledby="<?= e($headingId) ?>-title">
    <div class="card-top">
      <span class="tag"><span class="tag-code"><?= e($topic['code']) ?></span><?= e($topic['name']) ?></span>
      <span class="checklist-count" data-count>0/<?= count($list['items']) ?></span>
    </div>
    <h2 class="card-title" id="<?= e($headingId) ?>-title"><?= e($list['title']) ?></h2>
    <div class="progress" role="progressbar" aria-labelledby="<?= e($headingId) ?>-title" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-bar>
      <span class="progress-fill" style="width:0%"></span>
    </div>
    <ul class="checklist-items" role="list">
      <?php foreach ($list['items'] as $i => $item): $inputId = $list['id'] . '-' . $i; ?>
      <li>
        <input type="checkbox" id="<?= e($inputId) ?>" data-item="<?= $i ?>">
        <label for="<?= e($inputId) ?>"><?= e($item) ?></label>
      </li>
      <?php endforeach; ?>
    </ul>
    <p class="checklist-links"><a href="resources.php?topic=<?= e($list['topic']) ?>">Learn more about <?= e(mb_strtolower($topic['name'])) ?></a></p>
  </section>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
