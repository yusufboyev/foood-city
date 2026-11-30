<?php
require_once __DIR__ . '/config/db.php';
if (!shop_is_open()) {
  header('Location: menu.php?closed=1');
  exit;
}
if (isset($_GET['add'])) {
  $id = (int)$_GET['add'];
  $p = product_get($id);
  if ($p && !empty($p['is_active'])) {
    $c = cart_get();
    $c[$id] = min(20, ($c[$id] ?? 0) + 1);
    $_SESSION['cart'] = $c;
  }
  header('Location: order.php');
  exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $c = [];
  foreach ((array)($_POST['qty'] ?? []) as $id => $q) {
    $q = max(0, min(20, (int)$q));
    if ($q > 0) {
      $c[(int)$id] = $q;
    }
  }
  $_SESSION['cart'] = $c;
  header('Location: ' . ($c ? 'checkout.php' : 'order.php?empty=1'));
  exit;
}
$pageTitle = 'Buyurtma – ' . SHOP_NAME;
$active = 'cart';
$cart = cart_get();
$burgers = [];
$addons = [];
foreach (products_all(true) as $p) {
  if ($p['category'] === 'Burger') {
    if (!empty($cart[$p['id']])) {
      $burgers[] = $p;
    }
  } else {
    $addons[$p['category']][] = $p;
  }
}
function qty_row(array $p, int $q): void
{ ?>
  <div class="opt">
    <img src="<?= e(product_img($p)) ?>" alt="">
    <div class="info"><b><?= e($p['name']) ?></b><small><?= e(format_price($p['price'])) ?></small></div>
    <div class="qty">
      <button type="button" data-d="-1" aria-label="Kamaytirish">−</button>
      <input type="number" name="qty[<?= (int)$p['id'] ?>]" value="<?= $q ?>" min="0" max="20" data-price="<?= (float)$p['price'] ?>">
      <button type="button" data-d="1" aria-label="Ko'paytirish">+</button>
    </div>
  </div>
<?php }
require __DIR__ . '/partials/header.php';
?>
<div class="wrap">
  <section id="ch-cart" style="max-width:760px;margin:0 auto">
    <div class="steps"><span class="step on">1. Tanlov</span><span class="step">2. Manzil va telefon</span><span class="step">3. Tayyor</span></div>
    <?php if (isset($_GET['empty'])): ?><div class="error-box">Hech narsa tanlanmadi. Kamida bitta mahsulot tanlang.</div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <h3 class="cat-title">Sizning burgeringiz</h3>
      <?php if ($burgers): ?>
        <div class="opt-list"><?php foreach ($burgers as $p) {
                              qty_row($p, (int)$cart[$p['id']]);
                            } ?></div>
      <?php else: ?>
        <p class="hint">Burger tanlanmagan. <a href="menu.php">Menyudan tanlash →</a></p>
      <?php endif; ?>
      <?php foreach ($addons as $cat => $items): ?>
        <h3 class="cat-title"><?= e($cat) ?> — qoʻshamizmi?</h3>
        <div class="opt-list"><?php foreach ($items as $p) {
                                qty_row($p, (int)($cart[$p['id']] ?? 0));
                              } ?></div>
      <?php endforeach; ?>
      <div class="order-bar">
        <div><span class="hint">Jami:</span> <b class="price" id="tot">0 soʻm</b></div>
        <div class="btn-row" style="margin:0"><a class="btn btn-ghost" href="menu.php">← Menyu</a> <button class="btn" type="submit">Davom etish →</button></div>
      </div>
    </form>
  </section>
</div>
<script>
  var inputs = document.querySelectorAll('.qty input');

  function calc() {
    var t = 0;
    inputs.forEach(function(i) {
      t += (+i.value || 0) * (+i.dataset.price);
    });
    document.getElementById('tot').textContent = Math.round(t).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' soʻm';
  }
  document.querySelectorAll('.qty button').forEach(function(b) {
    b.onclick = function() {
      var i = b.parentNode.querySelector('input');
      i.value = Math.max(0, Math.min(20, (+i.value || 0) + (+b.dataset.d)));
      calc();
    };
  });
  inputs.forEach(function(i) {
    i.oninput = calc;
  });
  calc();
</script>
<?php require __DIR__ . '/partials/footer.php'; ?>
