<div class="mr-modal" id="mr-support-modal" role="dialog" aria-modal="true" aria-labelledby="mr-support-title">
  <div class="mr-modal__panel">
    <div class="mr-modal__head">
      <h2 id="mr-support-title">Contact support</h2>
      <button type="button" class="mr-btn mr-btn--ghost mr-btn--icon" data-modal-close aria-label="Close"><?= mr_icon('multiply') ?></button>
    </div>
    <p class="mr-sub">Call +94 11 234 5678 (8:00 AM – 8:00 PM) or send a message and we'll reply by email.</p>
    <form class="mr-form mr-auth-form" data-toast="Message sent — support will reply by email.">
      <label class="mr-field">
        <span class="mr-field__label">Topic</span>
        <select required>
          <option value="" disabled selected>Select…</option>
          <option>An order or delivery</option>
          <option>Payments</option>
          <option>My account</option>
          <option>Something else</option>
        </select>
      </label>
      <label class="mr-field">
        <span class="mr-field__label">Message</span>
        <textarea rows="4" placeholder="Include the order ID if it's about an order" required></textarea>
      </label>
      <div class="mr-modal__actions">
        <button type="button" class="mr-btn" data-modal-close>Cancel</button>
        <button type="submit" class="mr-btn mr-btn--primary">Send message</button>
      </div>
    </form>
  </div>
</div>
