  </div>

  <footer class="site-footer">
    © <?= date('Y') ?> <b>FOOOD CITY</b> 🍔 · <?= e(SHOP_HOURS) ?> ·
    <a href="tel:<?= e(preg_replace('/[^+\d]/', '', SHOP_PHONE)) ?>"><?= e(SHOP_PHONE) ?></a> ·
    <a href="tel:<?= e(preg_replace('/[^+\d]/', '', SHOP_PHONE2)) ?>"><?= e(SHOP_PHONE2) ?></a> ·
    <a href="<?= e(SHOP_INSTAGRAM) ?>" target="_blank" rel="noopener">📸 fooodcity_official</a>
  </footer>

  <button id="top" aria-label="Tepaga">↑</button>

  <script src="assets/app.js"></script>
</body>

</html>
