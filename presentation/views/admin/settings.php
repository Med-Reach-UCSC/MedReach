<?php
$title = 'System Settings — MedReach';
$bodyClass = 'mr-page mr-page-settings';
$charts = true;
$active = 'settings';
?>
      <header class="mr-dash-header">
        <div>
          <h1>System settings</h1>
          <p class="mr-eyebrow">Configure prescription routing and system preferences</p>
        </div>

        <div class="mr-dash-header__actions">
          <label class="mr-pharm-search">
            <?= mr_icon('search') ?>
            <input type="search" id="mr-settings-search" placeholder="Search settings…" aria-label="Search settings">
          </label>

          <button type="submit" form="mr-settings-form" class="mr-btn mr-btn--primary mr-btn--sm">
            <?= mr_icon('save', 'mr-heading-icon') ?>
            Save changes
          </button>
        </div>
      </header>

      <form id="mr-settings-form" class="mr-dash-content" data-toast="Settings saved.">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head mr-dash-card__head--top">
              <div>
                <h2 class="mr-inline">
                  <span class="mr-icon-badge mr-icon-badge--info">
                    <?= mr_icon('broadcasting') ?>
                  </span>
                  Broadcast routing engine
                </h2>
                <span class="mr-eyebrow">Search radius and forwarding limits for each prescription item</span>
              </div>
              <span class="mr-badge mr-badge--success mr-badge--case-normal">
                <span class="mr-badge__dot"></span>
                Active
              </span>
            </div>

            <div class="mr-inline mr-inline--wrap">
              <div>
                <span class="mr-field__caption">Base radius (km)</span>
                <div class="mr-stepper" data-step="1">
                  <button type="button" class="mr-stepper__btn" data-stepper-action="dec" aria-label="Decrease base radius">
                    <?= mr_icon('minus') ?>
                  </button>
                  <span class="mr-stepper__value">45</span>
                  <button type="button" class="mr-stepper__btn" data-stepper-action="inc" aria-label="Increase base radius">
                    <?= mr_icon('plus') ?>
                  </button>
                </div>
              </div>

              <div>
                <span class="mr-field__caption">Max forwards per item</span>
                <div class="mr-stepper" data-step="1">
                  <button type="button" class="mr-stepper__btn" data-stepper-action="dec" aria-label="Decrease max forwards">
                    <?= mr_icon('minus') ?>
                  </button>
                  <span class="mr-stepper__value">5</span>
                  <button type="button" class="mr-stepper__btn" data-stepper-action="inc" aria-label="Increase max forwards">
                    <?= mr_icon('plus') ?>
                  </button>
                </div>
              </div>
            </div>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2 class="mr-inline">
                <span class="mr-icon-badge mr-icon-badge--info">
                  <?= mr_icon('speed') ?>
                </span>
                Routing behaviour
              </h2>
            </div>

            <div class="mr-pharmacy-row">
              <div>
                <strong>Auto-forward on timeout</strong>
                <span class="mr-pharmacy-row__muted">Send an item to the next-closest pharmacy when no one responds</span>
              </div>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Auto-forward on timeout" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
            <div class="mr-pharmacy-row">
              <div>
                <strong>Split multi-item prescriptions</strong>
                <span class="mr-pharmacy-row__muted">Route each item to its own nearest pharmacy</span>
              </div>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Split multi-item prescriptions" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2 class="mr-inline">
                <span class="mr-icon-badge mr-icon-badge--accent">
                  <?= mr_icon('high-priority') ?>
                </span>
                Alert preferences
              </h2>
            </div>

            <div class="mr-pharmacy-row">
              <div>
                <strong>Critical system errors</strong>
                <span class="mr-pharmacy-row__muted">Email straight away</span>
              </div>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Critical system errors" checked>
                <span class="mr-switch__track"></span>
              </label>
            </div>
            <div class="mr-pharmacy-row">
              <div>
                <strong>Provider status updates</strong>
                <span class="mr-pharmacy-row__muted">Daily digest email</span>
              </div>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Provider status updates">
                <span class="mr-switch__track"></span>
              </label>
            </div>
            <div class="mr-pharmacy-row">
              <div>
                <strong>Unfilled prescription alerts</strong>
                <span class="mr-pharmacy-row__muted">When an item runs out of pharmacies to try</span>
              </div>
              <label class="mr-switch">
                <input type="checkbox" aria-label="Unfilled prescription alerts">
                <span class="mr-switch__track"></span>
              </label>
            </div>
          </section>

          <section class="mr-card mr-dash-card mr-span-2">
            <div class="mr-dash-card__head mr-dash-card__head--top">
              <div>
                <h2 class="mr-inline">
                  <span class="mr-icon-badge mr-icon-badge--info">
                    <?= mr_icon('route') ?>
                  </span>
                  Global routing parameters
                </h2>
                <span class="mr-eyebrow">Limits applied when broadcasting new prescriptions</span>
              </div>
            </div>

            <div class="mr-gauges">
              <div class="mr-gauge">
                <div class="mr-spend-ring">
                  <canvas id="mr-radius-gauge-chart" role="img" aria-label="Max dispatch radius: 45 km"></canvas>
                  <div class="mr-spend-ring__inner">
                    <span>Radius</span>
                    <strong>45 km</strong>
                  </div>
                </div>
                <label class="mr-field__caption" for="mr-radius-slider">Max dispatch radius</label>
                <input type="range" id="mr-radius-slider" class="mr-range" min="0" max="100" value="45">
              </div>

              <div class="mr-gauge">
                <div class="mr-spend-ring">
                  <canvas id="mr-timeout-gauge-chart" role="img" aria-label="Response timeout: 120 seconds"></canvas>
                  <div class="mr-spend-ring__inner">
                    <span>Timeout</span>
                    <strong>120s</strong>
                  </div>
                </div>
                <label class="mr-field__caption" for="mr-timeout-slider">Response timeout</label>
                <input type="range" id="mr-timeout-slider" class="mr-range" min="0" max="180" value="120">
              </div>
            </div>
          </section>

          <section class="mr-card mr-courier-card">
            <h2 class="mr-inline">
              <?= mr_icon('clipboard', 'mr-heading-icon') ?>
              System manifest
            </h2>
            <p class="mr-courier-card__note">Current configuration</p>

            <div class="mr-manifest">
              <div class="mr-manifest__row">
                <span>Routing</span>
                <span class="mr-manifest__leader"></span>
                <strong>Per item</strong>
              </div>
              <div class="mr-manifest__row">
                <span>Forward on timeout</span>
                <span class="mr-manifest__leader"></span>
                <strong>On</strong>
              </div>
              <div class="mr-manifest__row">
                <span>Max forwards</span>
                <span class="mr-manifest__leader"></span>
                <strong>5</strong>
              </div>
              <div class="mr-manifest__row">
                <span>Payments</span>
                <span class="mr-manifest__leader"></span>
                <strong>Card or cash on delivery</strong>
              </div>
            </div>

            <button type="submit" form="mr-settings-form" class="mr-btn mr-btn--light mr-btn--block">Apply changes</button>
          </section>

          <section class="mr-card mr-dash-card mr-span-2">
            <div class="mr-dash-card__head">
              <h2 class="mr-inline">
                <span class="mr-icon-badge mr-icon-badge--info">
                  <?= mr_icon('route') ?>
                </span>
                Location lookup
              </h2>
              <span class="mr-badge mr-badge--pill mr-badge--case-normal">OpenStreetMap</span>
            </div>
            <p class="mr-dash-card__lede">Patient and pharmacy addresses are turned into map coordinates once, when they are saved. Distances are worked out from those coordinates, so no map is shown and no live location is used.</p>

            <div class="mr-auth-form mr-auth-form--grid">
              <label class="mr-field">
                <span>Search limited to</span>
                <div class="mr-field__input">
                  <select>
                    <option selected>Sri Lanka only</option>
                    <option>Western Province only</option>
                  </select>
                </div>
              </label>
              <label class="mr-field">
                <span>Distance measured as</span>
                <div class="mr-field__input">
                  <select>
                    <option selected>Straight-line distance</option>
                  </select>
                </div>
              </label>
              <label class="mr-field mr-field--span2">
                <span>If an address can't be found</span>
                <div class="mr-field__input">
                  <select>
                    <option selected>Ask the user to check the address</option>
                    <option>Use the city centre</option>
                  </select>
                </div>
              </label>
            </div>
          </section>

          <section class="mr-card mr-courier-card">
            <h2 class="mr-inline">
              <?= mr_icon('flow-chart', 'mr-heading-icon') ?>
              Routing summary
            </h2>
            <p class="mr-courier-card__note">Applies to new requests</p>

            <div class="mr-manifest">
              <div class="mr-manifest__row">
                <span>Order</span>
                <span class="mr-manifest__leader"></span>
                <strong>Nearest first</strong>
              </div>
              <div class="mr-manifest__row">
                <span>Base radius</span>
                <span class="mr-manifest__leader"></span>
                <strong>45 km</strong>
              </div>
              <div class="mr-manifest__row">
                <span>Timeout</span>
                <span class="mr-manifest__leader"></span>
                <strong>120s</strong>
              </div>
              <div class="mr-manifest__row">
                <span>On decline</span>
                <span class="mr-manifest__leader"></span>
                <strong>Next-closest</strong>
              </div>
              <div class="mr-manifest__row">
                <span>Split items</span>
                <span class="mr-manifest__leader"></span>
                <strong>Yes</strong>
              </div>
            </div>

            <p class="mr-courier-card__note">
              Changes apply to new prescription requests only. Orders already in progress keep their current routing.
            </p>

            <button type="submit" form="mr-settings-form" class="mr-btn mr-btn--light mr-btn--block">Apply changes</button>
          </section>

      </form>
    
  
