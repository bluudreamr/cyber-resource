<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle   = 'Quizzes';
$pageKey     = 'quiz';
$pageIntro   = 'Five quick questions per quiz. You will see your score and an explanation for every answer.';
$pageScripts = ['quiz.js'];

$quizzes = get_quizzes();
require __DIR__ . '/includes/header.php';
?>

<section aria-labelledby="choose-heading">
  <h2 id="choose-heading" class="visually-hidden">Choose a quiz</h2>
  <ul class="card-grid quiz-picker" role="list">
    <?php foreach ($quizzes as $quiz): $topic = topic_by_slug($quiz['topic']); ?>
    <li class="card quiz-card">
      <span class="tag"><span class="tag-code"><?= e($topic['code']) ?></span><?= e($topic['name']) ?></span>
      <h3 class="card-title"><?= e($quiz['title']) ?></h3>
      <p><?= count($quiz['questions']) ?> questions · <span data-best-score="<?= e($quiz['id']) ?>">Not taken yet</span></p>
      <button class="btn btn-primary" type="button" data-start-quiz="<?= e($quiz['id']) ?>">Start quiz</button>
    </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="quiz-stage" data-quiz-stage hidden aria-live="polite">
  <!-- quiz.js renders the selected quiz here -->
</section>

<noscript><p class="alert alert-info">Quizzes need JavaScript turned on.</p></noscript>

<script type="application/json" id="quiz-data"><?= json_for_script($quizzes) ?></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
