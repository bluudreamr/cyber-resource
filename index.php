<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = SITE_NAME;
$pageKey   = 'home';
$pageIntro = 'Short, trustworthy guides that help students and families spot cyber threats, prevent them, and test what they know.';
require __DIR__ . '/includes/header.php';

$topics = get_topics();
?>

<section class="hero" aria-labelledby="hero-heading">
  <div class="hero-copy">
    <h2 id="hero-heading" class="stair">
      <span>Learn it.</span>
      <span>Do it.</span>
      <span class="accent">Prove it.</span>
    </h2>
    <p>Cyber Resource breaks online safety into three steps: read a quick explainer in the
       <strong>Resource Library</strong>, act on it with a <strong>Prevention Checklist</strong>,
       then check your knowledge with a <strong>Quiz</strong>.</p>
    <div class="button-row">
      <a class="btn btn-primary" href="resources.php">Browse the library</a>
      <a class="btn btn-ghost" href="quiz.php">Take a quiz</a>
    </div>
  </div>

  <div class="hero-ring bracketed bracketed-key" aria-hidden="true">
    <div class="ring-stack">
      <svg viewBox="0 0 400 400" role="presentation" focusable="false">
        <path class="ring-scan" d="M200 0 V44 M200 356 V400 M0 200 H44 M356 200 H400"/>
        <circle cx="200" cy="200" r="94" class="ring-scan"/>
        <circle cx="200" cy="200" r="182" class="ring-thin"/>
        <circle cx="200" cy="200" r="168" class="ring-dash"/>
        <circle cx="200" cy="200" r="120" class="ring-thin"/>
        <circle cx="200" cy="200" r="64" class="ring-thick"/>
        <text x="200" y="196" class="ring-big" text-anchor="middle">06</text>
        <text x="200" y="226" class="ring-small" text-anchor="middle">THREAT TOPICS</text>
      </svg>
      <!-- Separate SVG so the browser can spin it on the GPU without repainting. -->
      <svg class="ring-spin" viewBox="0 0 400 400" role="presentation" focusable="false">
        <defs>
          <path id="ring-path" d="M200,200 m-150,0 a150,150 0 1,1 300,0 a150,150 0 1,1 -300,0"/>
        </defs>
        <text class="ring-text"><textPath href="#ring-path">PHISHING · RANSOMWARE · MALWARE · SOCIAL ENGINEERING · DATA PRIVACY · PASSWORDS ·</textPath></text>
      </svg>
    </div>
  </div>
</section>

<ol class="steps" aria-label="How the site works">
  <li><a href="resources.php"><span class="step-num" aria-hidden="true">01</span><span class="step-label">Learn about a threat</span></a></li>
  <li><a href="checklists.php"><span class="step-num" aria-hidden="true">02</span><span class="step-label">Complete a checklist</span></a></li>
  <li><a href="quiz.php"><span class="step-num" aria-hidden="true">03</span><span class="step-label">Test yourself</span></a></li>
</ol>

<section aria-labelledby="topics-heading">
  <div class="section-head">
    <h2 id="topics-heading">Explore threats by topic</h2>
    <a href="resources.php">View all resources →</a>
  </div>
  <ul class="card-grid" role="list">
    <?php foreach ($topics as $topic): ?>
    <li class="card topic-card">
      <span class="topic-code" aria-hidden="true"><?= e($topic['code']) ?></span>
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
