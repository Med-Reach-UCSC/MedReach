<?php
$title = 'Reset password — MedReach';
?>
<div class="mr-auth">
  <main id="main" class="mr-auth__panel">
    <?php require __DIR__ . '/partials/auth-top.php'; ?>
    <div class="mr-auth__body">
      <div class="mr-stack mr-stack--sm">
        <h1>Reset your password</h1>
        <p class="mr-sub">Enter the email on your account and we'll send a 6-digit code to reset your password.</p>
      </div>
      <?php require __DIR__ . '/partials/auth-flash.php'; ?>
      <form class="mr-form mr-auth-form" method="post" action="reset-password.php">
        <input type="hidden" name="csrf" value="<?= mr_csrf_token() ?>">
        <div class="mr-field">
          <label class="mr-field__label" for="email">Email address</label>
          <div class="mr-field__input">
            <input type="email" id="email" name="email" placeholder="name@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="email" required>
          </div>
        </div>
        <button type="submit" class="mr-btn mr-btn--primary mr-btn--block">Send code</button>
      </form>
      <a class="mr-link" href="sign-in.php">Back to sign in</a>
    </div>
  </main>
  <?php require __DIR__ . '/partials/auth-side.php'; ?>
</div>
