<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Biz haqimizda – ' . SHOP_NAME;
$active = 'about';
require __DIR__ . '/partials/header.php';
?>
<div class="wrap">
  <section id="ch-about" style="padding-top:44px">
    <span class="tag">Oshxonamiz</span>
    <h1 class="section-title" style="margin-top:14px">Biz <span>haqimizda</span></h1>
    <p class="lead" style="max-width:62ch;color:var(--muted);font-size:1.08rem">FOOOD CITY — bu oʻzgacha taʼm. Goʻsht qizigan tovada ezib pishiriladi, shuning uchun chetlari qirmizi va mazali boʻladi. Har kuni <b style="color:var(--ink)">09:00 dan 01:00 gacha</b> ochiqmiz.</p>

    <div class="about-split">
      <div>
        <p class="sub" style="margin-bottom:14px">Biz faqat yangi masalliqlardan foydalanamiz va har bir buyurtmani siz kelganda tayyorlaymiz. Xonqa, Uch paxtada joylashganmiz — yaqin atrofga tez yetkazamiz.</p>
        <div class="stats" style="margin:22px 0 0">
          <div class="stat"><b>19.7K</b><span>Instagram obunachi</span></div>
          <div class="stat"><b>118</b><span>post va video</span></div>
          <div class="stat"><b>09–01</b><span>har kuni ochiq</span></div>
        </div>
      </div>
      <div class="about-photos">
        <img src="uploads/promo-bites.jpg" alt="FOOOD CITY burger" loading="lazy">
        <img src="uploads/promo-city.jpg" alt="Doʻstlar bilan FOOOD CITY" loading="lazy">
        <img src="uploads/promo-2.jpg" alt="Choy va shirinliklar" loading="lazy">
      </div>
    </div>

    <div class="feat" style="margin-top:34px">
      <div><i>🥩</i><b>Sifatli goʻsht</b><span>Har kuni yangi yetkazib beriladi</span></div>
      <div><i>👨‍🍳</i><b>Ochiq oshxona</b><span>Tayyorlanishini koʻrib turasiz</span></div>
      <div><i>🛵</i><b>Tez kuryerlar</b><span>Xonqa boʻylab tez harakat</span></div>
      <div><i>📸</i><b>Instagramda</b><span>@fooodcity_official</span></div>
    </div>

    <div class="btn-row" style="margin:34px 0 20px">
      <a class="btn" href="menu.php">Menyuni koʻrish</a>
      <a class="btn btn-ghost" href="contact.php">Aloqa</a>
    </div>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
