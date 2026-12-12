<?php
// $mr_refills: list of ['date' => 'Y-m-d', 'name' => medicine, 'for' => person or null, 'pharmacy' => last pharmacy, 'order' => order no., 'qty' => units, 'per_day' => units a day]
$mr_first = new DateTimeImmutable('first day of this month');
$mr_today = date('Y-m-d');
$mr_by_day = [];
foreach ($mr_refills as $mr_r) {
  $mr_by_day[$mr_r['date']][] = $mr_r;
}
usort($mr_refills, fn ($a, $b) => strcmp($a['date'], $b['date']));
?>
<section class="<?= $mr_area ?? '' ?> mr-card mr-refill">
  <div class="mr-card__head">
    <h2>Refill calendar</h2>
    <span class="mr-muted mr-small"><?= $mr_first->format('F Y') ?></span>
  </div>

  <div class="mr-refill__body">
    <table class="mr-cal" aria-label="Refills due in <?= $mr_first->format('F Y') ?>">
      <thead>
        <tr><?php foreach (['M', 'T', 'W', 'T', 'F', 'S', 'S'] as $mr_d): ?><th scope="col"><?= $mr_d ?></th><?php endforeach; ?></tr>
      </thead>
      <tbody>
        <?php
        $mr_day = $mr_first->modify('-' . ($mr_first->format('N') - 1) . ' days');
        for ($mr_w = 0; $mr_w < 6 && ($mr_w === 0 || $mr_day->format('m') === $mr_first->format('m')); $mr_w++): ?>
        <tr>
          <?php for ($mr_i = 0; $mr_i < 7; $mr_i++, $mr_day = $mr_day->modify('+1 day')):
            $mr_key = $mr_day->format('Y-m-d');
            $mr_items = $mr_by_day[$mr_key] ?? [];
            $mr_class = trim(($mr_day->format('m') !== $mr_first->format('m') ? 'is-out ' : '') . ($mr_key === $mr_today ? 'is-today ' : '') . ($mr_items ? 'is-due' : '')); ?>
          <td class="<?= $mr_class ?>"<?= $mr_items ? ' title="' . htmlspecialchars(implode(', ', array_column($mr_items, 'name'))) . '"' : '' ?>>
            <span><?= $mr_day->format('j') ?></span>
          </td>
          <?php endfor; ?>
        </tr>
        <?php endfor; ?>
      </tbody>
    </table>

    <ul class="mr-list mr-refill__list">
      <?php foreach ($mr_refills as $mr_r):
        $mr_days = (int) round((strtotime($mr_r['date']) - strtotime($mr_today)) / 86400); ?>
      <li>
        <span class="mr-datechip">
          <strong><?= date('j', strtotime($mr_r['date'])) ?></strong>
          <span><?= date('M', strtotime($mr_r['date'])) ?></span>
        </span>
        <span class="mr-list__main">
          <strong><?= htmlspecialchars($mr_r['name']) ?><?= $mr_r['for'] ? ' <span class="mr-muted">for ' . htmlspecialchars($mr_r['for']) . '</span>' : '' ?></strong>
          <span class="mr-muted mr-small">We estimate you may need to reorder this <?= $mr_days <= 0 ? 'today' : 'in ' . $mr_days . ($mr_days === 1 ? ' day' : ' days') ?> (<?= $mr_r['qty'] ?> units at <?= $mr_r['per_day'] ?> a day).</span>
          <span class="mr-muted mr-small">Order #<?= htmlspecialchars($mr_r['order']) ?> from <?= htmlspecialchars($mr_r['pharmacy']) ?></span>
        </span>
        <span class="mr-refill__actions">
          <a class="mr-btn mr-btn--ghost mr-btn--sm" href="order-history.php">View order</a>
          <a class="mr-btn mr-btn--primary mr-btn--sm" href="patient-order.php">Reorder</a>
        </span>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
