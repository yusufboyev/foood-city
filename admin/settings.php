<?php
require_once __DIR__ . '/../config/db.php';
require_admin();
$errors = [];
$msg = '';
$cur = (string)setting_get('hero_image', '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['remove']) && $cur !== '') {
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
?>
<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bosh sahifa rasmi</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/theme.css?v=2">
</head> 

<body class="admin-body">
    <header class="admin-header">
        <div class="nav"><a href="dashboard.php" class="logo">FOOOD <span>ADMIN</span></a><a class="btn-logout" href="dashboard.php">← Orqaga</a></div>
    </header>
    <div class="admin-container">
        <form class="form-card" method="post" enctype="multipart/form-data">
            <h1>Bosh sahifa rasmi</h1>
            <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
            <?php if ($msg): ?><div class="flash"><?= e($msg) ?></div><?php endif; ?>
            <?= csrf_field() ?>
            <div class="current-img"><img src="../<?= e(hero_img()) ?>" alt="" style="width:100%;max-width:320px;border-radius:14px"></div>
            <div class="form-group"><label for="im">Yangi rasm tanlang</label>
                <input type="file" data-max="1200" id="im" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                <div class="hint">jpg, png, webp yoki gif — 5 MB gacha. Eng yaxshisi: 5:4 nisbatdagi (masalan 1000×800) rasm.</div>
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">Almashtirish</button>
                <?php if ($cur !== ''): ?><button class="btn btn-outline" type="submit" name="remove" value="1" formnovalidate>Standart rasmga qaytarish</button><?php endif; ?>
            </div>
        </form>
    </div>
    <script src="../assets/admin.js"></script>
</body>

</html>