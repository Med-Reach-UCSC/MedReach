<?php
$title = 'Sign in — MedReach';
?>
<div class="mr-auth">
  <main id="main" class="mr-auth__panel">
    <?php require __DIR__ . '/partials/auth-top.php'; ?>
    <div class="mr-auth__body">
      <div class="mr-stack mr-stack--sm">
        <h1>Welcome back</h1>
        <p class="mr-sub">Choose your account type and sign in.</p>
      </div>

      <?php $mr_tabs_label = 'Sign in as'; require __DIR__ . '/partials/auth-tabs.php'; ?>
      <?php require __DIR__ . '/partials/auth-flash.php'; ?>

      <form class="mr-form mr-auth-form" method="post" action="sign-in.php">
        <input type="hidden" name="csrf" value="<?= mr_csrf_token() ?>">
        <input type="hidden" name="role" value="<?= $mr_role ?>">

        <div class="mr-field">
          <label class="mr-field__label" for="email">Email address</label>
          <div class="mr-field__input">
            <input type="email" id="email" name="email" placeholder="name@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="email" required>
          </div>
        </div>

        <div class="mr-field">
          <div class="mr-row mr-row--between">
            <label class="mr-field__label" for="password">Password</label>
            <a class="mr-link mr-small" href="reset-password.php">Forgot password?</a>
          </div>
          <div class="mr-field__input">
            <input type="password" id="password" name="password" placeholder="Your password" autocomplete="current-password" required>
          </div>
        </div>

        <button type="submit" class="mr-btn mr-btn--primary mr-btn--block">Sign in</button>
      </form>

      <p class="mr-sub">New here? <a href="sign-up.php">Create an account</a></p>
    </div>
    <p class="mr-muted mr-small">Trouble signing in? Email support@medreach.lk or call 011 234 5678, 8 AM to 8 PM.</p>
  </main>
  <?php require __DIR__ . '/partials/auth-side.php'; ?>
</div>
