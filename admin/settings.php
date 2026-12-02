<?php
require_once __DIR__ . '/../config/db.php';
require_admin();
$errors = [];
$msg = '';
$cur = (string)setting_get('hero_image', '');

$site = store_load()['settings']['site'] ?? [];
$site = array_merge([
  'name' => SHOP_NAME,
  'slogan' => SHOP_SLOGAN,
  'phone' => SHOP_PHONE,
  'phone2' => SHOP_PHONE2,
  'address' => SHOP_ADDRESS,
  'hours' => SHOP_HOURS,
  'instagram' => SHOP_INSTAGRAM,
  'map' => SHOP_MAP,
], is_array($site) ? $site : []);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();

  if (isset($_POST['save_info'])) {
    $fields = ['name', 'slogan', 'phone', 'phone2', 'address', 'hours', 'instagram', 'map'];
    $new = [];
    foreach ($fields as $f) {
      $new[$f] = trim((string)($_POST[$f] ?? ''));
    }
    if ($new['name'] === '') $errors[] = 'Doʻkon nomi kiritilsin';
    if ($new['phone'] === '') $errors[] = 'Telefon raqami kiritilsin';
    if ($new['address'] === '') $errors[] = 'Manzil kiritilsin';
    if ($new['instagram'] !== '' && !preg_match('~^https?://~i', $new['instagram'])) {
      $errors[] = 'Instagram havolasi http:// yoki https:// bilan boshlansin';
    }
    if ($new['map'] !== '' && !preg_match('~^https?://~i', $new['map'])) {
      $errors[] = 'Xarita havolasi http:// yoki https:// bilan boshlansin';
    }
    if (!$errors) {
      $data = store_load();
      $data['settings']['site'] = $new;
      store_save($data);
      $_SESSION['flash'] = 'Sayt maʼlumotlari saqlandi';
      header('Location: settings.php');
      exit;
    }
    $site = array_merge($site, $new);
  } elseif (isset($_POST['remove']) && $cur !== '') {
    if (file_exists(UPLOAD_DIR . $cur)) unlink(UPLOAD_DIR . $cur);
    setting_set('hero_image', '');
    $cur = '';
    $msg = 'Standart rasm qaytarildi';
  } elseif (!empty($_FILES['image']['name'])) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
      $errors[] = 'Rasm formati notoʻgʻri (faqat jpg, png, webp, gif)';
    } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
      $errors[] = 'Rasm hajmi 5 MB dan katta boʻlmasligi kerak';
    } elseif (!@getimagesize($_FILES['image']['tmp_name'])) {
      $errors[] = 'Yuklangan fayl rasm emas';
    } else {
      $new = 'hero_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
      if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $new)) {
        if ($cur !== '' && file_exists(UPLOAD_DIR . $cur)) unlink(UPLOAD_DIR . $cur);
        setting_set('hero_image', $new);
        $cur = $new;
        $msg = 'Bosh sahifa rasmi almashtirildi';
      } else {
        $errors[] = 'Rasm yuklanmadi - uploads/ papkasini tekshiring';
      }
    }
  } else {
    $errors[] = 'Avval rasm tanlang';
  }
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sozlamalar – <?= e(SHOP_NAME) ?></title>
  <link rel="stylesheet" href="../assets/style.css?v=20261202b">
  <link rel="stylesheet" href="../assets/theme.css?v=20261202b">
</head>

<body class="admin-body">
  <header class="admin-header">
    <div class="nav">
      <a href="dashboard.php" class="logo"><img class="logo-img" src="../uploads/logo-round.png" alt="FOOOD CITY" width="40" height="40">FOOOD <span>ADMIN</span></a>
      <div>
        <a class="btn-logout" href="dashboard.php">← Mahsulotlar</a>
        <a class="btn-logout" href="../index.php" target="_blank">Sayt ↗</a>
        <a class="btn-logout" href="logout.php">Chiqish</a>
      </div>
    </div>
  </header>
  <div class="admin-container">
    <div class="admin-top">
      <h1>Sozlamalar</h1>
    </div>

    <?php if ($flash): ?><div class="flash"><?= e($flash) ?></div><?php endif; ?>
    <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>

    <form class="form-card" method="post" style="margin-bottom:24px">
      <h1 style="font-size:1.2rem">Sayt maʼlumotlari</h1>
      <p class="hint" style="margin:-10px 0 18px">Bu maʼlumotlar saytning barcha sahifalarida (navbar, footer, aloqa) koʻrinadi.</p>
      <?= csrf_field() ?>
      <input type="hidden" name="save_info" value="1">
      <div class="form-group"><label for="nm">Doʻkon nomi</label><input type="text" id="nm" name="name" value="<?= e($site['name']) ?>" required></div>
      <div class="form-group"><label for="sl">Slogan</label><input type="text" id="sl" name="slogan" value="<?= e($site['slogan']) ?>"></div>
      <div class="form-group"><label for="p1">Telefon 1</label><input type="text" id="p1" name="phone" value="<?= e($site['phone']) ?>" required></div>
      <div class="form-group"><label for="p2">Telefon 2</label><input type="text" id="p2" name="phone2" value="<?= e($site['phone2']) ?>"></div>
      <div class="form-group"><label for="ad">Manzil</label><input type="text" id="ad" name="address" value="<?= e($site['address']) ?>" required></div>
      <div class="form-group"><label for="hr">Ish vaqti</label><input type="text" id="hr" name="hours" value="<?= e($site['hours']) ?>" placeholder="09:00 – 01:00"></div>
      <div class="form-group"><label for="ig">Instagram havolasi</label><input type="text" id="ig" name="instagram" value="<?= e($site['instagram']) ?>"></div>
      <div class="form-group"><label for="mp">Xarita havolasi</label><input type="text" id="mp" name="map" value="<?= e($site['map']) ?>"></div>
      <div class="form-actions"><button class="btn" type="submit">Saqlash</button></div>
    </form>

    <form class="form-card" method="post" enctype="multipart/form-data">
      <h1 style="font-size:1.2rem">Bosh sahifa rasmi</h1>
      <?= csrf_field() ?>
      <div class="current-img"><img src="../<?= e(hero_img()) ?>" alt="" style="width:100%;max-width:320px;border-radius:14px"></div>
      <div class="form-group"><label for="im">Yangi rasm tanlang</label>
        <input type="file" data-max="1200" id="im" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
        <div class="hint">jpg, png, webp yoki gif — 5 MB gacha. Eng yaxshisi: kvadrat (masalan 1000×1000) rasm.</div>
      </div>
      <div class="form-actions">
        <button class="btn" type="submit">Almashtirish</button>
        <?php if ($cur !== ''): ?><button class="btn btn-outline" type="submit" name="remove" value="1" formnovalidate>Standart rasmga qaytarish</button><?php endif; ?>
      </div>
    </form>
  </div>
  <script src="../assets/admin.js"></script>
<script src="../assets/language.js"></script>
`</body>

</html>
