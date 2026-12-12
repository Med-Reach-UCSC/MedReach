<?php
$title = 'New order — MedReach';
$bodyClass = 'mr-page mr-page-order';
$active = 'orders';

$mr_requests = mr_patient_prescriptions();
$mr_counts   = array_count_values(array_column($mr_requests, 'status')) + ['pending' => 0, 'cancelled' => 0];
$mr_today    = count(array_filter($mr_requests, fn ($r) => str_starts_with($r['created_at'], date('Y-m-d'))));
?>
      <header class="mr-dash-header">
        <h1>New order</h1>

        <div class="mr-dash-header__actions">
          <div class="mr-dash-stats">
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--active"><?= count($mr_requests) ?></strong>
              <span>Requests</span>
            </div>
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--pending"><?= $mr_counts['pending'] ?></strong>
              <span>Pending</span>
            </div>
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value"><?= $mr_counts['cancelled'] ?></strong>
              <span>Cancelled</span>
            </div>
          </div>

          <a class="mr-notif-btn mr-notif-btn--header" href="notifications.php" aria-label="Notifications">
            <?= mr_icon('appointment-reminders') ?>
            <span class="mr-notif-btn__dot" aria-hidden="true"></span>
          </a>
        </div>
      </header>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card mr-rx-upload" data-rx-upload>
            <div class="mr-dash-card__head">
              <h2>Prescription</h2>
              <span class="mr-eyebrow" data-rx-count>No pages yet</span>
            </div>
            <p class="mr-dash-card__lede">Photograph every page, including the doctor's signature. Long prescriptions can have up to 5 photos; we combine them into one PDF.</p>

            <?php require __DIR__ . '/../partials/auth-flash.php'; ?>

            <div class="mr-rx-upload__grid">
              <div class="mr-rx-upload__files">
                <div class="mr-dropzone" data-rx-zone>
                  <span class="mr-icon-badge mr-icon-badge--white">
                    <?= mr_icon('upload-to-cloud') ?>
                  </span>
                  <h3>Drop photos or a PDF here</h3>
                  <p>JPG or PNG photos, or one PDF. Max 5 MB each.</p>
                  <div class="mr-dropzone__actions">
                    <button type="button" class="mr-btn mr-btn--primary mr-btn--sm" data-rx-add>Choose files</button>
                    <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-rx-add data-capture>
                      <?= mr_icon('camera') ?>
                      Take photo
                    </button>
                  </div>
                </div>

                <ul class="mr-rx-pages" data-rx-pages hidden></ul>
                <input type="file" id="mr-rx-file" name="prescription" form="mr-order-form" accept=".pdf,.jpg,.jpeg,.png" multiple hidden>
              </div>

              <form class="mr-auth-form" id="mr-order-form" action="patient-order.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf" value="<?= mr_csrf_token() ?>">
                <label class="mr-field">
                  <span>Ordering for</span>
                  <div class="mr-field__input">
                    <select name="patient_id">
                      <?php foreach (mr_patient_upload_targets() as $mr_target): ?>
                        <option value="<?= $mr_target['patient_id'] ?>"<?= (string) $mr_target['patient_id'] === (string) ($_POST['patient_id'] ?? '') ? ' selected' : '' ?>><?= htmlspecialchars($mr_target['label']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </label>
                <label class="mr-field">
                  <span>Note for the pharmacist (optional)</span>
                  <textarea name="note" rows="4" maxlength="500" placeholder="e.g. Prefer Panadol over generic paracetamol, or no sugar-coated tablets"><?= htmlspecialchars((string) ($_POST['note'] ?? '')) ?></textarea>
                </label>
                <div class="mr-row mr-row--end">
                  <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Place order</button>
                </div>
              </form>
            </div>

            <div class="mr-next-steps">
              <div class="mr-dash-card__head">
                <h2>What happens next</h2>
              </div>

              <ol class="mr-timeline">
                <li class="mr-timeline__step mr-timeline__step--active">
                  <strong>Upload and check</strong>
                  <small>We check the file type and size, then store it privately on your account.</small>
                </li>
                <li class="mr-timeline__step">
                  <strong>Sent to nearby pharmacies</strong>
                  <small>Each item is sent to the nearest registered pharmacy; if declined or timed out, it moves to the next closest.</small>
                </li>
                <li class="mr-timeline__step">
                  <strong>You confirm</strong>
                  <small>You review pharmacy responses and confirm. Pay by card or cash on delivery.</small>
                </li>
              </ol>
            </div>
          </section>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('marker', 'mr-heading-icon') ?>
                Delivery address
              </h2>
              <button type="button" class="mr-link-btn" data-modal-open="mr-delivery-context-modal">Edit</button>
            </div>
            <div class="mr-order">
              <strong>12 Galle Road, Colombo 03</strong>
              <p>Your saved delivery address. Pharmacies are matched by distance from here.</p>
            </div>
          </section>

          <footer class="mr-card mr-order-footer">
            <div class="mr-order-footer__links">
              <a class="mr-btn mr-btn--ghost mr-btn--sm" href="policies.php#privacy">Privacy policy</a>
              <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-open="mr-support-modal">Contact support</button>
            </div>
          </footer>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Recent requests</h2>
              <a href="order-history.php">View all</a>
            </div>
            <?php if ($mr_requests): ?>
            <dl class="mr-modal__list">
              <?php foreach (array_slice($mr_requests, 0, 3) as $mr_r): ?>
              <div>
                <dt><?= htmlspecialchars($mr_r['owner_label']) ?> &middot; <?= date('j M', strtotime($mr_r['created_at'])) ?></dt>
                <dd><span class="mr-badge <?= $mr_r['status'] === 'pending' ? 'mr-badge--accent' : 'mr-badge--pill' ?> mr-badge--case-normal"><?= ucfirst($mr_r['status']) ?></span></dd>
              </div>
              <?php endforeach; ?>
            </dl>
            <?php else: ?>
            <p class="mr-muted">Your requests will show here.</p>
            <?php endif; ?>
          </section>

          <section class="mr-card mr-dash-card">
            <h2>For a clear photo</h2>
            <ul class="mr-auth-features">
              <li><?= mr_icon('checkmark') ?> Lay the page flat in good light, no flash glare</li>
              <li><?= mr_icon('checkmark') ?> Keep all four edges and the signature in frame</li>
              <li><?= mr_icon('checkmark') ?> One photo per page, in order</li>
            </ul>
          </section>

          <section class="mr-card mr-mini-stat">
            <div>
              <span class="mr-eyebrow">Uploaded today</span>
              <strong><?= $mr_today ?></strong>
            </div>
            <span class="mr-icon-badge mr-icon-badge--success mr-icon-badge--lg">
              <?= mr_icon('positive-dynamic') ?>
            </span>
          </section>


        </div>
      </div>
    
  

  <div class="mr-modal" id="mr-delivery-context-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Delivery address</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <form class="mr-auth-form mr-modal__form" data-toast="Delivery address updated for this order.">
        <label class="mr-field">
          <span>Address</span>
          <textarea rows="3" required>12 Galle Road, Colombo 03</textarea>
        </label>
        <label class="mr-field">
          <span>Contact number</span>
          <div class="mr-field__input">
            <input type="tel" value="+94 77 123 4567">
          </div>
        </label>

        <div class="mr-modal__actions">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
          <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Save address</button>
        </div>
      </form>
    </div>
  </div>

  <?php require __DIR__ . '/../partials/modal-support.php'; ?>
