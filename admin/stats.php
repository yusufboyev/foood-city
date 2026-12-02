<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

$orders = store_load()['orders'] ?? [];
$STATUSES = ['new', 'accepted', 'delivering', 'done'];
$byStatus = array_fill_keys($STATUSES, 0);
$revenue = 0;
$customers = [];
$days = [];
for ($i = 6; $i >= 0; $i--) {
  $days[date('Y-m-d', strtotime("-$i day"))] = 0;
}
foreach ($orders as $o) {
  $st = $o['status'] ?? 'new';
  if (isset($byStatus[$st])) {
    $byStatus[$st]++;
  }
  $isCancel = $st === 'cancel' || $st === 'cancelled';
  if (!$isCancel) {
    $revenue += (float)($o['total'] ?? 0);
  }
  $customers[] = preg_replace('/\D/', '', (string)($o['phone'] ?? '')) ?: ($o['name'] ?? '');
  $d = substr((string)($o['created'] ?? ''), 0, 10);
  if (isset($days[$d])) {
    $days[$d]++;
  }
}
$counted = array_filter($orders, fn($o) => !in_array(($o['status'] ?? 'new'), ['cancel', 'cancelled'], true));
$avg = count($counted) ? $revenue / count($counted) : 0;
$today = $days[date('Y-m-d')];
$dayLabels = ['Mon' => 'Du', 'Tue' => 'Se', 'Wed' => 'Ch', 'Thu' => 'Pa', 'Fri' => 'Ju', 'Sat' => 'Sh', 'Sun' => 'Ya'];
$maxDay = max(1, max($days));
$maxSt = max(1, max($byStatus));
$live = products_all(true);
$labels = ['new' => '🆕 Yangi', 'accepted' => '✅ Qabul qilindi', 'delivering' => '🚀 Dastavkada', 'done' => '📦 Yetkazildi'];
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Statistika – <?= e(SHOP_NAME) ?></title>
  <link rel="stylesheet" href="../assets/style.css?v=20261202c">
  <link rel="stylesheet" href="../assets/theme.css?v=20261202c">
</head>

<body class="admin-body">
  <header class="admin-header">
    <div class="nav">
      <a href="dashboard.php" class="logo"><img class="logo-img" src="../uploads/logo-round.png" alt="FOOOD CITY" width="40" height="40">FOOOD <span>ADMIN</span></a>
      <div>
        <a class="btn-logout" href="dashboard.php">← Mahsulotlar</a>
        <a class="btn-logout" href="orders.php">Buyurtmalar</a>
        <a class="btn-logout" href="settings.php">Sozlamalar</a>
        <a class="btn-logout" href="logout.php">Chiqish</a>
      </div>
    </div>
  </header>
  <div class="admin-container">
    <div class="admin-top"><h1>Statistika</h1></div>

    <div class="stats-grid">
      <div class="stat-card"><b><?= (int)count($orders) ?></b><span>jami buyurtmalar</span></div>
      <div class="stat-card"><b><?= (int)$today ?></b><span>bugungi buyurtmalar</span></div>
      <div class="stat-card"><b><?= e(number_format($revenue)) ?></b><span>soʻm jami daromad</span></div>
      <div class="stat-card"><b><?= e(number_format($avg)) ?></b><span>soʻm oʻrtacha chek</span></div>
      <div class="stat-card"><b><?= (int)count(array_unique(array_filter($customers))) ?></b><span>noyob mijozlar</span></div>
      <div class="stat-card"><b><?= (int)count($live) ?></b><span>faol taomlar</span></div>
    </div>

    <div class="form-card" style="max-width:none;margin-bottom:20px">
      <h3 class="cat-title" style="margin-top:0">Soʻnggi 7 kun — buyurtmalar</h3>
      <div class="bars">
        <?php foreach ($days as $date => $n): ?>
          <div class="bar-col">
            <b><?= (int)$n ?></b>
            <div class="bar" style="height: <?= round(4 + 92 * $n / $maxDay) ?>%"></div>
            <small><?= $dayLabels[date('D', strtotime($date))] ?> <?= date('d.m', strtotime($date)) ?></small>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="form-card" style="max-width:none">
      <h3 class="cat-title" style="margin-top:0">Buyurtmalar holati</h3>
      <div class="status-list">
        <?php foreach ($byStatus as $st => $n): ?>
          <div class="status-row">
            <span><?= $labels[$st] ?></span>
            <div class="track"><div class="fill" style="width: <?= round(100 * $n / $maxSt) ?>%"></div></div>
            <span><?= (int)$n ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<script src="../assets/language.js"></script>
`</body>

</html>
