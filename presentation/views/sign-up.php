<?php
$title = 'Create account — MedReach';
$mr_old = fn (string $key) => htmlspecialchars($_POST[$key] ?? '');
$mr_side = ['family-verandah-3d', '', 'One account for each part of the order', 'Patients and guardians order, pharmacies price and prepare, riders deliver.'];
?>
<div class="mr-auth">
  <main id="main" class="mr-auth__panel">
    <?php require __DIR__ . '/partials/auth-top.php'; ?>
    <div class="mr-auth__body mr-auth__body--wide">
      <div class="mr-stack mr-stack--sm">
        <h1>Create your account</h1>
        <p class="mr-sub">Pick who you are. You can't change the account type later.</p>
      </div>

      <?php $mr_tabs_label = 'Sign up as'; require __DIR__ . '/partials/auth-tabs.php'; ?>
      <?php require __DIR__ . '/partials/auth-flash.php'; ?>

        <form class="mr-form mr-auth-form" method="post" action="sign-up.php">
        <input type="hidden" name="csrf" value="<?= mr_csrf_token() ?>">
        <input type="hidden" name="role" value="<?= $mr_role ?>">

        <div class="mr-signup-step mr-form" data-step="1">
          <p class="mr-step-label">Step 1 of 3 · Your details</p>

          <div class="mr-field">
            <label class="mr-field__label" for="first_name">First name</label>
            <div class="mr-field__input">
              <input type="text" id="first_name" name="first_name" placeholder="Nimal" maxlength="50" value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" autocomplete="given-name" pattern="<?= htmlspecialchars(MR_NAME_PATTERN) ?>" title="Use letters only." required>
            </div>
          </div>

          <div class="mr-field">
            <label class="mr-field__label" for="last_name">Last name</label>
            <div class="mr-field__input">
              <input type="text" id="last_name" name="last_name" placeholder="Perera" maxlength="50" value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" autocomplete="family-name" pattern="<?= htmlspecialchars(MR_NAME_PATTERN) ?>" title="Use letters only." required>
            </div>
          </div>

          <div class="mr-field">
            <label class="mr-field__label" for="email">Email address</label>
            <div class="mr-field__input">
              <input type="email" id="email" name="email" placeholder="nimal.perera@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="email" required>
            </div>
          </div>

          <div class="mr-field">
            <label class="mr-field__label" for="phone">Phone number</label>
            <div class="mr-field__input">
              <input type="tel" id="phone" name="phone" placeholder="071 234 5678 or +94 71 234 5678" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" autocomplete="tel" required>
            </div>
          </div>

          <div class="mr-row mr-row--end">
            <button type="button" class="mr-btn mr-btn--primary" data-step-next>Continue</button>
          </div>
        </div>

        <div class="mr-signup-step mr-form" data-step="2">
          <p class="mr-step-label">Step 2 of 3 · <?php foreach (['patient' => 'Personal details', 'pharmacist' => 'Pharmacy details', 'delivery' => 'Rider details'] as $key => $label): ?><span data-role-fields="<?= $key ?>"<?= $key === $mr_role ? '' : ' hidden' ?>><?= $label ?></span><?php endforeach; ?></p>

          <?php require __DIR__ . '/partials/role-fields.php'; ?>

          <p class="mr-notice" data-role-fields="pharmacist delivery"<?= $mr_role === 'patient' ? ' hidden' : '' ?>>
            An admin reviews new pharmacy and delivery accounts before you can sign in.
          </p>

          <div class="mr-row mr-row--between">
            <button type="button" class="mr-btn" data-step-back>Back</button>
            <button type="button" class="mr-btn mr-btn--primary" data-step-next>Continue</button>
          </div>
        </div>

        <div class="mr-signup-step mr-form" data-step="3">
          <p class="mr-step-label">Step 3 of 3 · Password</p>

          <div class="mr-field">
            <label class="mr-field__label" for="password">Password</label>
            <div class="mr-field__input">
              <input type="password" id="password" name="password" placeholder="At least 8 characters" minlength="8" maxlength="72" autocomplete="new-password" pattern="<?= htmlspecialchars(MR_PASSWORD_PATTERN) ?>" title="<?= MR_PASSWORD_RULES ?>" aria-describedby="password-hint" required>
            </div>
            <p class="mr-field__help" id="password-hint"><?= MR_PASSWORD_RULES ?></p>
          </div>

          <div class="mr-field">
            <label class="mr-field__label" for="confirm_password">Confirm password</label>
            <div class="mr-field__input">
              <input type="password" id="confirm_password" name="confirm_password" data-match="password" placeholder="Re-enter your password" minlength="8" maxlength="72" autocomplete="new-password" required>
            </div>
          </div>

          <label class="mr-check">
            <input type="checkbox" name="agree_terms" required>
            <span>
            I agree to the <a href="policies.php#terms" target="_blank">Terms of Service</a> and <a href="policies.php#privacy" target="_blank">Privacy policy</a>.</span>
          </label>

          <div class="mr-row mr-row--between">
            <button type="button" class="mr-btn" data-step-back>Back</button>
            <button type="submit" class="mr-btn mr-btn--brand" data-requires="agree_terms">Create account</button>
          </div>
        </div>
      </form>

      <p class="mr-sub">Already registered? <a href="sign-in.php">Sign in</a></p>
    </div>
  </main>
  <?php require __DIR__ . '/partials/auth-side.php'; ?>
</div>
