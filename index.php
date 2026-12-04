<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = SITE_NAME;
$pageKey   = 'home';
$pageIntro = 'Short, trustworthy guides that help students and families spot cyber threats, prevent them, and test what they know.';
require __DIR__ . '/includes/header.php';

$topics = get_topics();
?>

<section class="hero" aria-labelledby="hero-heading">
  <div>
    <h2 id="hero-heading">Learn it. Do it. Prove it.</h2>
    <p>Cyber Resource breaks online safety into three steps: read a quick explainer in the
       <strong>Resource Library</strong>, act on it with a <strong>Prevention Checklist</strong>,
       then check your knowledge with a <strong>Quiz</strong>.</p>
    <div class="button-row">
      <a class="btn btn-primary" href="resources.php">Browse the library</a>
      <a class="btn btn-ghost" href="quiz.php">Take a quiz</a>
    </div>
  </div>
  <ol class="steps" aria-label="How the site works">
    <li><span class="step-num" aria-hidden="true">1</span><a href="resources.php">Learn about a threat</a></li>
    <li><span class="step-num" aria-hidden="true">2</span><a href="checklists.php">Complete a checklist</a></li>
    <li><span class="step-num" aria-hidden="true">3</span><a href="quiz.php">Test yourself</a></li>
  </ol>
</section>

<section aria-labelledby="topics-heading">
  <div class="section-head">
    <h2 id="topics-heading">Explore threats by topic</h2>
    <a href="resources.php">View all resources →</a>
  </div>
  <ul class="card-grid" role="list">
    <?php foreach ($topics as $topic): ?>
    <li class="card topic-card">
      <span class="topic-icon" aria-hidden="true"><?= e($topic['icon']) ?></span>
      <h3><a class="stretched-link" href="resources.php?topic=<?= e($topic['slug']) ?>"><?= e($topic['name']) ?></a></h3>
      <p><?= e($topic['summary']) ?></p>
    </li>
    <?php endforeach; ?>
  </ul>
</section>

<div class="two-col">
  <section class="card" aria-labelledby="tips-heading">
    <h2 id="tips-heading">Quick tips</h2>
    <ul class="tick-list">
      <li>Turn on multifactor authentication for your email first. It protects every account that resets through it.</li>
      <li>Stop and verify any message that asks you to act fast.</li>
      <li>Keep one backup of important files that is not connected to your computer.</li>
      <li>Let your devices install updates automatically.</li>
    </ul>
  </section>
  <aside class="card card-accent" aria-labelledby="cta-heading">
    <h2 id="cta-heading">Track your progress</h2>
    <p>Bookmark resources, tick off checklist steps, and keep your best quiz scores on your dashboard.</p>
    <div class="button-row">
      <a class="btn btn-primary" href="register.php">Create a free account</a>
      <a class="btn btn-ghost" href="dashboard.php">View my saved items</a>
    </div>
  </aside>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
