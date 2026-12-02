<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = SHOP_NAME . ' – Xonqadagi olovli burgerlar 🍔';
$active = 'home';

$live = products_all(true);

$top = array_slice(array_values(array_filter($live, function ($p) {
  return $p['category'] === 'Burger';
})), 0, 3);

require __DIR__ . '/partials/header.php';
?>
<div class="marq">
  <div>
    <?php for ($i = 0; $i < 2; $i++): ?><span>🍔 FOOOD CITY</span><span>😋 OʻZGACHA TAʼM</span><span>🔥 OLOVDA PISHGAN</span><span>🚀 XONQA BOʻYLAM YETKAZISH</span><span>🍟 QARSILDOQ FRI</span><?php endfor; ?>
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
      <div class="hero-badge b3"><span class="ico">🚀</span><span><b>Tez yetkazish</b>Xonqa boʻylab</span></div>
    </div>
  </section>

  <!-- Nega biz -->
  <section id="ch-why">
    <h2 class="section-title">Nega aynan <span>FOOOD CITY?</span></h2>
    <p class="sub">Mijozlarimiz har hafta qaytib kelishining sababi</p>
    <div class="feat">
      <div><i>🥩</i><b>Yangi goʻsht</b><span>Yangi, muzlatilmagan</span></div>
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
      <p>Bir necha bosish va taom yoʻlda. <?= e(SHOP_ADDRESS) ?></p>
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
