<?php
$title = 'Finalize Order — MedReach';
$bodyClass = 'mr-page mr-page-finalize';
$active = 'orders';
?>
      <header class="mr-dash-header">
        <h1>Finalize your order</h1>

        <div class="mr-dash-header__actions">
          <span class="mr-badge mr-badge--pill mr-badge--case-normal">Prescription RX-1042</span>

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
              <h2>
                <?= mr_icon('delivery', 'mr-heading-icon') ?>
                Fulfillment method
              </h2>
              <span class="mr-badge mr-badge--pill mr-badge--case-normal">2 Items · Split Order</span>
            </div>

            <div class="mr-confirm-methods" data-fulfillment>
              <div class="mr-confirm-method is-selected" data-method="courier" data-fee="200" tabindex="0" role="button" aria-pressed="true">
                <?= mr_icon('delivery') ?>
                <div>
                  <strong>Courier delivery</strong>
                  <small>Usually 45 to 60 minutes, to 12 Galle Road, Colombo 03</small>
                  <small>Delivery fee: LKR 200.00 (farthest pharmacy is 2.4 km away)</small>
                </div>
              </div>
              <div class="mr-confirm-method" data-method="pickup" data-fee="0" tabindex="0" role="button" aria-pressed="false">
                <?= mr_icon('shop') ?>
                <div>
                  <strong>Pharmacy pickup</strong>
                  <small>Ready in 15–30 mins</small>
                  <small>Free — collect from each pharmacy</small>
                </div>
              </div>
            </div>

            <p class="mr-dash-card__lede">Courier delivery consolidates pickup from both pharmacies and delivers everything to your address in one trip.</p>

            <table class="mr-pay-table">
              <caption class="mr-eyebrow">Delivery fee by distance from your address to the farthest pharmacy</caption>
              <thead><tr><th>Distance</th><th class="mr-pay-table__amount">Fee</th></tr></thead>
              <tbody>
                <tr><td><strong>Up to 3 km (your order)</strong></td><td class="mr-pay-table__amount"><strong>LKR 200.00</strong></td></tr>
                <tr><td>3 to 7 km</td><td class="mr-pay-table__amount">LKR 350.00</td></tr>
                <tr><td>Over 7 km</td><td class="mr-pay-table__amount">LKR 500.00</td></tr>
              </tbody>
            </table>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('wallet', 'mr-heading-icon') ?>
                Payment method
              </h2>
            </div>

            <div class="mr-confirm-methods">
              <label class="mr-confirm-method">
                <input type="radio" name="payment" value="card" data-pay-choice="Card" checked>
                <?= mr_icon('bank-card-back-side') ?>
                <div>
                  <strong>Card</strong>
                  <small>Pay now with a debit or credit card</small>
                </div>
              </label>
              <label class="mr-confirm-method">
                <input type="radio" name="payment" value="cash" data-pay-choice="Cash on delivery">
                <?= mr_icon('cash') ?>
                <div>
                  <strong>Cash on delivery</strong>
                  <small>Pay the rider when your order arrives</small>
                </div>
              </label>
            </div>

            <div class="mr-form mr-form__row" data-pay-panel="card">
              <div class="mr-field mr-span-all">
                <label class="mr-field__label" for="mr-card-name">Name on card</label>
                <div class="mr-field__input"><input type="text" id="mr-card-name" autocomplete="cc-name" placeholder="N. Perera"></div>
              </div>
              <div class="mr-field mr-span-all">
                <label class="mr-field__label" for="mr-card-number">Card number</label>
                <div class="mr-field__input"><input type="text" id="mr-card-number" inputmode="numeric" autocomplete="cc-number" placeholder="4242 4242 4242 4242" maxlength="19" pattern="[0-9 ]{13,19}"></div>
              </div>
              <div class="mr-field">
                <label class="mr-field__label" for="mr-card-exp">Expiry</label>
                <div class="mr-field__input"><input type="text" id="mr-card-exp" autocomplete="cc-exp" placeholder="MM/YY" maxlength="5" pattern="(0[1-9]|1[0-2])/[0-9]{2}"></div>
              </div>
              <div class="mr-field">
                <label class="mr-field__label" for="mr-card-cvc">CVC</label>
                <div class="mr-field__input"><input type="text" id="mr-card-cvc" inputmode="numeric" autocomplete="cc-csc" placeholder="123" maxlength="4" pattern="[0-9]{3,4}"></div>
              </div>
              <p class="mr-notice mr-span-all">Demo payment: card details are not sent or stored.</p>
            </div>

            <p class="mr-notice" data-pay-panel="cash" hidden>The rider collects the exact total in cash and marks the order as paid when it is handed over.</p>
          </section>

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>Delivery Instructions (optional)</h2>
            </div>
            <div class="mr-field">
              <label for="mr-delivery-instructions">Notes for the courier</label>
              <textarea id="mr-delivery-instructions" name="delivery_instructions" rows="3" placeholder="e.g., Leave at the front desk, call on arrival"></textarea>
            </div>
          </section>

        </div>

        <div class="mr-dash-col">

          <section class="mr-card mr-dash-card">
            <div class="mr-dash-card__head">
              <h2>
                <?= mr_icon('pill', 'mr-heading-icon') ?>
                Order summary
              </h2>
              <span class="mr-eyebrow">2 Items</span>
            </div>

            <div class="mr-order-lines">
              <div class="mr-order-lines__items">
                <div class="mr-order-lines__row">
                  <span>Lisinopril 10mg <small>Healthguard Pharmacy · Qty 30</small></span>
                  <i class="mr-order-lines__rule"></i>
                  <strong>LKR 1,450.00</strong>
                </div>
                <div class="mr-order-lines__row">
                  <span>Rosuvastatin 10mg <small>GreenCross Pharmacy · Qty 60 · Substitute</small></span>
                  <i class="mr-order-lines__rule"></i>
                  <strong>LKR 2,380.00</strong>
                </div>
              </div>
              <div class="mr-order-lines__summary">
                <div class="mr-order-lines__row">
                  <span>Subtotal</span>
                  <i class="mr-order-lines__rule"></i>
                  <strong>LKR 3,830.00</strong>
                </div>
                <div class="mr-order-lines__row">
                  <span>Delivery fee</span>
                  <i class="mr-order-lines__rule"></i>
                  <strong data-fee-value>LKR 200.00</strong>
                </div>
                <div class="mr-order-lines__row">
                  <span>Payment method</span>
                  <i class="mr-order-lines__rule"></i>
                  <strong data-pay-label>Card</strong>
                </div>
                <div class="mr-order-lines__row mr-order-lines__row--total">
                  <span>Total</span>
                  <i class="mr-order-lines__rule"></i>
                  <strong data-total-value>LKR 4,030.00</strong>
                </div>
              </div>
            </div>

            <a href="order-confirmation.php" class="mr-btn mr-btn--primary mr-btn--block mr-mb">Confirm order</a>
            <p class="mr-dash-card__lede">By confirming, you agree to pay the total using the method you chose.</p>
          </section>

          <section class="mr-card mr-help-card">
            <span class="mr-icon-badge mr-icon-badge--info">
              <?= mr_icon('help') ?>
            </span>
            <div>
              <strong>Need assistance?</strong>
              <p>Contact support about this order.</p>
            </div>
            <button type="button" class="mr-btn mr-btn--ghost mr-btn--sm" data-modal-open="mr-support-modal">Contact support</button>
          </section>

        </div>
      </div>
    
  

  <?php require __DIR__ . '/../partials/modal-support.php'; ?>
