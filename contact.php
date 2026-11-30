<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Aloqa – ' . SHOP_NAME;
$active = 'contact';
$tel = preg_replace('/[^+\d]/', '', SHOP_PHONE);
$tel2 = preg_replace('/[^+\d]/', '', SHOP_PHONE2);
require __DIR__ . '/partials/header.php';
?>
<div class="wrap">
  <section id="ch-contact">
    <span class="tag">Biz shu yerdamiz</span>
    <h1 class="section-title"><span>Aloqa</span></h1>
    <p class="sub">Buyurtma berish uchun qoʻngʻiroq qiling 📞</p>
    <div class="contact-grid">
      <div class="contact-item">
        <div class="ico">📞</div>
        <h4>Telefon</h4>
        <p>
          <a href="tel:<?= e($tel) ?>"><?= e(SHOP_PHONE) ?></a><br>
          <a href="tel:<?= e($tel2) ?>"><?= e(SHOP_PHONE2) ?></a>
        </p>
      </div>
      <div class="contact-item">
        <div class="ico">📍</div>
        <h4>Manzil</h4>
        <p><?= e(SHOP_ADDRESS) ?><br><a href="<?= e(SHOP_MAP) ?>" target="_blank" rel="noopener">Xaritada koʻrish →</a></p>
      </div>
      <div class="contact-item">
        <div class="ico">🕒</div>
        <h4>Ish vaqti</h4>
        <p><?= e(SHOP_HOURS) ?></p>
      </div>
      <div class="contact-item">
        <div class="ico">📸</div>
        <h4>Instagram</h4>
        <p><a href="<?= e(SHOP_INSTAGRAM) ?>" target="_blank" rel="noopener">fooodcity_official</a></p>
      </div>
    </div>
    <div class="btn-row" style="margin-bottom:40px">
      <a class="btn" href="tel:<?= e($tel) ?>">Qoʻngʻiroq qilish</a>
      <a class="btn btn-ghost" href="order.php">Buyurtma berish</a>
    </div>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
