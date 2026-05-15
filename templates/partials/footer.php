<?php
declare(strict_types=1);
$base = '/PROJEKT_PHP';
?>
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <h3>🐾 Útulok Labky</h3>
        <p>Sme tu pre zvieratá, ktoré potrebujú nový domov. Každé zviera si zaslúži lásku a starostlivosť.</p>
        <div style="margin-top:1rem;display:flex;gap:.75rem">
          <span style="font-size:1.5rem">🐕</span>
          <span style="font-size:1.5rem">🐈</span>
          <span style="font-size:1.5rem">🐇</span>
        </div>
      </div>
      <div>
        <h4>Navigácia</h4>
        <ul>
          <li><a href="<?= $base ?>/">Domov</a></li>
          <li><a href="<?= $base ?>/zvierata">Zvieratá na adopciu</a></li>
          <li><a href="<?= $base ?>/novinky">Novinky</a></li>
          <li><a href="<?= $base ?>/kontakt">Kontakt</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontakt</h4>
        <ul>
          <li><a href="#">📍 Hlavná 1, Bratislava</a></li>
          <li><a href="tel:+421900123456">📞 0900 123 456</a></li>
          <li><a href="mailto:info@utulok.sk">✉️ info@utulok.sk</a></li>
          <li><a href="#">🕐 Po–Pi: 9:00 – 17:00</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> Útulok Labky. Všetky práva vyhradené. |
        <a href="<?= $base ?>/admin/login" style="opacity:.5">Admin</a>
      </p>
    </div>
  </div>
</footer>

<script src="<?= $base ?>/assets/js/main.js"></script>
</body>
</html>