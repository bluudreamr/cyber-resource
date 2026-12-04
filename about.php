<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle   = 'About / Contact';
$pageKey     = 'about';
$pageIntro   = 'Who built Cyber Resource, why, and how to reach us.';
$pageScripts = ['forms.js'];

$errors = [];
$old    = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) {
        $old[$key] = post_string($key);
    }
    if (!csrf_is_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    }
    if ($old['name'] === '' || mb_strlen($old['name']) > 100) {
        $errors['name'] = 'Please enter your name (100 characters max).';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 2000) {
        $errors['message'] = 'Your message should be between 10 and 2000 characters.';
    }

    if (!$errors) {
        // TODO(back end – Jaden & Abdullah): INSERT INTO contact_messages (name, email, subject, message)
        // using a prepared statement via db(). See docs/ROUTES.md → POST /api/contact.php
        flash('success', 'Thanks, ' . $old['name'] . '! Your message passed validation. (Demo mode: messages are not stored until the database is connected.)');
        header('Location: about.php#contact');
        exit;
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="two-col">
  <section class="card" aria-labelledby="mission-heading">
    <h2 id="mission-heading">Our mission</h2>
    <p>Cyber Resource is a Group 5 class project. Most cyber attacks on everyday people (phishing,
       ransomware, scams) succeed because the warning signs are not widely known. We built this site
       to give students and families short, accurate explanations, practical checklists, and quizzes
       they can finish in a few minutes.</p>
    <p>Every major claim links to a trusted public source such as CISA, the FTC, or the FBI.</p>
  </section>

  <section class="card" aria-labelledby="team-heading">
    <h2 id="team-heading">The team</h2>
    <ul class="team-list" role="list">
      <li><strong>Jose Sanchez</strong> Team lead and integration</li>
      <li><strong>Cruz Martin</strong> Front-end development</li>
      <li><strong>Jaden Wood</strong> Database and testing</li>
      <li><strong>Abdullah</strong> Server routes and security</li>
    </ul>
  </section>
</div>

<section class="card" id="contact" aria-labelledby="contact-heading">
  <h2 id="contact-heading">Contact us</h2>
  <p>Questions, corrections, or ideas for new topics? Send us a note. Fields marked * are required.</p>

  <?php if (isset($errors['form'])): ?><div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>

  <form class="stack-form" method="post" action="about.php#contact" novalidate data-validate>
    <?= csrf_field() ?>
    <div class="form-grid">
      <div class="field">
        <label for="name">Name *</label>
        <input id="name" name="name" type="text" required maxlength="100" autocomplete="name" value="<?= e($old['name']) ?>"
               <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>>
        <?php if (isset($errors['name'])): ?><p class="field-error" id="name-error"><?= e($errors['name']) ?></p><?php endif; ?>
      </div>
      <div class="field">
        <label for="email">Email *</label>
        <input id="email" name="email" type="email" required autocomplete="email" value="<?= e($old['email']) ?>"
               <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>>
        <?php if (isset($errors['email'])): ?><p class="field-error" id="email-error"><?= e($errors['email']) ?></p><?php endif; ?>
      </div>
    </div>
    <div class="field">
      <label for="subject">Subject</label>
      <input id="subject" name="subject" type="text" maxlength="150" value="<?= e($old['subject']) ?>">
    </div>
    <div class="field">
      <label for="message">Message *</label>
      <textarea id="message" name="message" rows="5" required minlength="10" maxlength="2000"
                <?= isset($errors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : '' ?>><?= e($old['message']) ?></textarea>
      <?php if (isset($errors['message'])): ?><p class="field-error" id="message-error"><?= e($errors['message']) ?></p><?php endif; ?>
    </div>
    <button class="btn btn-primary" type="submit">Send message</button>
  </form>
</section>

<div class="two-col">
  <section class="card" id="privacy" aria-labelledby="privacy-heading">
    <h2 id="privacy-heading">Privacy notice</h2>
    <p>We collect only what the site needs: your name and email when you register or contact us, and your
       saved resources, checklist progress, and quiz scores. Passwords are stored as secure hashes, never as
       plain text. We do not sell or share your information, and you can ask us to delete your account at any time.</p>
  </section>
  <section class="card" id="accessibility" aria-labelledby="a11y-heading">
    <h2 id="a11y-heading">Accessibility statement</h2>
    <p>We aim to meet WCAG 2.1 AA. The site uses semantic headings, labeled form fields, keyboard-friendly
       controls, visible focus outlines, and high-contrast colors, and it adapts to phone, tablet, and desktop
       screens. If something is hard to use, please <a href="#contact">let us know</a>.</p>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
