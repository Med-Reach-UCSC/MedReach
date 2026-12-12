<?php $mr_side = $mr_side ?? ['pharmacist-counter', 'A pharmacist at the counter with a prescription', 'Prescriptions, filled nearby', 'Send a prescription, reply to a request or pick up your next delivery.']; ?>
<aside class="mr-auth__side" aria-hidden="true">
  <img src="presentation/assets/images/scenes/<?= $mr_side[0] ?>.webp" alt="" width="1600" height="2000">
  <div class="mr-float">
    <strong class="mr-serif mr-auth__quote"><?= $mr_side[2] ?></strong>
    <p class="mr-sub mr-small"><?= $mr_side[3] ?></p>
  </div>
</aside>
