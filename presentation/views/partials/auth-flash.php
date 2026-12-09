<?php
if (empty($flash)) return;
$mr_is_error = $flash['type'] === 'error';
?>
<div class="mr-notice mr-auth-notice <?= $mr_is_error ? 'mr-notice--error' : 'mr-notice--ok' ?>" role="<?= $mr_is_error ? 'alert' : 'status' ?>">
  <?= mr_icon($mr_is_error ? 'error' : 'checkmark') ?>
  <span><?= htmlspecialchars($flash['text']) ?></span>
</div>
