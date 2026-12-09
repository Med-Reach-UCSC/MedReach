<?php
$title = 'Profile — MedReach';
$bodyClass = 'mr-page mr-page-profile';
$active = 'profile';
?>
      <header class="mr-dash-header">
        <div>
          <h1>Profile</h1>
          <p class="mr-eyebrow">Manage your admin account</p>
        </div>
      </header>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card mr-profile-card">
            <div class="mr-profile-card__head">
              <div class="mr-profile-card__identity">
                <?php $initials = 'A'; require __DIR__ . '/../partials/avatar-upload.php'; ?>
                <div>
                  <h2>System Admin</h2>
                  <span class="mr-eyebrow">System administrator</span>
                </div>
              </div>
            </div>

            <form class="mr-auth-form mr-auth-form--grid" data-toast="Profile saved.">
              <label class="mr-field">
                <span>First name</span>
                <div class="mr-field__input">
                  <input type="text" value="Admin" required>
                </div>
              </label>
              <label class="mr-field">
                <span>Last name</span>
                <div class="mr-field__input">
                  <input type="text" value="MedReach" required>
                </div>
              </label>
              <label class="mr-field">
                <span>Email address</span>
                <div class="mr-field__input">
                  <?= mr_icon('lock--v1', 'mr-field__icon') ?>
                  <input type="email" value="admin@medreach.test" readonly>
                </div>
              </label>
              <label class="mr-field">
                <span>Phone number</span>
                <div class="mr-field__input">
                  <?= mr_icon('phone', 'mr-field__icon') ?>
                  <input type="tel" value="+94 11 234 5678" required>
                </div>
              </label>

              <div class="mr-modal__actions mr-field--span2">
                <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Save changes</button>
              </div>
            </form>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Recent admin actions</h2>
              <span class="mr-eyebrow">Your account</span>
            </div>
            <dl class="mr-modal__list">
              <div><dt>Approved Apex Care Pharmacy</dt><dd>16 Nov, 9:12 AM</dd></div>
              <div><dt>Hid a rating on #ORD-9810</dt><dd>15 Nov, 4:40 PM</dd></div>
              <div><dt>Resolved ticket T-1039</dt><dd>15 Nov, 11:05 AM</dd></div>
            </dl>
          </section>

        </div>

        <div class="mr-dash-col">
          <?php require __DIR__ . '/../partials/change-password.php'; ?>


          <section class="mr-card mr-dash-card">
            <h2>Keep this account safe</h2>
            <ul class="mr-auth-features">
              <li><?= mr_icon('checkmark') ?> Use a password you don't use anywhere else</li>
              <li><?= mr_icon('checkmark') ?> Sign out on shared computers</li>
              <li><?= mr_icon('checkmark') ?> Admins can see patient details, so never share this login</li>
            </ul>
          </section>
        </div>
      </div>
    
  
