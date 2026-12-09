<?php
$title = 'Profile & Settings — MedReach';
$bodyClass = 'mr-page mr-page-profile';
$active = 'profile';
?>
      <header class="mr-dash-header">
        <h1>Profile &amp; Settings</h1>

        <div class="mr-dash-header__actions">
          <button type="button" class="mr-btn mr-btn--primary mr-btn--sm" data-modal-open="mr-edit-profile-modal">
            <?= mr_icon('edit') ?>
            Edit details
          </button>

          <a class="mr-notif-btn mr-notif-btn--header" href="notifications.php" aria-label="Notifications">
            <?= mr_icon('appointment-reminders') ?>
            <span class="mr-notif-btn__dot" aria-hidden="true"></span>
          </a>
        </div>
      </header>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card mr-profile-card">
            <div class="mr-profile-card__head">
              <div class="mr-profile-card__identity">
                <?php $initials = 'NP'; require __DIR__ . '/../partials/avatar-upload.php'; ?>
                <div>
                  <h2>Nimal Perera</h2>
                  <span class="mr-eyebrow">Patient ID: <span class="mr-eyebrow--mono">#PT-88421</span></span>
                </div>
              </div>
              <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-open="mr-edit-profile-modal">
                <?= mr_icon('edit') ?>
                Edit details
              </button>
            </div>

            <div class="mr-profile-details">
              <div class="mr-profile-details__item">
                <span class="mr-eyebrow">First name</span>
                <strong>Nimal</strong>
              </div>
              <div class="mr-profile-details__item">
                <span class="mr-eyebrow">Last name</span>
                <strong>Perera</strong>
              </div>
              <div class="mr-profile-details__item">
                <span class="mr-eyebrow">Email address</span>
                <strong>nimal.perera@example.com</strong>
              </div>
              <div class="mr-profile-details__item">
                <span class="mr-eyebrow">Phone number</span>
                <strong>+94 77 123 4567</strong>
              </div>
              <div class="mr-profile-details__item">
                <span class="mr-eyebrow">Date of Birth</span>
                <strong>14 Mar 1988</strong>
              </div>
              <div class="mr-profile-details__item mr-profile-details__item--span2">
                <span class="mr-eyebrow">Shipping address</span>
                <strong>142 Galle Road, Colombo 03</strong>
              </div>
            </div>
          </section>

          <div class="mr-card-pair">
          <div class="mr-dash-col">
          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Notification preferences</h2>
            </div>

            <div class="mr-pharmacy-row">
              <strong>Order updates</strong>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Order updates" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
            <div class="mr-pharmacy-row">
              <strong>Substitution alerts</strong>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Substitution alerts" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
            <div class="mr-pharmacy-row">
              <strong>Delivery updates</strong>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Delivery updates" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
          </section>

          <section class="mr-card mr-dash-card mr-danger-card">
            <h2>Danger zone</h2>
            <p>Once you deactivate your account, you will lose access to your order history and saved details.</p>
            <button type="button" class="mr-btn mr-btn--danger-outline mr-btn--sm" data-modal-open="mr-deactivate-modal">Deactivate account</button>
          </section>
          </div>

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
          </div>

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

        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Default payment method</h2>
            </div>
            <p class="mr-dash-card__lede">Pre-selected when you confirm an order. You can still change it at checkout.</p>

            <div class="mr-auth-tabs mr-pref-toggle">
              <button type="button" class="mr-auth-tabs__btn is-active" data-pref-toggle="cash">Cash on delivery</button>
              <button type="button" class="mr-auth-tabs__btn" data-pref-toggle="card">Card</button>
            </div>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Managed profiles</h2>
            </div>

            <div class="mr-pharmacy-row">
              <div>
                <strong>Amma</strong>
                <span class="mr-eyebrow">Mother · Age 72</span>
              </div>
              <a href="manage-patients.php" class="mr-btn mr-btn--ghost mr-btn--sm">View</a>
            </div>
            <div class="mr-pharmacy-row">
              <div>
                <strong>Seeya</strong>
                <span class="mr-eyebrow">Grandfather · Age 80</span>
              </div>
              <a href="manage-patients.php" class="mr-btn mr-btn--ghost mr-btn--sm">View</a>
            </div>
            <a href="manage-patients.php" class="mr-btn mr-btn--light mr-btn--sm mr-btn--block">+ Add Dependent</a>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>My guardian</h2>
            </div>
            <p class="mr-dash-card__lede">Let a family member with their own MedReach account place and track orders for you.</p>
            <button type="button" class="mr-btn mr-btn--light mr-btn--sm mr-btn--block" data-modal-open="mr-assign-guardian-modal">Assign a guardian</button>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Default fulfillment method</h2>
            </div>
            <p class="mr-dash-card__lede">Used to pre-select your preferred option when a new order is ready to confirm.</p>

            <div class="mr-auth-tabs mr-pref-toggle">
              <button type="button" class="mr-auth-tabs__btn is-active" data-pref-toggle="courier">Courier delivery</button>
              <button type="button" class="mr-auth-tabs__btn" data-pref-toggle="pickup">Pharmacy pickup</button>
            </div>
          </section>


        </div>
      </div>

    
  

  <div class="mr-modal" id="mr-edit-profile-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Edit profile details</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <form class="mr-auth-form mr-auth-form--grid mr-modal__form" data-toast="Profile updated.">
        <label class="mr-field">
          <span>First name</span>
          <div class="mr-field__input">
            <input type="text" value="Nimal">
          </div>
        </label>
        <label class="mr-field">
          <span>Last name</span>
          <div class="mr-field__input">
            <input type="text" value="Perera">
          </div>
        </label>
        <label class="mr-field mr-field--span2">
          <span>Email address</span>
          <div class="mr-field__input">
            <?= mr_icon('mail', 'mr-field__icon') ?>
            <input type="email" value="nimal.perera@example.com">
          </div>
        </label>
        <label class="mr-field mr-field--span2">
          <span>Phone number</span>
          <div class="mr-field__input">
            <?= mr_icon('phone', 'mr-field__icon') ?>
            <input type="tel" value="+94 77 123 4567">
          </div>
        </label>
        <label class="mr-field mr-field--span2">
          <span>Date of Birth</span>
          <div class="mr-field__input">
            <?= mr_icon('calendar--v1', 'mr-field__icon') ?>
            <input type="date" value="1988-03-14">
          </div>
        </label>
        <label class="mr-field mr-field--span2">
          <span>Shipping address</span>
          <textarea rows="2">142 Galle Road, Colombo 03</textarea>
        </label>

        <div class="mr-modal__actions mr-field--span2">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
          <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Save changes</button>
        </div>
      </form>
    </div>
  </div>

  <div class="mr-modal" id="mr-assign-guardian-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Assign a guardian</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <p class="mr-modal__text">Enter the email your guardian signed up with. They'll get a request to accept before they can manage your orders.</p>

      <form class="mr-auth-form mr-modal__form" data-toast="Request sent — your guardian needs to accept it.">
        <label class="mr-field">
          <span>Guardian's email</span>
          <div class="mr-field__input">
            <input type="email" placeholder="e.g. kamal@example.com" required>
          </div>
        </label>
        <label class="mr-field">
          <span>Relationship</span>
          <div class="mr-field__input">
            <select required>
              <option value="" disabled selected>Select…</option>
              <option>Son</option>
              <option>Daughter</option>
              <option>Spouse</option>
              <option>Other</option>
            </select>
          </div>
        </label>

        <div class="mr-modal__actions">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
          <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Send request</button>
        </div>
      </form>
    </div>
  </div>

  <div class="mr-modal" id="mr-deactivate-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Deactivate account?</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <p class="mr-modal__text">You'll be signed out and lose access to your order history and saved details. Orders that are still active must be delivered or cancelled first.</p>

      <form class="mr-auth-form mr-modal__form" data-toast="Deactivation request received.">
        <label class="mr-auth-terms">
          <input type="checkbox" required>
          <span>I understand this can't be undone from the app.</span>
        </label>

        <div class="mr-modal__actions">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
          <button type="submit" class="mr-btn mr-btn--danger-outline mr-btn--sm">Deactivate</button>
        </div>
      </form>
    </div>
  </div>
