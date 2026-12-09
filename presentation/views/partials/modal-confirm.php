<div class="mr-modal" id="mr-confirm-modal" role="alertdialog" aria-modal="true" aria-labelledby="mr-confirm-title">
  <div class="mr-modal__panel">
    <div class="mr-modal__head">
      <h2 id="mr-confirm-title" data-confirm-title>Are you sure?</h2>
      <button type="button" class="mr-btn mr-btn--ghost mr-btn--icon" data-modal-close aria-label="Close"><?= mr_icon('multiply') ?></button>
    </div>
    <p class="mr-sub" data-confirm-text>This can't be undone.</p>
    <div class="mr-modal__actions">
      <button type="button" class="mr-btn" data-modal-close>Cancel</button>
      <button type="button" class="mr-btn mr-btn--danger-solid" data-confirm-ok>Confirm</button>
    </div>
  </div>
</div>
