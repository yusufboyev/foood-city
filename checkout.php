<?php
require_once __DIR__ . '/config/db.php';
if (!shop_is_open()) {
  header('Location: menu.php?closed=1');
  exit;
}
list($lines, $total) = cart_lines();
$done = 0;
$errors = [];
$f = ['name' => '', 'phone' => '', 'address' => '', 'note' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $lines) {
  csrf_check();
  foreach ($f as $k => $_) {
    $f[$k] = str_cut(trim((string)($_POST[$k] ?? '')), 300);
  }
  $digits = preg_replace('/\D/', '', $f['phone']);
  if ($f['name'] === '') $errors[] = 'Ismingizni yozing';
  if (strlen($digits) < 9 || strlen($digits) > 15) $errors[] = 'Telefon raqamini toʻgʻri yozing';
  if (str_len($f['address']) < 5) $errors[] = 'Yetkazish manzilini yozing';
  if (!$errors) {
    $items = [];
    foreach ($lines as $l) {
      $items[] = ['name' => $l['p']['name'], 'price' => $l['p']['price'], 'qty' => $l['qty']];
    }
    $done = order_add([
      'name' => $f['name'],
      'phone' => $f['phone'],
      'address' => $f['address'],
      'note' => $f['note'],
      'items' => $items,
      'total' => $total,
      'created' => date('Y-m-d H:i'),
      'status' => 'new'
    ]);
    $_SESSION['cart'] = [];
  }
}
if (!$done && !$lines) {
  header('Location: order.php');
  exit;
}
$pageTitle = 'Buyurtmani tasdiqlash – ' . SHOP_NAME;
$active = 'cart';
require __DIR__ . '/partials/header.php';
?>
<div class="wrap">
  <section id="ch-checkout" style="max-width:760px;margin:0 auto">
    <?php if ($done): ?>
      <div class="steps"><span class="step">1. Tanlov</span><span class="step">2. Manzil va telefon</span><span class="step on">3. Tayyor</span></div>
      <div class="success">
        <div style="font-size:3.4rem">✅</div>
        <h2>Buyurtmangiz qabul qilindi!</h2>
        <p class="hint">Buyurtma raqami: <b>#<?= (int)$done ?></b>. Tez orada siz bilan bogʻlanamiz.<br>📞 <?= e(SHOP_PHONE) ?> · <?= e(SHOP_HOURS) ?></p>
        <div class="btn-row" style="justify-content:center;margin-top:18px">
          <a class="btn" href="menu.php">Yana buyurtma berish</a>
          <a class="btn btn-ghost" href="index.php">Bosh sahifa</a>
        </div>
      </div>
    <?php else: ?>
      <div class="steps"><span class="step">1. Tanlov</span><span class="step on">2. Manzil va telefon</span><span class="step">3. Tayyor</span></div>
      <div class="panel-card">
        <h3 class="cat-title" style="margin-top:0">Buyurtmangiz</h3>
        <?php foreach ($lines as $l): ?>
          <div class="sum-row"><span><?= e($l['p']['name']) ?> × <?= $l['qty'] ?></span><span><?= e(format_price($l['p']['price'] * $l['qty'])) ?></span></div>
        <?php endforeach; ?>
        <div class="sum-row"><b>Jami</b><b class="price"><?= e(format_price($total)) ?></b></div>
        <p style="margin:8px 0 0"><a href="order.php">← Tanlovni oʻzgartirish</a></p>
      </div>

      <div class="panel-card">
        <h3 class="cat-title" style="margin-top:0">Qayerga yetkazamiz?</h3>
        <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
        <form method="post" class="form-card">
          <?= csrf_field() ?>
          <div class="form-group"><label for="nm">Ismingiz</label><input type="text" id="nm" name="name" value="<?= e($f['name']) ?>" required></div>
          <div class="form-group"><label for="ph">Telefon raqamingiz</label><input type="text" inputmode="tel" id="ph" name="phone" placeholder="+998 90 123 45 67" value="<?= e($f['phone']) ?>" required></div>
          <div class="form-group"><label for="ad">Manzil</label><textarea id="ad" name="address" rows="3" placeholder="Koʻcha, uy, kvartira, moʻljal" required><?= e($f['address']) ?></textarea></div>
          <div class="form-group"><label for="nt">Izoh (ixtiyoriy)</label><input type="text" id="nt" name="note" value="<?= e($f['note']) ?>"></div>
          <div class="form-actions"><button class="btn" type="submit">Buyurtmani tasdiqlash 🚀</button></div>
        </form>
      </div>
    <?php endif; ?>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
