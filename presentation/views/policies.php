<?php
$title = 'Help & policies — MedReach';
$site = true;
$mr_sections = ['faq' => 'Questions', 'privacy' => 'Privacy', 'terms' => 'Terms of service', 'security' => 'Security', 'contact' => 'Contact'];
?>
<section class="mr-hero mr-hero--short mr-pattern">
  <div class="mr-container mr-stack mr-stack--sm">
    <h1 class="mr-display mr-h-lg">Help &amp; policies</h1>
    <p class="mr-lead">How MedReach handles your data, what you agree to, and how to reach us.</p>
  </div>
</section>

<section class="mr-section mr-section--flush">
  <div class="mr-container mr-doc">
    <nav class="mr-doc__toc" aria-label="On this page">
      <?php foreach ($mr_sections as $mr_id => $mr_label): ?>
        <a href="#<?= $mr_id ?>"><?= $mr_label ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="mr-prose">
      <h2 id="faq">Questions</h2>
      <div>
        <details class="mr-faq"><summary>Who can see my prescription?</summary><p>Only the pharmacies it is routed to. Riders see the delivery address and contact number for the order they carry, never the prescription.</p></details>
        <details class="mr-faq"><summary>What if no pharmacy has my medicine?</summary><p>Each item moves to the next closest registered pharmacy when one declines or misses the reply window. If none can supply it, you're told, so you can ask your doctor about an alternative.</p></details>
        <details class="mr-faq"><summary>Can I pick it up myself or pay in cash?</summary><p>Yes. Choose delivery or pharmacy pickup when you confirm, and pay by card or in cash.</p></details>
        <details class="mr-faq"><summary>Can I order for a family member?</summary><p>Yes. A guardian adds family members under Family and chooses who each order is for. Each person keeps a separate history.</p></details>
        <details class="mr-faq"><summary>Can a pharmacy swap my medicine?</summary><p>A pharmacist can suggest a substitute when a brand is out of stock. It is only dispensed after the patient or guardian approves it.</p></details>
      </div>

      <h2 id="privacy">Privacy</h2>
      <p>Prescription images, delivery addresses and contact details are used only to fulfil your order. A prescription is shared with the pharmacies it is routed to and nobody else. Couriers see the delivery address and contact number for the order they carry, never the prescription itself. To find the nearest pharmacies, your delivery address is converted to map coordinates using OpenStreetMap; the address is not shared with anyone else.</p>

      <h2 id="terms">Terms of service</h2>
      <p>Pharmacies make the final call on every prescription and may decline it. A substitute medicine is only dispensed after the patient or guardian approves it. Prescriptions past their expiry date cannot be fulfilled or reordered. Payment is taken by card or cash on delivery; refunds follow the cancellation window shown at checkout.</p>

      <h2 id="security">Security</h2>
      <p>Accounts are protected by hashed passwords and one-time email codes. Each account type (patient, pharmacist, rider and admin) only sees the pages and orders that belong to it.</p>

      <h2 id="contact">Contact</h2>
      <p>Email <a href="mailto:support@medreach.lk">support@medreach.lk</a> or call +94 11 234 5678, 8:00 AM – 8:00 PM daily. Signed-in users can also reach support from the help card in the sidebar.</p>
    </div>
  </div>
</section>
