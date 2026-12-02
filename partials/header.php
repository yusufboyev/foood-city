<?php
$nav = [
  'index.php' => ['home', 'Bosh sahifa'],
  'menu.php' => ['menu', 'Menyu'],
  'about.php' => ['about', 'Biz haqimizda'],
  'contact.php' => ['contact', 'Aloqa'],
];
$cartN = cart_count();
$page = $active ?? 'home';
$tel = preg_replace('/[^+\d]/', '', SHOP_PHONE);
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? SHOP_NAME) ?></title>
  <meta name="description" content="<?= e(SHOP_NAME) ?> — <?= e(SHOP_SLOGAN) ?>. <?= e(SHOP_HOURS) ?>. Buyurtma: <?= e(SHOP_PHONE) ?>">
  <meta name="theme-color" content="#0b0908">
  <link rel="icon" href="uploads/logo-round.png" type="image/png">
  <link rel="stylesheet" href="assets/site.css?v=20261202a">
</head>

<body data-page="<?= e($page) ?>" data-shop-name="<?= e(SHOP_NAME) ?>" data-phone="<?= e(SHOP_PHONE) ?>" data-address="<?= e(SHOP_ADDRESS) ?>" data-hours="<?= e(SHOP_HOURS) ?>">

  <div id="pre"><img class="pre-flame" src="uploads/logo-round.png" alt="FOOOD CITY"><span class="pre-word">FOOOD <span>CITY</span></span><span class="pre-bar"><i></i></span></div>
  <div id="glow" aria-hidden="true"></div>
  <div id="float" aria-hidden="true"></div>

  <?php if (!shop_is_open()): ?>
    <div class="closed-banner">🔴 Doʻkon hozircha vaqtinchalik yopiq — buyurtma qabul qilinmaydi. Kuting, tez orada ochilamiz! 🍔</div>
  <?php endif; ?>

  <header class="hud site-header">
    <a class="logo" href="index.php" aria-label="FOOOD CITY bosh sahifa">
      <img class="logo-img" src="uploads/logo-round.png" alt="FOOOD CITY" width="46" height="46">
      <span class="logo-txt"><b>FOOOD CITY</b><span>Burger • Xonqa</span></span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Menyu">☰</button>
    <nav class="nav-links">
      <?php foreach ($nav as $href => $n): ?>
        <a href="<?= $href ?>" class="<?= $page === $n[0] ? 'active' : '' ?>"><?= $n[1] ?></a>
      <?php endforeach; ?>
      <a href="order.php" class="cart-link <?= $page === 'cart' ? 'active' : '' ?>">🛒 Savat <b id="cartN"><?= (int)$cartN ?></b></a>
    </nav>
  </header>
