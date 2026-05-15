<?php
declare(strict_types=1);
use App\Helpers\Helper;
$pageTitle = 'Ďakujeme za žiadosť!';
$base = '/PROJEKT_PHP';
require __DIR__ . '/partials/header.php';
?>
<section style="padding:6rem 0;text-align:center">
  <div class="container" style="max-width:560px">
    <div style="font-size:4rem;margin-bottom:1rem">🎉</div>
    <h1 style="color:var(--brown);margin-bottom:1rem">Žiadosť bola odoslaná!</h1>
    <p style="color:var(--text-md);line-height:1.75;margin-bottom:2rem">
      Ďakujeme za záujem o <strong><?= Helper::e($animal['name']) ?></strong>!
      Náš tím vašu žiadosť spracuje a ozveme sa vám do <strong>48 hodín</strong>.
    </p>
    <a href="<?= $base ?>/zvierata" class="btn btn-primary">Pozrieť ďalšie zvieratá</a>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
