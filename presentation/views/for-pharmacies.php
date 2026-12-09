<?php
$title = 'For pharmacies — MedReach';
$site = true;
$mr_img = 'presentation/assets/images/scenes/';
?>
<section class="mr-hero mr-pattern">
  <div class="mr-container mr-split">
    <div class="mr-stack mr-stack--lg">
      <h1 class="mr-display mr-h-xl">Requests from patients nearby, <em>priced</em> by you</h1>
      <p class="mr-lead">MedReach sends each prescription item to the closest licensed pharmacy that stocks it. You see the prescription, decide, and send a price. No calls back to the patient to read the slip.</p>
      <div class="mr-hero__actions">
        <a class="mr-btn mr-btn--brand" href="sign-up.php">Register your pharmacy</a>
        <a class="mr-btn" href="sign-in.php">Pharmacist sign in</a>
      </div>
    </div>
    <div class="mr-photo mr-photo--tall"><img src="<?= $mr_img ?>pharmacist-shelves-3d.webp" alt="An illustrated pharmacist checking medicine boxes against a list" width="1600" height="1200" fetchpriority="high"></div>
  </div>
</section>

<section class="mr-section mr-section--sunken" id="licence">
  <div class="mr-container mr-split mr-split--top">
    <div class="mr-section__head">
      <h2 class="mr-display mr-h-lg">What the law asks, and what we check</h2>
      <p class="mr-lead">MedReach only routes prescriptions to pharmacies that hold a valid NMRA retail licence.</p>
    </div>
    <div class="mr-stack">
      <div class="mr-card">
        <h3 class="mr-card__title">NMRA Act No. 5 of 2015, section 119</h3>
        <p class="mr-sub">No person may carry on a pharmacy without a licence from the National Medicines Regulatory Authority.</p>
      </div>
      <div class="mr-card">
        <h3 class="mr-card__title">Section 120</h3>
        <p class="mr-sub">The licence holder must employ at least one pharmacist responsible for medicines. Dispensing is done by the pharmacist, or an apprentice under their direct supervision, and the buyer is told the cost before the sale.</p>
      </div>
      <div class="mr-card">
        <h3 class="mr-card__title">Home delivery</h3>
        <p class="mr-sub">NMRA's draft guideline of March 2025 treats home delivery as a value-added service of licensed retail pharmacies. MedReach riders carry orders that a licensed pharmacy has already dispensed.</p>
      </div>
      <p class="mr-muted mr-small">Check the current register and guidelines at <a href="https://www.nmra.gov.lk/pages/pharmacy" target="_blank" rel="noopener">nmra.gov.lk</a>.</p>
    </div>
  </div>
</section>

<section class="mr-section">
  <div class="mr-container">
    <div class="mr-section__head">
      <h2 class="mr-display mr-h-lg">How a pharmacy joins</h2>
      <p class="mr-lead">One form, then an admin check.</p>
    </div>
    <ol class="mr-steps">
      <li><h3>Register</h3><p>Sign up as a pharmacist with the pharmacy name, address, opening hours and NMRA licence number.</p></li>
      <li><h3>Licence check</h3><p>A MedReach admin compares the licence number with the NMRA register and approves the account.</p></li>
      <li><h3>Receive requests</h3><p>Prescriptions from patients nearby appear in your queue with the image, notes and a reply window.</p></li>
      <li><h3>Quote and prepare</h3><p>Send a price, suggest a substitute if a brand is out, and mark the order ready for the rider.</p></li>
    </ol>
  </div>
</section>

<section class="mr-section mr-section--sunken">
  <div class="mr-container mr-split">
    <div class="mr-photo mr-photo--wide"><img src="<?= $mr_img ?>hero-counter.webp" alt="A pharmacy counter with a paper bag and blister packs" loading="lazy" width="1600" height="900"></div>
    <div class="mr-stack mr-stack--lg">
      <h2 class="mr-display mr-h-lg">What you see in the pharmacy portal</h2>
      <ul class="mr-checks mr-checks--stack">
        <li><?= mr_icon('checkmark') ?>An incoming queue with search and filters by status</li>
        <li><?= mr_icon('checkmark') ?>The prescription image with zoom and rotate</li>
        <li><?= mr_icon('checkmark') ?>A quote form that adds up the total as you type</li>
        <li><?= mr_icon('checkmark') ?>Substitution requests the patient must approve</li>
        <li><?= mr_icon('checkmark') ?>Earnings by week and month</li>
      </ul>
    </div>
  </div>
</section>

<section class="mr-section">
  <div class="mr-container">
    <div class="mr-cta">
      <div class="mr-stack mr-stack--sm">
        <h2 class="mr-display mr-h-lg">Ready to receive requests?</h2>
        <p class="mr-lead">Have your NMRA licence number to hand when you register.</p>
      </div>
      <a class="mr-btn" href="sign-up.php">Register your pharmacy</a>
    </div>
  </div>
</section>
