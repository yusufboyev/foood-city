<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Biz haqimizda – ' . SHOP_NAME;
$active = 'about';
require __DIR__ . '/partials/header.php';
?>
<div class="wrap">
  <section id="ch-about">
    <span class="tag">Oshxonamiz</span>
    <h1 class="section-title">Biz <span>haqimizda</span></h1>
    <p class="lead" style="max-width:60ch">FOOOD CITY — bu oʻzgacha tam. Goʻsht qizigan tovada ezib pishiriladi, shuning uchun chetlari qirmizi va mazali boʻladi. Har kuni <b>09:00 dan 01:00 gacha</b> ochiqmiz.</p>
    <p class="sub">Biz faqat yangi masalliqlardan foydalanamiz va har bir buyurtmani siz kelganda tayyorlaymiz.</p>

    <div class="stats">
      <div class="stat"><b>5+</b><span>yil tajriba</span></div>
      <div class="stat"><b>10 000+</b><span>mijoz</span></div>
      <div class="stat"><b>30 min</b><span>yetkazish</span></div>
      <div class="stat"><b>16 soat</b><span>har kuni ochiq</span></div>
    </div>

    <div class="feat">
      <div><i>🥩</i><b>Sifatli goʻsht</b><span>Har kuni yetkazib beriladi</span></div>
      <div><i>👨‍</i><b>Oshxona</b><span>Ochiq — koʻrib turishingiz mumkin</span></div>
      <div><i>🛵</i><b>Kuryerlar</b><span>Xonqa boʻylab tez harakat</span></div>
    </div>

    <div class="btn-row" style="margin-bottom:40px">
      <a class="btn" href="menu.php">Menyuni koʻrish</a>
      <a class="btn btn-ghost" href="contact.php">Aloqa</a>
    </div>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
