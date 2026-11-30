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
  <section id="ch-menu">
    <span class="tag">Vitrina — kartochkadagi tugmani bosing</span>
    <h1 class="section-title">Bizning <span>menyu</span></h1>
    <p class="sub">Kategoriyani tanlang yoki qidiruvdan foydalaning</p>
    <?php if (isset($_GET['closed'])): ?>
      <div class="error-box">🔒 Doʻkon hozircha yopiq — buyurtma qabul qilinmaydi. Menyuni koʻrishingiz mumkin!</div>
    <?php endif; ?>

    <div class="menu-tools">
      <input type="text" placeholder="🔍 Qidirish: burger, fri, kola..." aria-label="Menyudan qidirish">
      <button type="button" class="chip on" data-c="all">Hammasi</button>
      <?php foreach (array_keys($byCat) as $cat): ?>
        <button type="button" class="chip" data-c="<?= e($cat) ?>"><?= e($cat) ?></button>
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
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
