<?php
$p = $p ?? $product ?? [];
?>
<div class="card" data-cat="<?= e($p['category'] ?? '') ?>" data-search="<?= e(trim(($p['name'] ?? '') . ' ' . ($p['description'] ?? ''))) ?>">
  <div class="card-img"><img src="<?= e(product_img($p)) ?>" alt="<?= e($p['name'] ?? '') ?>" loading="lazy"></div>
  <div class="card-body">
    <h3><?= e($p['name'] ?? '') ?></h3>
    <p><?= e($p['description'] ?? '') ?></p>
    <div class="card-foot">
      <span class="price"><?= e(format_price($p['price'] ?? 0)) ?></span>
      <?php if (shop_is_open()): ?>
        <a class="order-btn" href="order.php?add=<?= (int)($p['id'] ?? 0) ?>">Buyurtma berish</a>
      <?php else: ?>
        <span class="order-btn" style="opacity:.45;pointer-events:none">🔒 Yopiq</span>
      <?php endif; ?>
    </div>
  </div>
</div>
