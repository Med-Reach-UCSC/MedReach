<?php
$title = 'New password — MedReach';
?>
<div class="mr-auth">
  <main id="main" class="mr-auth__panel">
    <?php require __DIR__ . '/partials/auth-top.php'; ?>
    <div class="mr-auth__body">
      <div class="mr-stack mr-stack--sm">
        <h1>Choose a new password</h1>
        <p class="mr-sub">If an account exists for <strong><?= htmlspecialchars($_SESSION['otp_email']) ?></strong>, we sent it a 6-digit code. Enter it with your new password.</p>
      </div>
      <?php require __DIR__ . '/partials/auth-flash.php'; ?>
      <form class="mr-form mr-auth-form" method="post" action="new-password.php">
        <input type="hidden" name="csrf" value="<?= mr_csrf_token() ?>">
        <div class="mr-field">
          <label class="mr-field__label" for="code">Reset code</label>
          <div class="mr-field__input">
            <input class="mr-otp" type="text" id="code" name="code" placeholder="000000" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus>
          </div>
        </div>
        <div class="mr-field">
          <label class="mr-field__label" for="password">New password</label>
          <div class="mr-field__input">
            <input type="password" id="password" name="password" placeholder="At least 8 characters" minlength="8" maxlength="72" autocomplete="new-password" pattern="<?= htmlspecialchars(MR_PASSWORD_PATTERN) ?>" title="<?= MR_PASSWORD_RULES ?>" aria-describedby="password-hint" required>
          </div>
          <p class="mr-field__help" id="password-hint"><?= MR_PASSWORD_RULES ?></p>
        </div>
        <div class="mr-field">
          <label class="mr-field__label" for="confirm_password">Confirm new password</label>
          <div class="mr-field__input">
            <input type="password" id="confirm_password" name="confirm_password" data-match="password" placeholder="Re-enter your password" minlength="8" maxlength="72" autocomplete="new-password" required>
          </div>
        </div>
        <button type="submit" class="mr-btn mr-btn--primary mr-btn--block">Update password</button>
      </form>
      <form class="mr-sub" method="post" action="new-password.php">
        <input type="hidden" name="csrf" value="<?= mr_csrf_token() ?>">
        Didn't get it? <button type="submit" class="mr-link" name="resend" value="1">Resend code</button>
      </form>
      <a class="mr-link" href="reset-password.php">Use a different email</a>
    </div>
  </main>
  <?php require __DIR__ . '/partials/auth-side.php'; ?>
</div>
