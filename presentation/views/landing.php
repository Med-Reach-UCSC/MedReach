<?php
$title = 'MedReach — Prescriptions filled by the nearest pharmacy';
$site = true;
$mr_img = 'presentation/assets/images/scenes/';
?>
<section class="mr-hero mr-pattern">
  <div class="mr-container mr-hero__grid">
    <div class="mr-hero__copy">
      <h1 class="mr-display mr-h-xl">Your prescription, filled by the <em>nearest</em> pharmacy.</h1>
      <p class="mr-lead">Take a photo of the prescription and send it once. Each medicine goes to the closest licensed pharmacy that has it in stock. You see the price before anything is packed, then pay by card or in cash at the door.</p>
      <div class="mr-hero__actions">
        <a class="mr-btn mr-btn--brand" href="sign-up.php"><?= mr_icon('upload') ?>Send a prescription</a>
        <a class="mr-btn" href="how-it-works.php">See how it works</a>
      </div>
      <ul class="mr-checks">
        <li><?= mr_icon('security-checked') ?>NMRA-licensed pharmacies only</li>
        <li><?= mr_icon('exchange') ?>You approve every substitute</li>
        <li><?= mr_icon('cash') ?>Card or cash on delivery</li>
      </ul>
    </div>
    <div class="mr-hero__media">
      <div class="mr-shape" data-shape="arch">
        <span class="mr-shape__back" aria-hidden="true"></span>
        <img src="<?= $mr_img ?>pharmacist-cutout.webp" alt="An illustrated pharmacist holding a prescription and a paper medicine bag" width="1200" height="1500" fetchpriority="high">
      </div>
      <div class="mr-float mr-hero__status" aria-label="Example order">
        <div class="mr-row mr-row--between">
          <span class="mr-ticket__id">Sample · ORD-9241</span>
          <span class="mr-badge mr-badge--info">On the way</span>
        </div>
        <ol class="mr-timeline mr-hero__timeline">
          <li class="is-done"><strong>Prescription sent</strong><time>09:41</time></li>
          <li class="is-done"><strong>Priced by City Health</strong><span class="mr-muted">LKR 2,450 · you approved</span></li>
          <li class="is-current"><strong>Rider on the way</strong><time>10:42</time></li>
        </ol>
      </div>
    </div>
  </div>
  <div class="mr-container mr-shape-switch" role="group" aria-label="Preview hero shape (temporary)">
    <span class="mr-muted mr-small">Hero shape preview:</span>
    <?php foreach (['arch' => 'Arch', 'cross' => 'Cross', 'circle' => 'Circle', 'capsule' => 'Capsule'] as $mr_k => $mr_l): ?>
      <button type="button" class="mr-roster-filter<?= $mr_k === 'arch' ? ' is-active' : '' ?>" data-shape-pick="<?= $mr_k ?>"><?= $mr_l ?></button>
    <?php endforeach; ?>
  </div>
</section>

<section class="mr-section--tight">
  <div class="mr-container">
    <div class="mr-band">
      <div><span class="mr-icon-chip"><?= mr_icon('upload') ?></span><span><strong>One upload</strong>A clear photo or PDF of the prescription from your phone.</span></div>
      <div><span class="mr-icon-chip"><?= mr_icon('route') ?></span><span><strong>Nearest first</strong>Each item is offered to the closest pharmacy that stocks it.</span></div>
      <div><span class="mr-icon-chip"><?= mr_icon('price-tag') ?></span><span><strong>Price before packing</strong>Nothing is prepared until you accept the quote.</span></div>
      <div><span class="mr-icon-chip"><?= mr_icon('scooter') ?></span><span><strong>To your door</strong>A rider brings it, or you collect it yourself.</span></div>
    </div>
  </div>
</section>

<section class="mr-section">
  <div class="mr-container">
    <div class="mr-section__head">
      <h2 class="mr-display mr-h-lg">One app, four kinds of account</h2>
      <p class="mr-lead">Each person signs in to the screens they need and nothing more.</p>
    </div>
    <div class="mr-grid mr-grid--4">
      <a class="mr-tile" href="sign-up.php">
        <div class="mr-photo"><img src="<?= $mr_img ?>mother-phone.webp" alt="An illustrated mother photographing a prescription with her phone at the kitchen table" loading="lazy" width="1600" height="1200"></div>
        <div class="mr-tile__body"><h3>Patients <?= mr_icon('forward-arrow', 'mr-i--sm') ?></h3><p>Send a prescription, compare what pharmacies reply and follow the order to your door.</p></div>
      </a>
      <a class="mr-tile" href="sign-up.php">
        <div class="mr-photo"><img src="<?= $mr_img ?>family-verandah.webp" alt="An illustrated daughter ordering her father's medicine on her phone" loading="lazy" width="1600" height="1200"></div>
        <div class="mr-tile__body"><h3>Families <?= mr_icon('forward-arrow', 'mr-i--sm') ?></h3><p>Order for a parent or child from your own account. Each person keeps a separate history.</p></div>
      </a>
      <a class="mr-tile" href="for-pharmacies.php">
        <div class="mr-photo"><img src="<?= $mr_img ?>pharmacist-shelves-3d.webp" alt="An illustrated pharmacist checking boxes on the pharmacy shelves" loading="lazy" width="1600" height="1200"></div>
        <div class="mr-tile__body"><h3>Pharmacists <?= mr_icon('forward-arrow', 'mr-i--sm') ?></h3><p>Get requests from patients nearby, send a price and suggest a substitute when a brand is out.</p></div>
      </a>
      <a class="mr-tile" href="sign-up.php">
        <div class="mr-photo"><img src="<?= $mr_img ?>rider-handover.webp" alt="An illustrated rider handing a pharmacy bag to a woman at her gate" loading="lazy" width="1600" height="1200"></div>
        <div class="mr-tile__body"><h3>Riders <?= mr_icon('forward-arrow', 'mr-i--sm') ?></h3><p>Collect ready orders from pharmacies, take cash where needed and mark each drop-off.</p></div>
      </a>
    </div>
  </div>
</section>

<section class="mr-section mr-section--sunken mr-pattern mr-pattern--dots">
  <div class="mr-container mr-split">
    <div class="mr-stack mr-stack--lg">
      <h2 class="mr-display mr-h-lg">No more phoning pharmacies one by one</h2>
      <p class="mr-lead">If one pharmacy has the blood pressure tablets and another has the inhaler, each item goes to the closest one that has it. If a pharmacy says no, or doesn't reply in time, the item moves to the next closest on its own.</p>
      <ul class="mr-checks mr-checks--stack">
        <li><?= mr_icon('checkmark') ?>Distance is measured from your delivery address on OpenStreetMap</li>
        <li><?= mr_icon('checkmark') ?>Items from different pharmacies arrive in one delivery</li>
        <li><?= mr_icon('checkmark') ?>A swap to another brand waits for your approval</li>
      </ul>
      <div><a class="mr-btn" href="how-it-works.php">Read the full walkthrough</a></div>
    </div>
    <div class="mr-card mr-card--lg" aria-label="Sample routing for one prescription">
      <div class="mr-card__head"><h3 class="mr-card__title">Sample prescription · 2 items</h3><span class="mr-pill mr-pill--ok">Both placed</span></div>
      <div class="mr-route">
        <div class="mr-route__item"><span class="mr-icon-chip"><?= mr_icon('pill') ?></span><span><strong>Amlodipine 5mg</strong><br><span class="mr-muted mr-small">City Health Pharmacy · 1.2 km</span></span><span class="mr-pill mr-pill--ok">Accepted</span></div>
        <div class="mr-route__item is-skipped"><span class="mr-icon-chip"><?= mr_icon('pill') ?></span><span><strong>Salbutamol inhaler</strong><br><span class="mr-muted mr-small">Sunrise Pharmacy · 1.9 km · out of stock</span></span><span class="mr-pill">Skipped</span></div>
        <div class="mr-route__item"><span class="mr-icon-chip"><?= mr_icon('pill') ?></span><span><strong>Salbutamol inhaler</strong><br><span class="mr-muted mr-small">CarePlus Meds · 2.8 km</span></span><span class="mr-pill mr-pill--ok">Accepted</span></div>
      </div>
      <div class="mr-card__foot"><span class="mr-muted mr-small">Illustration, not live data</span><strong class="mr-num">LKR 2,450</strong></div>
    </div>
  </div>
</section>

<section class="mr-section">
  <div class="mr-container mr-split mr-split--flip">
    <div class="mr-stack mr-stack--lg">
      <h2 class="mr-display mr-h-lg">Every pharmacy is licensed before it sees a prescription</h2>
      <p class="mr-lead">Under the NMRA Act No. 5 of 2015, no pharmacy may operate without a licence, and each licensed pharmacy must employ a pharmacist who is responsible for dispensing. MedReach asks for the NMRA licence number at sign-up, and an admin checks it before any request is sent.</p>
      <div><a class="mr-btn" href="for-pharmacies.php">Information for pharmacies</a></div>
    </div>
    <div class="mr-photo mr-photo--wide"><img src="<?= $mr_img ?>shopfront.webp" alt="A small neighbourhood pharmacy shopfront in the morning" loading="lazy" width="1600" height="1200"></div>
  </div>
</section>

<section class="mr-section mr-section--sunken">
  <div class="mr-container mr-split mr-split--top">
    <div class="mr-section__head">
      <h2 class="mr-display mr-h-lg">Questions people ask first</h2>
      <p class="mr-lead">More answers are on the <a href="policies.php#faq">help page</a>.</p>
    </div>
    <div>
      <details class="mr-faq" open><summary>Who can see my prescription?</summary><p>Only the pharmacies it is sent to. Riders see the delivery address and phone number for the order they carry, never the prescription itself.</p></details>
      <details class="mr-faq"><summary>What if no pharmacy can fill an item?</summary><p>The item moves to the next closest pharmacy each time one declines. If none can supply it, you're told, so you can ask your doctor about an alternative.</p></details>
      <details class="mr-faq"><summary>Can the pharmacy change my medicine?</summary><p>A pharmacist can suggest a substitute when a brand is out of stock. Nothing is swapped unless you, or the guardian who placed the order, approve it.</p></details>
      <details class="mr-faq"><summary>How do I pay?</summary><p>Choose card when you confirm the order, or pay the rider in cash when it arrives. You can also collect it from the pharmacy.</p></details>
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
