<?php
$title = 'Ratings — MedReach';
$active = 'ratings';

$mr_star = fn (int $n) => '<span class="mr-stars" role="img" aria-label="' . $n . ' out of 5">'
  . str_repeat(mr_icon('star', 'is-on'), $n)
  . str_repeat(mr_icon('star'), 5 - $n)
  . '</span>';
?>
      <header class="mr-dash-header">
        <h1>Ratings</h1>

        <div class="mr-dash-header__actions">
          <div class="mr-dash-stats">
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value">4.6</strong>
              <span>Network average</span>
            </div>
            <div class="mr-dash-stat">
              <strong class="mr-dash-stat__value mr-dash-stat__value--pending">1</strong>
              <span>Hidden</span>
            </div>
          </div>
        </div>
      </header>

      <div class="mr-dash-content">
        <div class="mr-dash-col">

      <section class="mr-card mr-dash-card">
        <div class="mr-dash-card__head">
          <h2>Recent ratings</h2>
          <label class="mr-roster-filter">
            <?= mr_icon('filter') ?>
            <select data-row-filter="mr-rating-table" aria-label="Filter by visibility">
              <option value="">All ratings</option>
              <option value="visible">Visible</option>
              <option value="hidden">Hidden</option>
            </select>
          </label>
        </div>

        <div class="mr-pay-table-wrap">
          <table class="mr-pay-table" id="mr-rating-table">
            <thead>
              <tr>
                <th>Pharmacy</th>
                <th>Patient</th>
                <th>Stars</th>
                <th>Comment</th>
                <th>Status</th>
                <th class="mr-pay-table__amount">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr data-filter-value="visible">
                <td>
                  <span class="mr-eyebrow">#ORD-9921</span>
                  <strong>CityHealth Pharmacy</strong>
                </td>
                <td>Nimal Perera</td>
                <td><?= $mr_star(5) ?></td>
                <td>Ready within the hour, the substitute was explained clearly.</td>
                <td><span class="mr-badge mr-badge--success"><span class="mr-badge__dot"></span>Visible</span></td>
                <td class="mr-pay-table__amount">
                  <button type="button" class="mr-table-menu-btn" aria-label="Actions for rating on #ORD-9921">
                    <?= mr_icon('more') ?>
                  </button>
                  <div class="mr-row-menu" hidden>
                    <button type="button" data-modal-open="mr-rating-hide-modal" data-subject="rating on #ORD-9921">Hide</button>
                    <button type="button" class="mr-row-menu__danger" data-modal-open="mr-rating-delete-modal" data-subject="rating on #ORD-9921">Delete</button>
                  </div>
                </td>
              </tr>
              <tr data-filter-value="visible">
                <td>
                  <span class="mr-eyebrow">#ORD-9874</span>
                  <strong>Osu Sala</strong>
                </td>
                <td>Sunethra Fernando</td>
                <td><?= $mr_star(3) ?></td>
                <td>Took two tries to get the right strength.</td>
                <td><span class="mr-badge mr-badge--success"><span class="mr-badge__dot"></span>Visible</span></td>
                <td class="mr-pay-table__amount">
                  <button type="button" class="mr-table-menu-btn" aria-label="Actions for rating on #ORD-9874">
                    <?= mr_icon('more') ?>
                  </button>
                  <div class="mr-row-menu" hidden>
                    <button type="button" data-modal-open="mr-rating-hide-modal" data-subject="rating on #ORD-9874">Hide</button>
                    <button type="button" class="mr-row-menu__danger" data-modal-open="mr-rating-delete-modal" data-subject="rating on #ORD-9874">Delete</button>
                  </div>
                </td>
              </tr>
              <tr data-filter-value="hidden">
                <td>
                  <span class="mr-eyebrow">#ORD-9810</span>
                  <strong>Union Chemists</strong>
                </td>
                <td>Ruwan Silva</td>
                <td><?= $mr_star(1) ?></td>
                <td>Contains a staff member's phone number.</td>
                <td><span class="mr-badge mr-badge--pill mr-badge--case-normal"><span class="mr-badge__dot"></span>Hidden</span></td>
                <td class="mr-pay-table__amount">
                  <button type="button" class="mr-table-menu-btn" aria-label="Actions for rating on #ORD-9810">
                    <?= mr_icon('more') ?>
                  </button>
                  <div class="mr-row-menu" hidden>
                    <button type="button" data-toast="Rating visible again — pharmacy average updated.">Show again</button>
                    <button type="button" class="mr-row-menu__danger" data-modal-open="mr-rating-delete-modal" data-subject="rating on #ORD-9810">Delete</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

          <section class="mr-card mr-dash-card">
            <h2>When to hide a rating</h2>
            <ul class="mr-auth-features">
              <li><?= mr_icon('checkmark') ?> It shares a phone number, address or other personal detail</li>
              <li><?= mr_icon('checkmark') ?> It names a medicine together with a patient's condition</li>
              <li><?= mr_icon('checkmark') ?> It is abusive or about a different order</li>
            </ul>
            <p class="mr-muted">Low scores alone are not a reason to hide a rating.</p>
          </section>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-med-stats">
            <h2>Rating breakdown</h2>
            <?php foreach ([[5, 74, 74], [4, 18, 18], [3, 4, 4], [2, 2, 2], [1, 2, 2]] as [$mr_n, $mr_count, $mr_pct]): ?>
            <div class="mr-med-stats__row">
              <div class="mr-med-stats__label">
                <?= $mr_star($mr_n) ?>
                <strong><?= $mr_count ?> ratings</strong>
              </div>
              <div class="mr-med-stats__bar"><div class="mr-med-stats__fill" style="width: <?= $mr_pct ?>%;"></div></div>
            </div>
            <?php endforeach; ?>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Top rated this month</h2>
            </div>
            <dl class="mr-modal__list">
              <div><dt>CityHealth Pharmacy</dt><dd>4.9 &middot; 38 ratings</dd></div>
              <div><dt>Union Chemists</dt><dd>4.7 &middot; 21 ratings</dd></div>
              <div><dt>Osu Sala</dt><dd>4.5 &middot; 33 ratings</dd></div>
            </dl>
          </section>


        </div>
      </div>
    
  

  <div class="mr-modal" id="mr-rating-hide-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Hide <span data-subject-slot="rating"></span>?</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <p class="mr-modal__text">Hidden ratings drop out of the pharmacy's average and patients stop seeing them. You can show it again later.</p>

      <form class="mr-auth-form mr-modal__form" data-toast="Rating hidden — pharmacy average updated.">
        <label class="mr-field">
          <span>Reason</span>
          <textarea rows="2" placeholder="Kept in the audit log…" required></textarea>
        </label>

        <div class="mr-modal__actions">
          <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
          <button type="submit" class="mr-btn mr-btn--primary mr-btn--sm">Hide</button>
        </div>
      </form>
    </div>
  </div>

  <div class="mr-modal" id="mr-rating-delete-modal">
    <div class="mr-modal__backdrop" data-modal-close></div>
    <div class="mr-modal__card mr-card">
      <div class="mr-modal__head">
        <h2>Delete <span data-subject-slot="rating"></span>?</h2>
        <button type="button" class="mr-modal__close" data-modal-close aria-label="Close">
          <?= mr_icon('multiply') ?>
        </button>
      </div>

      <p class="mr-modal__text">The rating is removed for good and the patient can rate this order again.</p>

      <div class="mr-modal__actions">
        <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-close>Cancel</button>
        <button type="button" class="mr-btn mr-btn--danger-outline mr-btn--sm" data-modal-close data-toast="Rating deleted.">Delete</button>
      </div>
    </div>
  </div>
