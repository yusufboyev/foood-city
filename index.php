<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = SHOP_NAME . ' – Xonqadagi olovli burgerlar';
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
    <?php for ($i = 0; $i < 2; $i++): ?><span>🍔 FOOOD CITY</span><span>😋 OʻZGACHA TAʼM</span><span>🔥 OLOVDA PISHGAN</span><span>🕒 09:00 – 01:00</span><span>🚀 XONQA BOʻYLAM YETKAZISH</span><span>🍟 QARSILDOQ FRI</span><?php endfor; ?>
  </div>
</div>

<div class="wrap">

  <!-- Hero -->
  <section class="hero2" id="ch-hero">
    <div>
      <span class="tag"><span class="live"></span> Xonqa · Uch paxta</span>
      <h1>Har tishlashda<br><span>olov va taʼm</span></h1>
      <p class="lead">Yangi goʻsht, erigan pishloq va qarsildoq fri. FOOOD CITY — Xonqadagi eng mazali burgerlar. Buyurtma bering, issiq holida yetkazamiz.</p>
      <div class="btn-row">
        <a class="btn" href="menu.php">Menyuni koʻrish 🍔</a>
        <?php if (shop_is_open()): ?>
          <a class="btn btn-ghost" href="order.php">Savatga oʻtish 🛒</a>
        <?php else: ?>
          <a class="btn btn-ghost" href="menu.php">🔒 Hozir yopiq</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="hero-stage">
      <img class="hero-photo" src="<?= e(hero_img()) ?>" alt="FOOOD CITY burger" loading="eager">
      <div class="hero-badge b1"><span class="ico">⭐</span><span><b>19.7K obunachi</b>Instagramda</span></div>
      <div class="hero-badge b2"><span class="ico">🕒</span><span><b>09:00 – 01:00</b>Har kuni ochiq</span></div>
      <div class="hero-badge b3"><span class="ico">🚀</span><span><b>Tez yetkazish</b>Xonqa boʻylab</span></div>
    </div>
  </section>

  <!-- Nega biz -->
  <section id="ch-why">
    <h2 class="section-title">Nega aynan <span>FOOOD CITY?</span></h2>
    <p class="sub">Mijozlarimiz har hafta qaytib kelishining sababi</p>
    <div class="feat">
      <div><i>🥩</i><b>Yangi goʻsht</b><span>Har kuni yangi, muzlatilmagan</span></div>
      <div><i>🔥</i><b>Olovda pishgan</b><span>Qizigan tovada, mazali qobiq</span></div>
      <div><i>🚀</i><b>Tez yetkazish</b><span>Xonqa boʻylab yarim soatda</span></div>
      <div><i>🌙</i><b>Kechasi ham ochiq</b><span>01:00 gacha buyurtma</span></div>
    </div>
  </section>

  <!-- Mashhur burgerlar -->
  <section id="ch-menu">
    <h2 class="section-title">Mashhur <span>tanlovlar</span></h2>
    <p class="sub">Eng koʻp buyurtma qilingan burgerlar</p>
    <div class="grid">
      <?php foreach ($top as $p) {
        include __DIR__ . '/partials/card.php';
      } ?>
    </div>
    <p style="text-align:center;margin:6px 0 40px"><a class="btn btn-ghost" href="menu.php">Hamma menyu →</a></p>
  </section>

  <!-- Instagram aksiyalari -->
  <section id="ch-promo">
    <h2 class="section-title">Instagram <span>aksiyalari</span></h2>
    <p class="sub">@fooodcity_official sahifasidagi eng soʻnggi takliflar</p>
    <div class="promo-grid">
      <a class="promo-card" href="menu.php">
        <img src="uploads/promo-city.jpg" alt="4 kishilik set" loading="lazy">
        <span class="promo-shade"></span>
        <div class="promo-body">
          <span class="promo-kicker">Doʻstlar uchun</span>
          <h3>4 kishilik set</h3>
          <p>4 ta burger, 4 ta fri va 4 ta ichimlik</p>
          <span class="promo-price">119 000 soʻm</span>
        </div>
      </a>
      <a class="promo-card" href="<?= e(SHOP_INSTAGRAM) ?>" target="_blank" rel="noopener">
        <img src="uploads/promo-bites.jpg" alt="5 ta tishlash aksiyasi" loading="lazy">
        <span class="promo-shade"></span>
        <div class="promo-body">
          <span class="promo-kicker">Aksiya</span>
          <h3>5 ta tishlash</h3>
          <p>Tekin kola va chizburger bilan</p>
          <span class="promo-price">Instagramda</span>
        </div>
      </a>
      <a class="promo-card" href="<?= e(SHOP_INSTAGRAM) ?>" target="_blank" rel="noopener">
        <img src="uploads/promo-2.jpg" alt="Choy va shirinliklar" loading="lazy">
        <span class="promo-shade"></span>
        <div class="promo-body">
          <span class="promo-kicker">Iliq kechalar</span>
          <h3>Choy va shirinliklar</h3>
          <p>Burgerdan keyin oʻzgacha davom</p>
          <span class="promo-price">Instagramda</span>
        </div>
      </a>
    </div>
  </section>

  <!-- Statistika -->
  <section id="ch-stats">
    <h2 class="section-title">Bizning <span>statistika</span></h2>
    <p class="sub">Raqamlar jonli — har bir buyurtma shu yerda</p>
    <div class="stats">
      <div class="stat"><b><?= (int)$statOrders ?></b><span>buyurtma qabul qilindi</span></div>
      <div class="stat"><b><?= number_format($revenue) ?></b><span>soʻm savdo</span></div>
      <div class="stat"><b><?= (int)$statClients ?></b><span>doimiy mijoz</span></div>
      <div class="stat"><b><?= (int)$statProducts ?></b><span>taom menyuda</span></div>
    </div>
    <p style="text-align:center"><a class="btn btn-ghost" href="stats.php">Toʻliq statistika 📊</a></p>
  </section>

  <!-- Sharhlar -->
  <section id="ch-rev">
    <h2 class="section-title">Bizni <span>maqtashadi</span></h2>
    <p class="sub">Mijozlar fikri</p>
    <div class="rev">
      <blockquote>“Shahardagi eng mazali burger! Har hafta buyurtma beraman.”<cite>— Jasur, mijoz</cite></blockquote>
      <blockquote>“Kech soat 23:00 da buyurtma qildim, baribir issiq yetkazishdi. Ajoyib!”<cite>— Madina, mijoz</cite></blockquote>
      <blockquote>“Narxi hamyonbop, sifati yuqori. Doʻstlarimga ham aytdim.”<cite>— Sardor, mijoz</cite></blockquote>
    </div>
  </section>

  <!-- CTA -->
  <section>
    <div class="cta">
      <h2>Ochmisiz? Hozir buyurtma bering 🍔</h2>
      <p>Bir necha bosish va taom yoʻlda. <?= e(SHOP_HOURS) ?> · <?= e(SHOP_ADDRESS) ?></p>
      <div class="btn-row">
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
