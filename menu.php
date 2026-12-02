<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Menyu – ' . SHOP_NAME;
$active = 'menu';
$all = products_all(true);
$byCat = [];
foreach ($all as $p) {
  $byCat[$p['category']][] = $p;
}
require __DIR__ . '/partials/header.php';
?>
<div class="wrap">
  <section id="ch-menu" style="padding-top:40px">
    <span class="tag">🍔 Yangi va issiq</span>
    <h1 class="section-title" style="margin-top:14px">Bugun nima <span>yeymiz?</span></h1>
    <p class="sub">Kategoriyani tanlang yoki qidiruvdan foydalaning. Har bir taom buyurtmadan keyin tayyorlanadi.</p>
    <?php if (isset($_GET['closed'])): ?>
      <div class="error-box">🔒 Doʻkon hozircha yopiq — buyurtma qabul qilinmaydi. Menyuni koʻrishingiz mumkin!</div>
    <?php endif; ?>

    <div class="menu-tools">
      <input type="text" placeholder="🔍 Qidirish: burger, set, fri, kola..." aria-label="Menyudan qidirish">
      <button type="button" class="chip on" data-c="all">Hammasi</button>
      <?php foreach (array_keys($byCat) as $cat): ?>
        <button type="button" class="chip" data-c="<?= e($cat) ?>"><?= e($cat) ?> <span style="opacity:.6"><?= count($byCat[$cat]) ?></span></button>
      <?php endforeach; ?>
    </div>

    <?php if (!$byCat): ?>
      <p class="sub">Hozircha mahsulotlar yoʻq.</p>
    <?php endif; ?>

    <?php foreach ($byCat as $cat => $items): ?>
      <div class="cat-block" data-cat="<?= e($cat) ?>">
        <h3 class="cat-title"><?= e($cat) ?></h3>
        <div class="grid">
          <?php foreach ($items as $p) {
            include __DIR__ . '/partials/card.php';
          } ?>
        </div>
      </div>
    <?php endforeach; ?>

    <p class="no-res" hidden>😕 Hech narsa topilmadi. Boshqa soʻz bilan qidirib koʻring.</p>

    <div class="cta" style="margin-top:30px">
      <h2>Tanlov qildingizmi? 🛒</h2>
      <p>Savatga qoʻshing — qolganini biz bajaramiz. <?= e(SHOP_HOURS) ?>.</p>
      <div class="btn-row">
        <a class="btn" href="order.php">Savatni koʻrish</a>
        <a class="btn btn-ghost" href="tel:<?= e(preg_replace('/[^+\d]/', '', SHOP_PHONE)) ?>">📞 <?= e(SHOP_PHONE) ?></a>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
