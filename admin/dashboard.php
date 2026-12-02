<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
  csrf_check();
  $id = (int)($_POST['id'] ?? 0);
  $row = product_get($id);
  if ($row && !empty($row['image']) && file_exists(UPLOAD_DIR . $row['image'])) {
    unlink(UPLOAD_DIR . $row['image']);
  }
  product_delete($id);
  $_SESSION['flash'] = 'Mahsulot oʻchirildi';
  header('Location: dashboard.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
  csrf_check();
  $id = (int)($_POST['id'] ?? 0);
  $row = product_get($id);
  if ($row) {
    product_save(['is_active' => empty($row['is_active']) ? 1 : 0], $id);
    $_SESSION['flash'] = empty($row['is_active']) ? 'Mahsulot saytda koʻrsatildi' : 'Mahsulot saytdan yashirildi';
  }
  header('Location: dashboard.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'shop_toggle') {
  csrf_check();
  shop_set_open(!shop_is_open());
  $_SESSION['flash'] = shop_is_open() ? 'Doʻkon OCHILDI — sayt buyurtma qabul qiladi' : 'Doʻkon YOPILDI — sayt buyurtma qabul qilmaydi';
  header('Location: dashboard.php');
  exit;
}

$products = products_all();
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$allOrders = store_load()['orders'] ?? [];
$rev = 0;
$todayCnt = 0;
$newCnt = 0;
foreach ($allOrders as $o) {
  if (($o['status'] ?? 'new') !== 'cancel') {
    $rev += (float)($o['total'] ?? 0);
  }
  if (substr((string)($o['created'] ?? ''), 0, 10) === date('Y-m-d')) {
    $todayCnt++;
  }
  if (($o['status'] ?? 'new') === 'new') {
    $newCnt++;
  }
}
$activeCnt = count(array_filter($products, fn($p) => !empty($p['is_active'])));
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin panel – <?= e(SHOP_NAME) ?></title>
  <link rel="stylesheet" href="../assets/style.css?v=20261202b">
  <link rel="stylesheet" href="../assets/theme.css?v=20261202b">
</head>

<body class="admin-body">
  <header class="admin-header">
    <div class="nav">
      <a href="dashboard.php" class="logo"><img class="logo-img" src="../uploads/logo-round.png" alt="FOOOD CITY" width="40" height="40">FOOOD <span>ADMIN</span></a>
      <div>
        <span class="admin-badge">Salom, <b><?= e($_SESSION['admin_name'] ?? 'admin') ?></b></span>
        <a class="btn-logout" href="../index.php" target="_blank">Sayt ↗</a>
        <a class="btn-logout" href="stats.php">Statistika</a>
        <a class="btn-logout" href="orders.php">Buyurtmalar<?php $nn = orders_new_count();                                                            if ($nn) {
                                                              echo ' <b style="color:var(--yellow)">(' . $nn . ' yangi)</b>';
                                                            } ?></a>
        <a class="btn-logout" href="settings.php">Sozlamalar</a>
        <a class="btn-logout" href="password.php">Parol</a>
        <a class="btn-logout" href="logout.php">Chiqish</a>
      </div>
    </div>
  </header>
  <div class="admin-container">

    <div class="stats-grid">
      <div class="stat-card">
        <b><?= count($allOrders) ?></b>
        <span>jami buyurtma</span>
      </div>
      <div class="stat-card">
        <b><?= $newCnt ?></b>
        <span>yangi buyurtma</span>
      </div>
      <div class="stat-card">
        <b><?= $todayCnt ?></b>
        <span>bugungi buyurtma</span>
      </div>
      <div class="stat-card">
        <b><?= e(number_format($rev)) ?></b>
        <span>soʻm daromad</span>
      </div>
    </div>

    <p class="snd-row" style="margin:-12px 0 22px">
      <button class="btn btn-outline btn-sm" id="snd" type="button">🔔 Yangi buyurtma ovozini yoqish</button>
    </p>

    <div class="admin-top">
      <h1>Mahsulotlar (<?= count($products) ?>)</h1>
      <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
        <span class="shop-state">
          <span class="shop-pill <?= shop_is_open() ? 'open' : 'closed' ?>">
            <?= shop_is_open() ? '🟢 Doʻkon ochiq' : '🔴 Doʻkon yopiq' ?>
          </span>
          <form method="post" style="display:inline;margin:0">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="shop_toggle">
            <button class="btn-sm <?= shop_is_open() ? 'btn-del' : 'btn-edit' ?>" type="submit">
              <?= shop_is_open() ? 'Doʻkonni YOPISH' : 'Doʻkonni OCHISH' ?>
            </button>
          </form>
        </span>
        <a class="btn" href="product_form.php">+ Yangi mahsulot</a>
      </div>
    </div>

    <p class="hint" style="margin:-8px 0 18px">Faol mahsulotlar: <b style="color:var(--ink)"><?= $activeCnt ?></b> / <?= count($products) ?> · Doʻkon holati avtomatik: <?= e(SHOP_HOURS) ?></p>

    <?php if ($flash): ?><div class="flash"><?= e($flash) ?></div><?php endif; ?>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Rasm</th>
            <th>Nomi</th>
            <th>Kategoriya</th>
            <th>Narx</th>
            <th>Holat</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td><img class="thumb" src="<?= e(product_img($p, '../')) ?>" alt=""></td>
              <td><b><?= e($p['name']) ?></b><br><span class="hint"><?= e(short_text($p['description'], 50)) ?></span></td>
              <td><?= e($p['category']) ?></td>
              <td><?= e(format_price($p['price'])) ?></td>
              <td>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <button type="submit" class="<?= $p['is_active'] ? 'badge-on' : 'badge-off' ?>" style="background:none;border:0;cursor:pointer;font:inherit" title="Bosib oʻzgartiring"><?= $p['is_active'] ? '● Faol (yashirish)' : '● Yashirin (koʻrsatish)' ?></button>
                </form>
              </td>
              <td>
                <div class="actions">
                  <a class="btn-sm btn-edit" href="product_form.php?id=<?= (int)$p['id'] ?>">Tahrirlash</a>
                  <form method="post" onsubmit="return confirm('Rostdan ham oʻchirasizmi?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button class="btn-sm btn-del" type="submit">O'chirish</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$products): ?><tr>
              <td colspan="6" class="hint">Mahsulot yo'q. «Yangi mahsulot» tugmasini bosing.</td>
            </tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <script src="../assets/admin-notifications.js?v=1"></script>
  <script src="../assets/language.js"></script>
</body>

</html>
