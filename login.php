<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle   = 'Log in';
$pageKey     = 'login';
$pageIntro   = 'Log in to sync your saved resources, checklist progress, and quiz scores.';
$pageScripts = ['forms.js'];

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = post_string('email');
    $password = $_POST['password'] ?? '';

    if (!csrf_is_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (!is_string($password) || $password === '') {
        $errors['password'] = 'Please enter your password.';
    }

    if (!$errors) {
        // TODO(back end – Jaden & Abdullah): look up the user by email with a prepared statement,
        // check password_verify($password, $row['password_hash']), then:
        //   session_regenerate_id(true);
        //   $_SESSION['user_id'] = $row['user_id']; $_SESSION['user_name'] = $row['name'];
        //   header('Location: dashboard.php'); exit;
        // See docs/ROUTES.md → POST /api/login.php
        $errors['form'] = 'Accounts are not connected yet. The login back end is being built. Your saved items still work on this device.';
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="card auth-card" aria-labelledby="login-heading">
  <h2 id="login-heading">Welcome back</h2>
  <?php if (isset($errors['form'])): ?><div class="alert alert-info" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>

  <form class="stack-form" method="post" action="login.php" novalidate data-validate>
    <?= csrf_field() ?>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required autocomplete="email" value="<?= e($email) ?>"
             <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>>
      <?php if (isset($errors['email'])): ?><p class="field-error" id="email-error"><?= e($errors['email']) ?></p><?php endif; ?>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required autocomplete="current-password"
             <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="password-error"' : '' ?>>
      <?php if (isset($errors['password'])): ?><p class="field-error" id="password-error"><?= e($errors['password']) ?></p><?php endif; ?>
    </div>
    <button class="btn btn-primary btn-block" type="submit">Log in</button>
  </form>
  <p class="auth-switch">New here? <a href="register.php">Create an account</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
