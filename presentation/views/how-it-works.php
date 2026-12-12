<?php
$title = 'How it works — MedReach';
$site = true;
$mr_img = 'presentation/assets/images/scenes/';
?>
<section class="mr-hero mr-pattern">
  <div class="mr-container mr-split">
    <div class="mr-stack mr-stack--lg">
      <h1 class="mr-display mr-h-xl">From a paper slip to your door</h1>
      <p class="mr-lead">You send the prescription once. MedReach asks nearby pharmacies for you, shows you each price, and keeps you posted until the order arrives.</p>
      <div class="mr-hero__actions">
        <a class="mr-btn mr-btn--brand" href="sign-up.php">Create an account</a>
        <a class="mr-btn" href="policies.php#faq">Read the questions</a>
      </div>
    </div>
    <div class="mr-photo mr-photo--wide"><img src="<?= $mr_img ?>prescription-hands.webp" alt="Illustrated hands placing a prescription slip next to a phone" width="1600" height="1200" fetchpriority="high"></div>
  </div>
</section>

<section class="mr-section mr-section--sunken">
  <div class="mr-container">
    <div class="mr-section__head">
      <h2 class="mr-display mr-h-lg">Four steps</h2>
      <p class="mr-lead">What happens between the upload and the knock on the door.</p>
    </div>
    <ol class="mr-steps">
      <li><h3>Send the prescription</h3><p>Photograph it or upload a JPG, PNG or PDF. Add a note for the pharmacist if something is unclear.</p></li>
      <li><h3>Nearby pharmacies reply</h3><p>Each item is offered to the closest licensed pharmacy that stocks it. If one declines or runs out of time, the next closest gets it.</p></li>
      <li><h3>You check and confirm</h3><p>See the price from each pharmacy and any suggested substitute. Choose delivery or pickup, and card or cash.</p></li>
      <li><h3>Follow it to the door</h3><p>Each stage shows in plain words, from the pharmacy packing it to the rider handing it over.</p></li>
    </ol>
  </div>
</section>

<section class="mr-section">
  <div class="mr-container mr-split">
    <div class="mr-stack mr-stack--lg">
      <h2 class="mr-display mr-h-lg">A sample request, step by step</h2>
      <p class="mr-lead">One prescription for Amoxicillin 500mg, sent from Colombo 03. The closest pharmacy gets it first, with a reply window before it moves on.</p>
      <ul class="mr-checks mr-checks--stack">
        <li><?= mr_icon('checkmark') ?>No fixed lead pharmacy: each item is routed on its own</li>
        <li><?= mr_icon('checkmark') ?>A pharmacist tells you the price before dispensing, as the NMRA Act requires</li>
        <li><?= mr_icon('checkmark') ?>A suggested generic only goes ahead if you approve it</li>
      </ul>
    </div>
    <div class="mr-stack">
      <div class="mr-card">
        <div class="mr-card__head"><h3 class="mr-card__title">Sent to the closest pharmacies</h3><span class="mr-pill mr-pill--warn">Reply window 05:00</span></div>
        <ul class="mr-list">
          <li><span class="mr-icon-chip"><?= mr_icon('pharmacy-shop') ?></span><span class="mr-list__main"><strong>City Health Pharmacy</strong><span class="mr-muted mr-small">1.2 km away · asked first</span></span><span class="mr-pill mr-pill--info">Reviewing</span></li>
          <li><span class="mr-icon-chip"><?= mr_icon('pharmacy-shop') ?></span><span class="mr-list__main"><strong>CarePlus Meds</strong><span class="mr-muted mr-small">2.8 km away · next if declined</span></span><span class="mr-pill">Waiting</span></li>
        </ul>
      </div>
      <div class="mr-card mr-card--warm">
        <div class="mr-stack mr-stack--sm">
          <strong>Pharmacist suggestion</strong>
          <p class="mr-sub">A generic with the same ingredient and strength costs LKR 120 less. Approve the swap?</p>
          <div class="mr-row"><span class="mr-btn mr-btn--sm" aria-hidden="true">Keep original</span><span class="mr-btn mr-btn--sm mr-btn--primary" aria-hidden="true">Approve swap</span></div>
        </div>
      </div>
      <p class="mr-muted mr-small">Illustration, not live data.</p>
    </div>
  </div>
</section>

<section class="mr-section mr-section--sunken">
  <div class="mr-container mr-split mr-split--top">
    <div class="mr-section__head">
      <h2 class="mr-display mr-h-lg">Before your first order</h2>
    </div>
    <div>
      <details class="mr-faq" open><summary>Can I collect it myself or pay in cash?</summary><p>Yes. Choose delivery or pharmacy pickup when you confirm the order, and pay by card or in cash.</p></details>
      <details class="mr-faq"><summary>How long does a pharmacy have to reply?</summary><p>Each request has a reply window. If the pharmacy doesn't answer in time, the item moves to the next closest pharmacy.</p></details>
      <details class="mr-faq"><summary>Can I order for a family member?</summary><p>Yes. Add them under Family, then choose who the order is for when you upload. Each person keeps their own history.</p></details>
      <details class="mr-faq"><summary>Is there live tracking on a map?</summary><p>No. MedReach shows each stage of the order in words, such as packed, collected and delivered, rather than a live rider location.</p></details>
    </div>
  </div>
</section>

<section class="mr-section">
  <div class="mr-container">
    <div class="mr-cta">
      <div class="mr-stack mr-stack--sm">
        <h2 class="mr-display mr-h-lg">Have a prescription to fill?</h2>
        <p class="mr-lead">Create a free account and send it in a minute.</p>
      </div>
      <a class="mr-btn" href="sign-up.php">Create an account</a>
    </div>
  </div>
</section>
