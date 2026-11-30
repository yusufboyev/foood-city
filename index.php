<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = SHOP_NAME . ' – ' . SHOP_SLOGAN;
$active = 'home';

$store = store_load();
$orders = $store['orders'] ?? [];
$live = products_all(true);

$revenue = 0;
$customers = [];
foreach ($orders as $o) {
  if (($o['status'] ?? 'new') !== 'cancelled') {
    $revenue += (float)($o['total'] ?? 0);
  }
  $customers[] = preg_replace('/\D/', '', (string)($o['phone'] ?? '')) ?: ($o['name'] ?? '');
}
$statOrders = count($orders);
$statClients = count(array_unique(array_filter($customers)));
$statProducts = count($live);

$top = array_slice(array_values(array_filter($live, function ($p) {
  return $p['category'] === 'Burger';
})), 0, 3);

require __DIR__ . '/partials/header.php';
?>
<div class="marq">
  <div>
    <?php for ($i = 0; $i < 2; $i++): ?><span><br> 🍔 FOOOD CITY</span><span>😋 <?= strtoupper(SHOP_SLOGAN) ?></span><span>🔥 ISSIQ VA YANGI</span><span>🕒 09:00 – 01:00</span><span>🚀 BUYURTMANGIZ YO'LDA</span><span>🍟 CRISPY FRI</span><?php endfor; ?>
  </div>
</div>

<div class="wrap">

  <!-- 1: Hero -->
  <section class="hero2" id="ch-hero">
    <div>
      <span class="tag">🔥 Har kuni 09:00 – 01:00 ochiq</span>
      <h1>Biz bilan <span>oʻzgacha tam </span>ni<br>
        <span class="typed" data-typed='["his qilasiz", "sevasiz", "tatasiz"]'></span><br>
      </h1>
      <p class="lead">Yangi goʻsht, qirmizi kotlet va erigan pishloq. Buyurtma bering — <?= e(SHOP_PHONE) ?> yoki sayt orqali — biz yoʻldamiz!</p>
      <div class="btn-row">
        <a class="btn" href="menu.php">Menyuni koʻrish</a>
        <?php if (shop_is_open()): ?>
          <a class="btn btn-ghost" href="order.php">Buyurtma berish</a>
        <?php else: ?>
          <a class="btn btn-ghost" href="menu.php">🔒 Hozir yopiq</a>
        <?php endif; ?>
      </div>
    </div>
    <div>
      <div class="hero-logo" title="FOOOD CITY">
        <span><b>FOOOD<br>CITY</b><i>🍔</i></span>
      </div>
    </div>
  </section>

  <!-- 2: Statistika (jonli raqamlar) -->
  <section id="ch-stats">
    <h2 class="section-title">Bizning <span>statistika</span></h2>
    <p class="sub">Raqamlar jonli — har bir buyurtma shu yerda</p>
    <div class="stats">
      <div class="stat"><b><?= (int)$statOrders ?></b><span>buyurtma qabul qilindi</span></div>
      <div class="stat"><b><?= number_format($revenue) ?></b><span>soʻm ayirboshlandi</span></div>
      <div class="stat"><b><?= (int)$statClients ?></b><span>doimiy mijoz</span></div>
      <div class="stat"><b><?= (int)$statProducts ?></b><span>taomlar menyuda</span></div>
    </div>
    <p style="text-align:center"><a class="btn btn-ghost" href="stats.php">Toʻliq statistika 📊</a></p>
  </section>

  <!-- 3: Nega biz -->
  <section id="ch-why">
    <h2 class="section-title">Nega aynan <span>FOOOD CITY?</span></h2>
    <p class="sub">Mijozlarimiz har hafta qaytib kelishining sababi</p>
    <div class="feat">
      <div><i>🥩</i><b>Yangi goʻsht</b><span>Har kuni yangi, muzlatilmagan</span></div>
      <div><i>🔥</i><b>Qirmizi kotlet</b><span>Qizigan tovada, mazali qobiq</span></div>
      <div><i>🚀</i><b>Tez yetkazish</b><span>Xonqa boʻylab yarim soatda</span></div>
      <div><i>🌙</i><b>Kechasi ham ochiq</b><span>01:00 gacha buyurtma</span></div>
    </div>
  </section>

  <!-- 4: Mashhur burgerlar -->
  <section id="ch-menu">
    <h2 class="section-title">Mashhur <span>burgerlar</span></h2>
    <p class="sub">Eng koʻp buyurtma qilinganlar</p>
    <div class="grid">
      <?php foreach ($top as $p) {
        include __DIR__ . '/partials/card.php';
      } ?>
    </div>
    <p style="text-align:center;margin:6px 0 40px"><a class="btn btn-ghost" href="menu.php">Hamma menyu →</a></p>
  </section>

  <!-- 5: Sharhlar -->
  <section id="ch-rev">
    <h2 class="section-title">Bizni <span>maqtashadi</span></h2>
    <p class="sub">Mijozlar fikri</p>
    <div class="rev">
      <blockquote>“Shahardagi eng mazali burger! Har hafta buyurtma beraman.”<cite>— Jasur, mijoz</cite></blockquote>
      <blockquote>“Kech soat 23:00 da buyurtma qildim, baribir issiq yetkazishdi. Ajoyib!”<cite>— Madina, mijoz</cite></blockquote>
      <blockquote>“Narxi hamyonbop, sifati yuqori. Doʻstlarimga ham aytdim.”<cite>— Sardor, mijoz</cite></blockquote>
    </div>
  </section>

  <!-- 6: CTA -->
  <section>
    <div class="cta">
      <h2>Ochmisiz? Hozir buyurtma bering 🍔</h2>
      <p>Bir necha bosish va taom yoʻlda. <?= e(SHOP_HOURS) ?> · <?= e(SHOP_ADDRESS) ?></p>
      <div class="btn-row" style="justify-content:center">
        <?php if (shop_is_open()): ?>
          <a class="btn" href="order.php">Buyurtma berish</a>
        <?php else: ?>
          <a class="btn" href="menu.php">🔒 Doʻkon yopiq — menyuni koʻrish</a>
        <?php endif; ?>
        <a class="btn btn-ghost" href="tel:<?= e(preg_replace('/[^+\d]/', '', SHOP_PHONE)) ?>">📞 Qoʻngʻiroq</a>
      </div>
    </div>
  </section>

</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
