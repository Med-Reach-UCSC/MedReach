<section class="mr-card">
  <div class="mr-card__head"><h2>Change password</h2></div>
  <form class="mr-form mr-auth-form" data-toast="Password updated.">
    <?php foreach (['Current password' => 'current-password', 'New password' => 'new-password', 'Confirm new password' => 'new-password'] as $mr_label => $mr_auto): ?>
    <label class="mr-field">
      <span class="mr-field__label"><?= $mr_label ?></span>
      <span class="mr-field__input"><input type="password" autocomplete="<?= $mr_auto ?>" required></span>
    </label>
    <?php endforeach; ?>
    <div><button type="submit" class="mr-btn mr-btn--primary">Update password</button></div>
  </form>
</section>
