<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Statistika – ' . SHOP_NAME;
$active = 'stats';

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
$avg = $orders ? $revenue / max(1, count(array_filter($orders, fn($o) => ($o['status'] ?? 'new') !== 'cancel'))) : 0;
$today = $days[date('Y-m-d')];
$dayLabels = ['Mon' => 'Du', 'Tue' => 'Se', 'Wed' => 'Ch', 'Thu' => 'Pa', 'Fri' => 'Ju', 'Sat' => 'Sh', 'Sun' => 'Ya'];
$maxDay = max(1, max($days));
$live = products_all(true);

require __DIR__ . '/partials/header.php';
?>
<div class="wrap">
  <section id="ch-stats">
    <span class="tag">📊 Jonli raqamlar</span>
    <h1 class="section-title">Sayt <span>statistikasi</span></h1>
    <p class="sub">Buyurtmalar va daromad — hammasi shu yerda</p>

    <div class="stats">
      <div class="stat"><b><?= (int)count($orders) ?></b><span>jami buyurtmalar</span></div>
      <div class="stat"><b><?= (int)$today ?></b><span>bugungi buyurtmalar</span></div>
      <div class="stat"><b><?= number_format($revenue) ?></b><span>soʻm jami daromad</span></div>
      <div class="stat"><b><?= number_format($avg) ?></b><span>soʻm oʻrtacha chek</span></div>
      <div class="stat"><b><?= count(array_unique(array_filter($customers))) ?></b><span>noyob mijozlar</span></div>
      <div class="stat"><b><?= (int)count($live) ?></b><span>faol taomlar</span></div>
    </div>

    <div class="panel-card">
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

    <div class="panel-card">
      <h3 class="cat-title" style="margin-top:0">Buyurtmalar holati</h3>
      <div class="status-list">
        <?php
        $labels = ['new' => '🆕 Yangi', 'accepted' => '✅ Qabul qilindi', 'delivering' => '🚀 Dastavkada', 'done' => '📦 Yetkazildi'];
        $maxSt = max(1, max($byStatus));
        foreach ($byStatus as $st => $n): ?>
          <div class="status-row">
            <span><?= $labels[$st] ?></span>
            <div class="track"><div class="fill" style="width: <?= round(100 * $n / $maxSt) ?>%"></div></div>
            <span><?= (int)$n ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="btn-row" style="margin-bottom:40px">
      <a class="btn" href="menu.php">Menyuga oʻtish</a>
      <a class="btn btn-ghost" href="order.php">Buyurtma berish</a>
    </div>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
