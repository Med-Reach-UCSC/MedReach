<?php
$id         = (int) ($_GET['id'] ?? 0);
$mr_request = mr_prescription_detail($id);
if (!$mr_request) {
  mr_error_page(404);
}

$title     = 'Prescription #' . $mr_request['prescription_id'] . ' — MedReach';
$bodyClass = 'mr-page mr-page-request';
$active    = 'requests';

$mr_error  = $flash && $flash['type'] === 'error' ? $flash : null;
$mr_modal  = $mr_error['modal'] ?? null;
$mr_old_in = fn (string $modal) => fn (string $key) => htmlspecialchars($mr_modal === $modal ? (string) ($_POST[$key] ?? '') : '');
$mr_csrf   = '<input type="hidden" name="csrf" value="' . mr_csrf_token() . '">';
$mr_action = 'prescription-request.php?id=' . $mr_request['prescription_id'];
$mr_file_url = 'pharmacy-prescription-file.php?id=' . $mr_request['prescription_id'];
$mr_is_pdf   = str_ends_with($mr_request['image_path'], '.pdf');
$mr_minutes  = intdiv(time() - strtotime($mr_request['created_at']), 60);
$mr_age      = $mr_minutes < 60 ? "$mr_minutes min" : ($mr_minutes < 1440 ? intdiv($mr_minutes, 60) . ' h ' . ($mr_minutes % 60) . ' min' : intdiv($mr_minutes, 1440) . (intdiv($mr_minutes, 1440) === 1 ? ' day' : ' days'));
?>
      <header class="mr-dash-header">
        <div>
          <a class="mr-link mr-link--sm" href="pharmacy-dashboard.php">&larr; Back to requests</a>
          <div class="mr-track-title">
            <h1>Prescription #<?= $mr_request['prescription_id'] ?></h1>
            <span class="mr-badge <?= $mr_request['is_quoted'] ? 'mr-badge--success' : 'mr-badge--accent' ?> mr-badge--case-normal">
              <?= $mr_request['is_quoted'] ? 'Quote sent' : 'Waiting for your quote' ?>
            </span>
          </div>
        </div>

        <div class="mr-dash-header__actions">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" onclick="window.print()">
            <?= mr_icon('print') ?>
            Print
          </button>
        </div>
      </header>

      <?php if ($flash && !$mr_modal): ?>
        <span hidden data-flash-toast="<?= htmlspecialchars($flash['text']) ?>" data-flash-error="<?= $mr_error ? 'true' : 'false' ?>"></span>
      <?php endif; ?>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('document', 'mr-heading-icon') ?>
                Prescription
              </h2>
              <div class="mr-rx-viewer__tools">
                <?php if (!$mr_is_pdf): ?>
                <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-rx-rotate>Rotate</button>
                <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-rx-zoom aria-pressed="false">Zoom</button>
                <?php endif; ?>
                <a class="mr-btn mr-btn--ghost mr-btn--sm" href="<?= $mr_file_url ?>" target="_blank" rel="noopener">Open full size</a>
              </div>
            </div>

            <div class="mr-rx-note<?= $mr_request['note'] ? '' : ' mr-rx-note--empty' ?>">
              <?= mr_icon('chat') ?>
              <p><?= $mr_request['note'] ? htmlspecialchars($mr_request['note']) : 'No note from the patient.' ?></p>
            </div>

            <div class="mr-rx-viewer" data-rx-viewer>
              <?php if ($mr_is_pdf): ?>
              <object class="mr-rx-viewer__pdf" data="<?= $mr_file_url ?>" type="application/pdf">
                <a href="<?= $mr_file_url ?>" target="_blank" rel="noopener">Open the PDF</a>
              </object>
              <?php else: ?>
              <img class="mr-rx-viewer__img" src="<?= $mr_file_url ?>" alt="Prescription for <?= htmlspecialchars($mr_request['patient_first_name']) ?>" data-skeleton>
              <?php endif; ?>
            </div>
          </section>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Your quote</h2>
              <?php if ($mr_request['is_quoted']): ?>
              <span class="mr-eyebrow">LKR <?= $mr_request['quoted_total_fmt'] ?></span>
              <?php endif; ?>
            </div>

            <?php if ($mr_request['is_quoted']): ?>

              <ul class="mr-quote-lines">
                <?php foreach (preg_split('/\R/', trim($mr_request['quoted_items'])) as $mr_line): ?>
                <li><?= htmlspecialchars($mr_line) ?></li>
                <?php endforeach; ?>
              </ul>
              <div class="mr-order-lines__row mr-order-lines__row--total">
                <span>Total</span>
                <i class="mr-order-lines__rule"></i>
                <strong>LKR <?= $mr_request['quoted_total_fmt'] ?></strong>
              </div>

              <div class="mr-request-card__actions">
                <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-open="mr-quote-edit-modal" data-fill="<?= htmlspecialchars(json_encode(['quoted_items' => $mr_request['quoted_items'], 'quoted_total' => $mr_request['quoted_total']])) ?>">Edit quote</button>
                <form method="post" action="<?= $mr_action ?>">
                  <?= $mr_csrf ?>
                  <input type="hidden" name="prescription_id" value="<?= $mr_request['prescription_id'] ?>">
                  <button type="submit" name="action" value="withdraw" class="mr-btn mr-btn--danger-outline mr-btn--sm" data-confirm="Withdraw this quote?" data-confirm-text="The patient will no longer see your quote. You can send a new one any time before they choose a pharmacy." data-confirm-label="Withdraw">Withdraw</button>
                </form>
              </div>

            <?php else: ?>

              <?php if ($mr_modal === 'mr-quote-create-form') { $flash = $mr_error; require __DIR__ . '/../partials/auth-flash.php'; } ?>
              <?php $mr_old = $mr_old_in('mr-quote-create-form'); ?>

              <form class="mr-auth-form" method="post" action="<?= $mr_action ?>" data-quote-form>
                <?= $mr_csrf ?>
                <input type="hidden" name="prescription_id" value="<?= $mr_request['prescription_id'] ?>">
                <input type="hidden" name="action" value="send">
                <label class="mr-field">
                  <span>Medicines and prices, one per line</span>
                  <div class="mr-field__input">
                    <textarea name="quoted_items" rows="5" maxlength="2000" required placeholder="Amoxicillin 500mg x30 - LKR 850.00&#10;Atorvastatin 20mg x30 - LKR 1200.00"><?= $mr_old('quoted_items') ?></textarea>
                  </div>
                  <small class="mr-field__hint">End each line with its price. The total fills in for you.</small>
                </label>
                <label class="mr-field">
                  <span>Total price</span>
                  <div class="mr-price-field mr-price-field--block">
                    <span class="mr-price-field__prefix">LKR</span>
                    <input type="text" name="quoted_total" inputmode="decimal" pattern="\d{1,7}(\.\d{1,2})?" maxlength="10" required placeholder="0.00" value="<?= $mr_old('quoted_total') ?>">
                  </div>
                </label>
                <button type="submit" class="mr-btn mr-btn--primary mr-btn--block">Send quote</button>
              </form>

            <?php endif; ?>
          </section>

          <section class="mr-card mr-dash-card">
            <h2>Request details</h2>
            <dl class="mr-modal__list">
              <div><dt>Patient</dt><dd><?= htmlspecialchars($mr_request['patient_first_name']) ?></dd></div>
              <div><dt>Received</dt><dd><?= date('j M Y, g:i A', strtotime($mr_request['created_at'])) ?></dd></div>
              <div><dt>Open for</dt><dd><?= $mr_age ?></dd></div>
              <div><dt>File</dt><dd><?= $mr_is_pdf ? 'PDF' : 'Photo' ?></dd></div>
            </dl>
          </section>

          <section class="mr-card mr-dash-card">
            <h2>Before you send a quote</h2>
            <ul class="mr-auth-features">
              <li><?= mr_icon('checkmark') ?> Match the medicine name and strength on the prescription</li>
              <li><?= mr_icon('checkmark') ?> Say clearly if you are offering a substitute</li>
              <li><?= mr_icon('checkmark') ?> Price every item you can supply, per pack</li>
            </ul>
          </section>

        </div>
      </div>
    
  

  <div class="mr-modal<?= $mr_modal === 'mr-quote-edit-modal' ? ' is-open' : '' ?>" id="mr-quote-edit-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Edit your quote</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <?php if ($mr_modal === 'mr-quote-edit-modal') { $flash = $mr_error; require __DIR__ . '/../partials/auth-flash.php'; } ?>

      <form class="mr-auth-form mr-modal__form" method="post" action="<?= $mr_action ?>">
        <?= $mr_csrf ?>
        <input type="hidden" name="prescription_id" value="<?= $mr_request['prescription_id'] ?>">
        <input type="hidden" name="action" value="update">
        <?php $mr_old = $mr_old_in('mr-quote-edit-modal'); ?>
        <label class="mr-field">
          <span>Medicines &amp; prices (one per line)</span>
          <div class="mr-field__input">
            <textarea name="quoted_items" rows="6" maxlength="2000" required><?= $mr_old('quoted_items') ?></textarea>
          </div>
        </label>
        <label class="mr-field">
          <span>Total price</span>
          <div class="mr-price-field mr-price-field--block">
            <span class="mr-price-field__prefix">LKR</span>
            <input type="text" name="quoted_total" inputmode="decimal" pattern="\d{1,7}(\.\d{1,2})?" maxlength="10" required value="<?= $mr_old('quoted_total') ?>">
          </div>
        </label>

        <div class="mr-modal__actions">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
          <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Save changes</button>
        </div>
      </form>
    </div>
  </div>
