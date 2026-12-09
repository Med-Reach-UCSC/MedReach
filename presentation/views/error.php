<?php
[$mr_heading, $mr_text] = [
  404 => ['Page not found', 'The page you\'re looking for doesn\'t exist or has moved.'],
  500 => ['Something went wrong', 'We couldn\'t complete your request. Please try again in a moment.'],
][$code];
$title = "$mr_heading — MedReach";
?>
<main id="main" class="mr-error">
  <a class="mr-sidebar__brand" href="index.php" aria-label="MedReach home"><img src="presentation/assets/images/logo-symbol.png" alt="" width="30" height="30"><span>MedReach</span></a>
  <p class="mr-display mr-error__code"><?= (int) $code ?></p>
  <h1 class="mr-display mr-h-md"><?= $mr_heading ?></h1>
  <p class="mr-sub"><?= $mr_text ?></p>
  <div class="mr-row">
    <a class="mr-btn mr-btn--primary" href="index.php">Back to home</a>
    <a class="mr-btn" href="policies.php#contact">Contact support</a>
  </div>
</main>
