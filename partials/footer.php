  <footer class="site-footer">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <img class="logo-img" src="uploads/logo-round.png" alt="FOOOD CITY" width="44" height="44">
          <b>FOOOD CITY</b>
        </div>
        <p><img class="logo-img" src="uploads/logo-round.png" alt="FOOOD CITY" width="36" height="36" style="display:inline-block;vertical-align:middle;margin-right:8px;border-radius:50%"> Xonqadagi olovli burgerlar. Har bir buyurtma siz kelganda yangi tayyorlanadi.</p>
        <p style="margin-top:10px"><a href="<?= e(SHOP_INSTAGRAM) ?>" target="_blank" rel="noopener">📸 @fooodcity_official</a></p>
      </div>
      <div>
        <h5>Aloqa</h5>
        <p><a href="tel:<?= e(preg_replace('/[^+\d]/', '', SHOP_PHONE)) ?>"><?= e(SHOP_PHONE) ?></a></p>
        <p><a href="tel:<?= e(preg_replace('/[^+\d]/', '', SHOP_PHONE2)) ?>"><?= e(SHOP_PHONE2) ?></a></p>
        <p>📍 <?= e(SHOP_ADDRESS) ?></p>
        <p><a href="<?= e(SHOP_MAP) ?>" target="_blank" rel="noopener">Xaritada koʻrish →</a></p>
      </div>
      <div>
        <h5>Ish vaqti</h5>
        <p><?= e(SHOP_HOURS) ?></p>
        <p style="margin-top:10px"><a href="menu.php">Menyu</a> · <a href="order.php">Savat</a> · <a href="about.php">Biz haqimizda</a></p>
      </div>
    </div>
    <div class="footer-bottom">© <?= date('Y') ?> <b><?= e(SHOP_NAME) ?></b> 🍔 · Barcha huquqlar himoyalangan</div>
  </footer>

  <button id="top" aria-label="Tepaga">↑</button>

  <script src="assets/app.js?v=20261202a"></script>
  <script src="assets/language.js"></script>
</body>

</html>
