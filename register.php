<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle   = 'Create an account';
$pageKey     = 'register';
$pageIntro   = 'A free account keeps your progress across devices. We only ask for what we need.';
$pageScripts = ['forms.js'];

$errors = [];
$old    = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']  = post_string('name');
    $old['email'] = post_string('email');
    $password     = $_POST['password'] ?? '';
    $confirm      = $_POST['password_confirm'] ?? '';

    if (!csrf_is_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    }
    if ($old['name'] === '' || mb_strlen($old['name']) > 100) {
        $errors['name'] = 'Please enter your name (100 characters max).';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (!is_string($password) || mb_strlen($password) < 12) {
        $errors['password'] = 'Use at least 12 characters. A passphrase of a few random words works well.';
    } elseif ($password !== $confirm) {
        $errors['password_confirm'] = 'The passwords do not match.';
    }

    if (!$errors) {
        // TODO(back end – Jaden & Abdullah): make sure the email is not already used, then
        //   INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)
        // with password_hash($password, PASSWORD_DEFAULT). Log the user in and redirect.
        // See docs/ROUTES.md → POST /api/register.php
        $errors['form'] = 'Your details look good, but account sign-up is not connected yet. The back end is being built.';
    }
}

require __DIR__ . '/includes/header.php';

/** Print a text-like field with its error message. */
function register_field(string $id, string $label, string $type, string $value, array $errors, string $autocomplete, string $hint = ''): void
{
    $describedBy = trim(($hint !== '' ? "$id-hint " : '') . (isset($errors[$id]) ? "$id-error" : ''));
    ?>
    <div class="field">
      <label for="<?= e($id) ?>"><?= e($label) ?></label>
      <?php if ($hint !== ''): ?><p class="field-hint" id="<?= e($id) ?>-hint"><?= e($hint) ?></p><?php endif; ?>
      <input id="<?= e($id) ?>" name="<?= e($id) ?>" type="<?= e($type) ?>" required autocomplete="<?= e($autocomplete) ?>"
             value="<?= e($value) ?>"
             <?= $type === 'password' ? 'minlength="12"' : '' ?>
             <?= isset($errors[$id]) ? 'aria-invalid="true"' : '' ?>
             <?= $describedBy !== '' ? 'aria-describedby="' . e($describedBy) . '"' : '' ?>>
      <?php if (isset($errors[$id])): ?><p class="field-error" id="<?= e($id) ?>-error"><?= e($errors[$id]) ?></p><?php endif; ?>
    </div>
    <?php
}
?>

<section class="card auth-card" aria-labelledby="register-heading">
  <h2 id="register-heading">Sign up</h2>
  <?php if (isset($errors['form'])): ?><div class="alert alert-info" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>

  <form class="stack-form" method="post" action="register.php" novalidate data-validate>
    <?= csrf_field() ?>
    <?php
    register_field('name', 'Name', 'text', $old['name'], $errors, 'name');
    register_field('email', 'Email', 'email', $old['email'], $errors, 'email');
    register_field('password', 'Password', 'password', '', $errors, 'new-password', 'At least 12 characters.');
    register_field('password_confirm', 'Confirm password', 'password', '', $errors, 'new-password');
    ?>
    <button class="btn btn-primary btn-block" type="submit">Create account</button>
  </form>
  <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
