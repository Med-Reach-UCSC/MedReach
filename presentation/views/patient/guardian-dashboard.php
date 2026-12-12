<?php
$title = 'Family — MedReach';
$active = 'family';
?>
      <header class="mr-dash-header">
        <div>
          <h1>Welcome back, <?= htmlspecialchars($_SESSION['name'] ?? '') ?></h1>
          <p class="mr-eyebrow">Managing 2 family members</p>
        </div>

        <div class="mr-dash-header__actions">
          <label class="mr-roster-filter">
            <?= mr_icon('filter') ?>
            <select data-row-filter="mr-guardian-table" aria-label="Filter by patient">
              <option value="">All patients</option>
              <option value="amma">Amma</option>
              <option value="seeya">Seeya</option>
            </select>
          </label>
          <a class="mr-btn mr-btn--primary mr-btn--sm" href="patient-order.php">New order</a>

          <a class="mr-notif-btn mr-notif-btn--header" href="notifications.php" aria-label="Notifications">
            <?= mr_icon('appointment-reminders') ?>
            <span class="mr-notif-btn__dot" aria-hidden="true"></span>
          </a>
        </div>
      </header>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Active orders</h2>
              <span class="mr-badge mr-badge--info">3 active</span>
            </div>

            <div class="mr-pay-table-wrap">
              <table class="mr-pay-table" id="mr-guardian-table">
                <thead>
                  <tr>
                    <th>Patient</th>
                    <th>Order</th>
                    <th>Prescription</th>
                    <th class="mr-pay-table__amount">Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr data-filter-value="amma">
                    <td>
                      <div class="mr-inline">
                        <span class="mr-avatar">A</span>
                        <strong>Amma</strong>
                      </div>
                    </td>
                    <td class="mr-eyebrow"><a class="mr-link" href="track-order-status.php">#ORD-8924</a></td>
                    <td>
                      Lisinopril 10mg<br>
                      <span class="mr-eyebrow">90-day supply</span>
                    </td>
                    <td class="mr-pay-table__amount">
                      <span class="mr-badge mr-badge--accent mr-badge--case-normal">Out for delivery</span>
                    </td>
                  </tr>
                  <tr data-filter-value="seeya">
                    <td>
                      <div class="mr-inline">
                        <span class="mr-avatar">S</span>
                        <strong>Seeya</strong>
                      </div>
                    </td>
                    <td class="mr-eyebrow"><a class="mr-link" href="track-order-status.php">#ORD-8931</a></td>
                    <td>
                      Salbutamol Inhaler<br>
                      <span class="mr-eyebrow">Refill 2 of 3</span>
                    </td>
                    <td class="mr-pay-table__amount">
                      <span class="mr-badge mr-badge--success mr-badge--case-normal">Ready for pickup</span>
                    </td>
                  </tr>
                  <tr data-filter-value="amma">
                    <td>
                      <div class="mr-inline">
                        <span class="mr-avatar">A</span>
                        <strong>Amma</strong>
                      </div>
                    </td>
                    <td class="mr-eyebrow"><a class="mr-link" href="track-order-status.php">#ORD-8925</a></td>
                    <td>
                      Atorvastatin 20mg<br>
                      <span class="mr-eyebrow">Awaiting pharmacy</span>
                    </td>
                    <td class="mr-pay-table__amount">
                      <span class="mr-badge mr-badge--pill mr-badge--case-normal">Processing</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <p class="mr-card-foot">
              <a class="mr-link mr-link--strong" href="order-history.php">View full history</a>
            </p>
          </section>

          <div class="mr-guardian-grid-2">
            <section class="mr-card mr-help-card mr-help-card--alert">
              <span class="mr-icon-badge mr-icon-badge--danger">
                <?= mr_icon('error') ?>
              </span>
              <div>
                <strong>Action required</strong>
                <p>Seeya's inhaler prescription expired on 2 Nov 2026. Upload a new one to order the next refill.</p>
                <a class="mr-btn mr-btn--ghost mr-btn--sm" href="patient-order.php">Upload new prescription</a>
              </div>
            </section>

            <section class="mr-card mr-dash-card">
              <div class="mr-dash-card__head">
              <h2>This month</h2>
                </div>
                <dl class="mr-modal__list">
                <div><dt>Orders placed</dt><dd>3</dd></div>
                <div><dt>Spent</dt><dd>LKR 6,420</dd></div>
                <div><dt>Waiting for a pharmacy</dt><dd>1</dd></div>
                </dl>
                </section>
          </div>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Family members</h2>
              <a href="manage-patients.php">Manage</a>
            </div>

            <div class="mr-pharmacy-row">
              <span class="mr-user-cell">
                <span class="mr-avatar">A</span>
                <span>
                  <strong>Amma</strong>
                  <span class="mr-eyebrow">2 active orders</span>
                </span>
              </span>
            <a class="mr-link" href="order-history.php">History</a>
            </div>
            <div class="mr-pharmacy-row">
              <span class="mr-user-cell">
                <span class="mr-avatar">S</span>
                <span>
                  <strong>Seeya</strong>
                  <span class="mr-eyebrow">Prescription expired</span>
                </span>
              </span>
            <a class="mr-link" href="order-history.php">History</a>
            </div>
          </section>

          <?php $mr_refills = [
            ['date' => date('Y-m-d', strtotime('+5 days')), 'name' => 'Lisinopril 10mg', 'for' => 'Amma', 'pharmacy' => 'CityHealth Pharmacy', 'order' => 'ORD-7380', 'qty' => 30, 'per_day' => 1],
            ['date' => date('Y-m-d', strtotime('+11 days')), 'name' => 'Salbutamol inhaler', 'for' => 'Seeya', 'pharmacy' => 'Union Chemists', 'order' => 'ORD-7351', 'qty' => 200, 'per_day' => 4],
          ]; require __DIR__ . '/../partials/refill-calendar.php'; ?>

        </div>
      </div>
    
  
