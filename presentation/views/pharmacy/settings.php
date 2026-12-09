<?php
$title = 'Settings — MedReach';
$bodyClass = 'mr-page mr-page-profile';
$active = 'profile';
?>
      <header class="mr-dash-header">
        <div>
          <h1>Settings</h1>
          <p class="mr-eyebrow">Manage your pharmacy profile and preferences</p>
        </div>

        <div class="mr-dash-header__actions">
          <div class="mr-dash-stats">
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--active">12</strong>
              <span>Orders today</span>
            </div>
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--delivered">98%</strong>
              <span>Fulfillment</span>
            </div>
          </div>
        </div>
      </header>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card mr-profile-card">
            <div class="mr-profile-card__head">
              <div class="mr-profile-card__identity">
                <?php $initials = 'H'; require __DIR__ . '/../partials/avatar-upload.php'; ?>
                <div>
                  <h2>Dr. Herath</h2>
                  <span class="mr-eyebrow">Pharmacist-in-charge &middot; Kollupitiya City Pharmacy</span>
                </div>
              </div>
            </div>

            <form class="mr-auth-form mr-auth-form--grid" data-toast="Pharmacy details saved.">
              <label class="mr-field">
                <span>Pharmacy name</span>
                <div class="mr-field__input">
                  <input type="text" value="Kollupitiya City Pharmacy">
                </div>
              </label>
              <label class="mr-field">
                <span>License number</span>
                <div class="mr-field__input">
                  <?= mr_icon('lock--v1', 'mr-field__icon') ?>
                  <input type="text" value="#LIC-992-PX" readonly>
                </div>
              </label>
              <label class="mr-field mr-field--span2">
                <span>Primary address</span>
                <div class="mr-field__input">
                  <input type="text" value="142 Galle Road, Kollupitiya, Colombo 03">
                </div>
              </label>
              <label class="mr-field">
                <span>Phone number</span>
                <div class="mr-field__input">
                  <?= mr_icon('phone', 'mr-field__icon') ?>
                  <input type="tel" value="+94 11 234 5678">
                </div>
              </label>
              <label class="mr-field">
                <span>Email address</span>
                <div class="mr-field__input">
                  <?= mr_icon('mail', 'mr-field__icon') ?>
                  <input type="email" value="contact@kollupitiyapharmacy.lk">
                </div>
              </label>
              <label class="mr-field">
                <span>Opening time</span>
                <div class="mr-field__input">
                  <input type="time" value="08:00">
                </div>
              </label>
              <label class="mr-field">
                <span>Closing time</span>
                <div class="mr-field__input">
                  <input type="time" value="20:00">
                </div>
              </label>

              <div class="mr-modal__actions mr-field--span2">
                <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Save changes</button>
              </div>
            </form>
          </section>

          <section class="mr-card mr-policy-card mr-policy-card--wide">
            <div class="mr-policy-card__body">
              <div class="mr-policy-card__head">
                <span class="mr-icon-badge mr-icon-badge--info">
                  <?= mr_icon('customer-support') ?>
                </span>
                <h2>Need assistance with MedReach?</h2>
              </div>
              <p>Our support team is available to help you with delivery workflows, substitution approvals, and cash settlement questions.</p>
            </div>
            <button type="button" class="mr-btn mr-btn--primary mr-btn--sm" data-modal-open="mr-support-modal">Contact support</button>
          </section>

          <section class="mr-card mr-dash-card mr-danger-card">
            <h2>Danger zone</h2>
            <p>Deactivating your pharmacy listing stops new prescriptions from being routed to you until you reactivate. This does not affect orders already in progress.</p>
            <button type="button" class="mr-btn mr-btn--danger-outline mr-btn--sm" data-modal-open="mr-deactivate-modal">Deactivate pharmacy listing</button>
          </section>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Notification preferences</h2>
            </div>

            <div class="mr-pharmacy-row">
              <strong>Order alerts</strong>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Order alerts" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
            <div class="mr-pharmacy-row">
              <strong>Substitution responses</strong>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Substitution responses" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
            <div class="mr-pharmacy-row">
              <strong>Delivery exceptions</strong>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Delivery exceptions">
                <span class="mr-switch__track"></span>
              </label>
            </div>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Change password</h2>
            </div>

            <form class="mr-auth-form" data-toast="Password updated.">
              <label class="mr-field">
                <span>Current password</span>
                <div class="mr-field__input">
                  <?= mr_icon('lock--v1', 'mr-field__icon') ?>
                  <input type="password" placeholder="Enter current password">
                </div>
              </label>
              <label class="mr-field">
                <span>New password</span>
                <div class="mr-field__input">
                  <?= mr_icon('lock--v1', 'mr-field__icon') ?>
                  <input type="password" placeholder="Enter new password">
                </div>
              </label>
              <label class="mr-field">
                <span>Confirm new password</span>
                <div class="mr-field__input">
                  <?= mr_icon('lock--v1', 'mr-field__icon') ?>
                  <input type="password" placeholder="Re-enter new password">
                </div>
              </label>
              <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Update password</button>
            </form>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Sign-in and security</h2>
            </div>
            <dl class="mr-modal__list">
              <div><dt>Last signed in</dt><dd>Today, 9:12 AM</dd></div>
              <div><dt>Password last changed</dt><dd>14 Oct 2026</dd></div>
              <div><dt>Email verified</dt><dd>Yes</dd></div>
            </dl>
            <p class="mr-dash-card__lede">If you signed in on a shared computer, sign out there too.</p>
            <a class="mr-btn mr-btn--ghost mr-btn--sm mr-btn--block" href="sign-out.php">Sign out of this device</a>
          </section>

        </div>
      </div>
    
  

  <div class="mr-modal" id="mr-deactivate-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Deactivate pharmacy listing?</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <p class="mr-modal__text">New prescriptions will skip your pharmacy and go to the next-closest one. Orders already in progress are not affected.</p>

      <form class="mr-auth-form mr-modal__form" data-toast="Listing deactivated — reactivate any time from Settings.">
        <label class="mr-auth-terms">
          <input type="checkbox" required>
          <span>I understand new requests will stop reaching my pharmacy.</span>
        </label>

        <div class="mr-modal__actions">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
          <button type="submit" class="mr-btn mr-btn--danger-outline mr-btn--sm">Deactivate</button>
        </div>
      </form>
    </div>
  </div>

  <?php require __DIR__ . '/../partials/modal-support.php'; ?>
