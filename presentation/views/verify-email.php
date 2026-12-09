<?php
$title = 'Verify email — MedReach';
$mr_side = ['prescription-hands', '', 'Almost there', 'Once your email is confirmed you can send your first prescription.'];
?>
<div class="mr-auth">
  <main id="main" class="mr-auth__panel">
    <?php require __DIR__ . '/partials/auth-top.php'; ?>
    <div class="mr-auth__body">
      <div class="mr-stack mr-stack--sm">
        <h1>Check your email</h1>
        <p class="mr-sub">We sent a 6-digit code to <strong><?= htmlspecialchars($_SESSION['otp_email']) ?></strong>. Enter it below to activate your account.</p>
      </div>
      <?php require __DIR__ . '/partials/auth-flash.php'; ?>
      <form class="mr-form mr-auth-form" method="post" action="verify-email.php">
        <input type="hidden" name="csrf" value="<?= mr_csrf_token() ?>">
        <div class="mr-field">
          <label class="mr-field__label" for="code">Verification code</label>
          <div class="mr-field__input">
            <input class="mr-otp" type="text" id="code" name="code" placeholder="000000" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus>
          </div>
        </div>
        <button type="submit" class="mr-btn mr-btn--primary mr-btn--block">Verify email</button>
      </form>
      <form class="mr-sub" method="post" action="verify-email.php">
        <input type="hidden" name="csrf" value="<?= mr_csrf_token() ?>">
        Didn't get it? <button type="submit" class="mr-link" name="resend" value="1">Resend code</button>
      </form>
      <a class="mr-link" href="sign-in.php">Back to sign in</a>
    </div>
  </main>
  <?php require __DIR__ . '/partials/auth-side.php'; ?>
</div>
