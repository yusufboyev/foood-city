<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = ['name' => '', 'description' => '', 'price' => '', 'category' => 'Burger', 'image' => '', 'is_active' => 1];
if ($id > 0) {
    $found = product_get($id);
    if (!$found) {
        header('Location: dashboard.php');
        exit;
    }
    $product = $found;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)preg_replace('/\D/', '', (string)($_POST['price'] ?? '0')); // 55000 yoki 55 000
    $category = trim($_POST['category'] ?? 'Burger');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $image = (string)($product['image'] ?? '');

    if ($name === '') $errors[] = 'Mahsulot nomi kiritilmagan';
    if ($price <= 0) $errors[] = 'Narx notoʻgʻri kiritilgan';
    if ($category === '') $category = 'Burger';

    if (isset($_POST['remove_image']) && $image !== '') {
        if (file_exists(UPLOAD_DIR . $image)) unlink(UPLOAD_DIR . $image);
        $image = '';
    }

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            $errors[] = 'Rasm formati notoʻgʻri (faqat jpg, png, webp, gif)';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Rasm hajmi 5 MB dan katta boʻlmasligi kerak';
        } elseif (!@getimagesize($_FILES['image']['tmp_name'])) {
            $errors[] = 'Yuklangan fayl rasm emas';
        } else {
            $newName = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $newName)) {
                if ($image !== '' && file_exists(UPLOAD_DIR . $image)) unlink(UPLOAD_DIR . $image);
                $image = $newName;
            } else {
                $errors[] = 'Rasm yuklanmadi - uploads/ papkasini tekshiring';
            }
        }
    }

    if (!$errors) {
        $row = [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'category' => $category,
            'image' => $image,
            'is_active' => $is_active
        ];
        product_save($row, $id);
        $_SESSION['flash'] = $id > 0 ? 'Mahsulot yangilandi' : 'Yangi mahsulot qoʻshildi';
        header('Location: dashboard.php');
        exit;
    }
    $product = ['name' => $name, 'description' => $description, 'price' => $price, 'category' => $category, 'image' => $image, 'is_active' => $is_active];
}
?>
<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id > 0 ? 'Mahsulotni tahrirlash' : 'Yangi mahsulot' ?></title>
    <link rel="stylesheet" href="../assets/style.css?v=20261202b">
    <link rel="stylesheet" href="../assets/theme.css?v=20261202b">
</head>

<body class="admin-body">
    <header class="admin-header">
        <div class="nav"><a href="dashboard.php" class="logo"><img class="logo-img" src="../uploads/logo-round.png" alt="FOOOD CITY" width="40" height="40">FOOOD <span>ADMIN</span></a><a class="btn-logout" href="dashboard.php">← Orqaga</a></div>
    </header>
    <div class="admin-container">
        <form class="form-card" method="post" enctype="multipart/form-data">
            <h1><?= $id > 0 ? 'Mahsulotni tahrirlash' : 'Yangi mahsulot' ?></h1>
            <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
            <?= csrf_field() ?>
            <div class="form-group"><label for="n">Nomi</label><input type="text" id="n" name="name" value="<?= e($product['name']) ?>" required></div>
            <div class="form-group"><label for="d">Tavsif</label><textarea id="d" name="description"><?= e($product['description']) ?></textarea></div>
            <div class="form-group"><label for="pr">Narx (so'm)</label><input type="text" inputmode="numeric" id="pr" name="price" placeholder="Masalan: 55000" value="<?= e($product['price']) ?>" required></div>
            <div class="form-group"><label for="c">Kategoriya</label>
                <input type="text" id="c" name="category" list="cats" value="<?= e($product['category']) ?>">
                <datalist id="cats">
                    <option value="Burger">
                    <option value="Garnir">
                    <option value="Ichimliklar">
                    <option value="Desert">
                </datalist>
            </div>
            <div class="form-group"><label for="im">Rasm</label>
                <input type="file" data-max="900" id="im" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                <div class="hint">jpg, png, webp yoki gif — 5 MB gacha</div>
                <?php if (!empty($product['image'])): ?>
                    <div class="current-img">
                        <img src="<?= e(product_img($product, '../')) ?>" alt="">
                        <label class="checkbox-row"><input type="checkbox" name="remove_image" value="1"> Rasmni o'chirish</label>
                    </div>
                <?php endif; ?>
            </div>
            <div class="form-group"><label class="checkbox-row"><input type="checkbox" name="is_active" <?= !empty($product['is_active']) ? 'checked' : '' ?>> ✅ Saytda ko'rsatilsin (belgini olsangiz, mahsulot yashirinadi)</label></div>
            <div class="form-actions"><button class="btn" type="submit">Saqlash</button><a class="btn btn-outline" href="dashboard.php">Bekor qilish</a></div>
        </form>
    </div>
    <script src="../assets/admin.js"></script>
<script src="../assets/language.js"></script>
`</body>

</html>